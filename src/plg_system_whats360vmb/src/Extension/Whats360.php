<?php
/**
 * @package     Whats360 Order Alerts
 * @subpackage  plg_system_whats360vmb
 *
 * @copyright   (C) 2026 Whats360
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 *
 * This program is free software: you can redistribute it and/or modify it under
 * the terms of the GNU General Public License as published by the Free Software
 * Foundation, either version 2 of the License, or (at your option) any later
 * version. It is distributed in the hope that it will be useful, but WITHOUT ANY
 * WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR
 * A PARTICULAR PURPOSE. See LICENSE.txt in this package, or
 * <https://www.gnu.org/licenses/old-licenses/gpl-2.0.html>, for the full text.
 *
 * SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace Whats360\Plugin\System\Whats360Vmb\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Event\Event;
use Joomla\CMS\Log\Log;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\AbstractEvent;
use Joomla\Event\SubscriberInterface;
use Joomla\Database\DatabaseInterface;

/**
 * VirtueMart bridge.
 *
 * It knows two things: which VirtueMart moment means which order event, and how
 * to read one VirtueMart order. Everything else - templates, recipients, the
 * send path, the log - belongs to the Whats360 Order Alerts system plugin, which
 * this bridge reaches through one plain event, onWhats360VmOrderAlert.
 *
 * VirtueMart raises its events through the application dispatcher, so a system
 * plugin receives them without being in one of VirtueMart's own plugin groups.
 *
 * @since  1.6.0
 */
final class Whats360 extends CMSPlugin implements SubscriberInterface
{
	/**
	 * Status changes already raised in this request.
	 *
	 * VirtueMart fires the payment update and the shipment update for one change
	 * made in the shop backend, so the same change reaches this plugin twice. The
	 * key is order id, old status and new status, which is one change.
	 *
	 * @var    array<string, bool>
	 * @since  1.0.0
	 */
	private static array $fired = [];

	/**
	 * VirtueMart order status code to event key.
	 *
	 * VirtueMart's own codes: P pending, U confirmed by shopper, C confirmed,
	 * S shipped, F completed, X cancelled, D denied, R refunded. A code with no
	 * switch here sends nothing, which is the point: an unknown status is not a
	 * moment the owner asked to be told about.
	 *
	 * @return  array<string, string>
	 *
	 * @since   1.6.0
	 */
	/**
	 * The events this bridge listens to.
	 *
	 * Joomla only auto-subscribes methods whose name starts with "on"; VirtueMart's
	 * own event names start with "plgVm", so they have to be named here or the
	 * bridge is never called.
	 *
	 * @return  array<string, string>
	 *
	 * @since   1.6.0
	 */
	public static function getSubscribedEvents(): array
	{
		return [
			'plgVmConfirmedOrder'          => 'onVmConfirmedOrder',
			'plgVmOnUpdateOrderPayment'    => 'onVmUpdateOrderPayment',
			'plgVmOnUpdateOrderShipment'   => 'onVmUpdateOrderShipment',
		];
	}

	public static function statusEvents(): array
	{
		return [
			'C' => 'order_confirmed',
			'U' => 'order_confirmed',
			'S' => 'order_shipped',
			'F' => 'order_delivered',
			'X' => 'order_cancelled',
			'D' => 'order_cancelled',
			'R' => 'order_refunded',
		];
	}

	public function onVmConfirmedOrder(AbstractEvent $event): void
	{
		$args = array_values($event->getArguments());
		$this->plgVmConfirmedOrder($args[0] ?? null, $args[1] ?? null);
	}

	public function onVmUpdateOrderPayment(AbstractEvent $event): void
	{
		$args = array_values($event->getArguments());
		$this->plgVmOnUpdateOrderPayment($args[0] ?? null, $args[1] ?? '', $args[2] ?? null);
	}

	public function onVmUpdateOrderShipment(AbstractEvent $event): void
	{
		$args = array_values($event->getArguments());
		$this->plgVmOnUpdateOrderShipment($args[0] ?? null, $args[1] ?? '', $args[2] ?? null);
	}

	/**
	 * An order was placed.
	 *
	 * @param   mixed  $cart   The VirtueMart cart.
	 * @param   mixed  $order  The order data VirtueMart just stored.
	 *
	 * @return  void
	 *
	 * @since   1.6.0
	 */
	public function plgVmConfirmedOrder($cart, $order): void
	{
		$orderId = $this->readOrderId($order);

		if ($orderId > 0) {
			$this->fire('order_created', $orderId);
		}
	}

	/**
	 * An order status changed through a payment update.
	 *
	 * @param   mixed  $data            The order data.
	 * @param   mixed  $oldOrderStatus  The status before the change.
	 * @param   mixed  $inputOrder      The posted order data.
	 *
	 * @return  void
	 *
	 * @since   1.6.0
	 */
	public function plgVmOnUpdateOrderPayment($data, $oldOrderStatus = '', $inputOrder = null): void
	{
		$this->onStatusChange($data, $oldOrderStatus);
	}

	/**
	 * An order status changed through a shipment update.
	 *
	 * @param   mixed  $data            The order data.
	 * @param   mixed  $oldOrderStatus  The status before the change.
	 * @param   mixed  $inputOrder      The posted order data.
	 *
	 * @return  void
	 *
	 * @since   1.6.0
	 */
	public function plgVmOnUpdateOrderShipment($data, $oldOrderStatus = '', $inputOrder = null): void
	{
		$this->onStatusChange($data, $oldOrderStatus);
	}

	/**
	 * Turn one status change into an event, if it is a change the owner asked for.
	 *
	 * @param   mixed  $data            The order data.
	 * @param   mixed  $oldOrderStatus  The status before the change.
	 *
	 * @return  void
	 *
	 * @since   1.6.0
	 */
	private function onStatusChange($data, $oldOrderStatus = ''): void
	{
		if (!\is_object($data) || !isset($data->order_status)) {
			return;
		}

		$current = strtoupper(trim((string) $data->order_status));
		$old     = strtoupper(trim((string) $oldOrderStatus));

		if ($current === '' || $current === $old) {
			return;
		}

		$map = self::statusEvents();

		if (!isset($map[$current])) {
			return;
		}

		$orderId = $this->readOrderId($data);

		if ($orderId < 1) {
			return;
		}

		// One change, one alert. The second event of the same change is dropped
		// here rather than left to the core plugin's duplicate check, which would
		// still write a second row in the log the shop owner reads.
		$key = $orderId . '|' . $old . '|' . $current;

		if (isset(self::$fired[$key])) {
			return;
		}

		self::$fired[$key] = true;

		$this->fire($map[$current], $orderId);
	}

	/**
	 * Read the order id out of whatever VirtueMart handed over.
	 *
	 * @param   mixed  $order  Order object or array.
	 *
	 * @return  int
	 *
	 * @since   1.6.0
	 */
	private function readOrderId($order): int
	{
		foreach (['virtuemart_order_id', 'order_id'] as $field) {
			if (\is_object($order) && isset($order->$field)) {
				return (int) $order->$field;
			}

			if (\is_array($order) && isset($order[$field])) {
				return (int) $order[$field];
			}
		}

		// VirtueMart hands over its own order array, which keeps the order id on
		// the billing address record: $order['details']['BT']->virtuemart_order_id.
		// Reading only the top level returns 0 there, and a bridge that returns 0
		// stays silent without logging anything.
		if (\is_array($order) && isset($order['details']) && \is_array($order['details'])) {
			foreach (['BT', 'ST'] as $type) {
				if (!isset($order['details'][$type])) {
					continue;
				}

				$address = $order['details'][$type];

				foreach (['virtuemart_order_id', 'order_id'] as $field) {
					if (\is_object($address) && isset($address->$field)) {
						return (int) $address->$field;
					}

					if (\is_array($address) && isset($address[$field])) {
						return (int) $address[$field];
					}
				}
			}
		}

		return 0;
	}

	/**
	 * Read one VirtueMart order and raise the generic event.
	 *
	 * @param   string  $event    Event key.
	 * @param   int     $orderId  VirtueMart order id.
	 *
	 * @return  void
	 *
	 * @since   1.6.0
	 */
	private function fire(string $event, int $orderId): void
	{
		if ($orderId < 1) {
			return;
		}

		$db    = Factory::getContainer()->get(DatabaseInterface::class);
		$query = $db->getQuery(true)
			->select($db->quoteName(['virtuemart_order_id', 'order_number', 'order_total', 'order_currency', 'order_language', 'order_status']))
			->from($db->quoteName('#__virtuemart_orders'))
			->where($db->quoteName('virtuemart_order_id') . ' = :id')
			->bind(':id', $orderId, \Joomla\Database\ParameterType::INTEGER);
		$db->setQuery($query);
		$row = $db->loadObject();

		if (!$row) {
			return;
		}

		$data = [
			'event'          => $event,
			'store'          => 'virtuemart',
			'order_id'       => $orderId,
			'order_number'   => isset($row->order_number) && '' !== trim((string) $row->order_number)
				? (string) $row->order_number
				: (string) $orderId,
			'order_total'    => isset($row->order_total) ? (float) $row->order_total : 0.0,
			'order_currency' => $this->currencyCode((int) ($row->order_currency ?? 0)),
			'customer_name'  => $this->customerName($orderId),
			'order_status'   => $this->statusLabel(isset($row->order_status) ? trim((string) $row->order_status) : ''),
			'tracking_link'  => $this->trackingLink($orderId),
			'customer_phone' => $this->customerPhone($orderId),
			'language'       => isset($row->order_language) ? trim((string) $row->order_language) : '',
		];

		try {
			$app = Factory::getApplication();
			$app->getDispatcher()->dispatch(
				'onWhats360VmOrderAlert',
				new Event('onWhats360VmOrderAlert', ['data' => $data])
			);
		} catch (\Throwable $e) {
			// A broken listener must never break a VirtueMart order, and a
			// dispatch that fails must not vanish either: the reason goes to the
			// log the shop owner can read.
			Log::add(
				'Whats360 Order Alerts: order event could not be dispatched: ' . $e->getMessage(),
				Log::ERROR,
				'plg_system_whats360'
			);
		}
	}


	/**
	 * The status name VirtueMart shows for one status code.
	 *
	 * The order stores a one letter code; the shop's own wording is in the
	 * orderstates table. A code with no row falls back to the code itself, so the
	 * message never reads an empty status.
	 *
	 * @param   string  $code  VirtueMart order status code.
	 *
	 * @return  string
	 *
	 * @since   1.6.0
	 */
	private function statusLabel(string $code): string
	{
		if ($code === '') {
			return '';
		}

		try {
			$db    = Factory::getContainer()->get(DatabaseInterface::class);
			$query = $db->getQuery(true)
				->select($db->quoteName('order_status_name'))
				->from($db->quoteName('#__virtuemart_orderstates'))
				->where($db->quoteName('order_status_code') . ' = :code')
				->bind(':code', $code, \Joomla\Database\ParameterType::STRING);
			$db->setQuery($query, 0, 1);
			$name = trim((string) $db->loadResult());

			return $name !== '' ? $name : $code;
		} catch (\Throwable $e) {
			return $code;
		}
	}

	/**
	 * The phone the customer gave on this order.
	 *
	 * VirtueMart keeps it with the order's own billing address, the same row the
	 * name comes from.
	 *
	 * @param   int  $orderId  VirtueMart order id.
	 *
	 * @return  string
	 *
	 * @since   1.6.0
	 */
	private function customerPhone(int $orderId): string
	{
		if ($orderId < 1) {
			return '';
		}

		try {
			$db    = Factory::getContainer()->get(DatabaseInterface::class);
			$query = $db->getQuery(true)
				->select($db->quoteName('phone_1'))
				->from($db->quoteName('#__virtuemart_order_userinfos'))
				->where($db->quoteName('virtuemart_order_id') . ' = :id')
				->where($db->quoteName('address_type') . ' = ' . $db->quote('BT'))
				->bind(':id', $orderId, \Joomla\Database\ParameterType::INTEGER);
			$db->setQuery($query, 0, 1);

			return trim((string) $db->loadResult());
		} catch (\Throwable $e) {
			return '';
		}
	}

	/**
	 * The tracking URL for this order, empty when VirtueMart has none.
	 *
	 * VirtueMart core keeps no tracking column on the order, so this looks for one
	 * of the names a shipment plugin adds and uses it only when the column is
	 * really there. No column means no link, and the message drops its line.
	 *
	 * @param   int  $orderId  VirtueMart order id.
	 *
	 * @return  string
	 *
	 * @since   1.6.0
	 */
	private function trackingLink(int $orderId): string
	{
		if ($orderId < 1) {
			return '';
		}

		$candidates = ['order_tracking_link', 'order_tracking', 'tracking_link', 'order_tracking_number'];

		try {
			$db    = Factory::getContainer()->get(DatabaseInterface::class);
			$table = $db->replacePrefix('#__virtuemart_orders');

			// Ask the schema once which of the names this shop actually has. A
			// shipment plugin may add one of them; nothing here depends on it, and
			// a shop with none of them simply has no link to send.
			$query = $db->getQuery(true)
				->select($db->quoteName('column_name'))
				->from($db->quoteName('information_schema.columns'))
				->where($db->quoteName('table_schema') . ' = DATABASE()')
				->where($db->quoteName('table_name') . ' = :table')
				->whereIn($db->quoteName('column_name'), $candidates)
				->bind(':table', $table, \Joomla\Database\ParameterType::STRING);
			$columns = (array) $db->setQuery($query)->loadColumn();

			foreach ($candidates as $column) {
				if (!\in_array($column, $columns, true)) {
					continue;
				}

				$query = $db->getQuery(true)
					->select($db->quoteName($column))
					->from($db->quoteName('#__virtuemart_orders'))
					->where($db->quoteName('virtuemart_order_id') . ' = :id')
					->bind(':id', $orderId, \Joomla\Database\ParameterType::INTEGER);
				$value = trim((string) $db->setQuery($query, 0, 1)->loadResult());

				if ($value !== '' && preg_match('#^https?://#i', $value)) {
					return $value;
				}
			}
		} catch (\Throwable $e) {
			// No schema access, no such column: there is simply no link to send.
		}

		return '';
	}

	/**
	 * The three letter currency code for a VirtueMart currency id.
	 *
	 * @param   int  $currencyId  VirtueMart currency id.
	 *
	 * @return  string
	 *
	 * @since   1.6.0
	 */
	private function currencyCode(int $currencyId): string
	{
		if ($currencyId < 1) {
			return '';
		}

		$db    = Factory::getContainer()->get(DatabaseInterface::class);
		$query = $db->getQuery(true)
			->select($db->quoteName('currency_code_3'))
			->from($db->quoteName('#__virtuemart_currencies'))
			->where($db->quoteName('virtuemart_currency_id') . ' = :id')
			->bind(':id', $currencyId, \Joomla\Database\ParameterType::INTEGER);
		$db->setQuery($query);

		return (string) $db->loadResult();
	}

	/**
	 * First, middle and last name of the order's billing address.
	 *
	 * @param   int  $orderId  VirtueMart order id.
	 *
	 * @return  string
	 *
	 * @since   1.6.0
	 */
	private function customerName(int $orderId): string
	{
		if ($orderId < 1) {
			return '';
		}

		$db    = Factory::getContainer()->get(DatabaseInterface::class);
		$query = $db->getQuery(true)
			->select($db->quoteName(['first_name', 'middle_name', 'last_name']))
			->from($db->quoteName('#__virtuemart_order_userinfos'))
			->where($db->quoteName('virtuemart_order_id') . ' = :id')
			->where($db->quoteName('address_type') . ' = ' . $db->quote('BT'))
			->bind(':id', $orderId, \Joomla\Database\ParameterType::INTEGER);
		$db->setQuery($query, 0, 1);
		$row = $db->loadObject();

		if (!$row) {
			return '';
		}

		$parts = [];

		foreach (['first_name', 'middle_name', 'last_name'] as $field) {
			if (isset($row->$field) && '' !== trim((string) $row->$field)) {
				$parts[] = trim((string) $row->$field);
			}
		}

		return trim(implode(' ', $parts));
	}
}
