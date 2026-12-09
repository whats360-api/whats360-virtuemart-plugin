<?php
/**
 * @package     Whats360 Order Alerts
 * @subpackage  plg_system_whats360vmc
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

namespace Whats360\Plugin\System\Whats360Vmc\Extension;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Log\Log;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Session\Session;
use Joomla\Database\DatabaseInterface;
use Joomla\Database\ParameterType;
use Whats360\Plugin\System\Whats360Vmc\Admin\Tab\Whats360Tab;
use Whats360\Plugin\System\Whats360Vmc\Admin\TabRegistry;
use Whats360\Plugin\System\Whats360Vmc\Service\Ai;
use Whats360\Plugin\System\Whats360Vmc\Service\Api;
use Whats360\Plugin\System\Whats360Vmc\Service\Sender;
use Whats360\Plugin\System\Whats360Vmc\Service\Template;

/**
 * Sends a chat message to the shop owner when a shop creates an order, or moves
 * one to another status, through the Whats360 messaging service.
 *
 * It owns the settings, the screens, the send path and the log, and it accepts
 * one plain event from any store bridge: onWhats360VmOrderAlert. It never changes
 * an order, a price or a status, and it never blocks a page.
 * Every attempt, and every reason for not attempting, is written to its own log
 * table so a shop owner can see what happened without reading PHP.
 *
 * @since  1.0.0
 */
final class Whats360 extends CMSPlugin
{
	/**
	 * Load the plugin's own language file with the plugin.
	 *
	 * @var    string
	 * @since  1.0.0
	 */
	protected $autoloadLanguage = true;

	/**
	 * Database driver.
	 *
	 * @var    DatabaseInterface
	 * @since  1.0.0
	 */
	private $db;

	/**
	 * Seconds one request to the service may take.
	 *
	 * @var    int
	 * @since  1.0.0
	 */
	private const TIMEOUT = 30;

	/**
	 * Which template the last message came from, for the log.
	 *
	 * @var    string
	 * @since  1.2.9
	 */
	private string $templateSource = '';

	/**
	 * Load the plugin's language file before anything is written to the log.
	 *
	 * The log stores the sentence a skip reason names, not the key. Without this
	 * the owner reads PLG_SYSTEM_WHATS360VMC_SKIP_NO_TOKEN in the log, which is
	 * the one place they look when a message did not arrive.
	 *
	 * @return  void
	 *
	 * @since   1.0.0
	 */
	private function ensureLanguage(): void
	{
		static $loaded = false;

		if ($loaded)
		{
			return;
		}

		$loaded = true;

		foreach ([JPATH_PLUGINS . '/system/whats360vmc', JPATH_ADMINISTRATOR, JPATH_SITE] as $base) {
			try {
				Factory::getLanguage()->load('plg_system_whats360vmc', $base);
			} catch (\Throwable $e) {
				// A missing language file must not stop an order.
			}
		}
	}

	/**
	 * The sentence behind a language key, with a hard English fallback.
	 *
	 * A raw key in the log is worse than a sentence in the wrong language: the
	 * owner reads the log to find out why a message did not arrive.
	 *
	 * @param   string  $key  Language key.
	 *
	 * @return  string
	 *
	 * @since   1.0.0
	 */
	private function skipReason(string $key): string
	{
		$text = Text::_($key);

		if ($text !== $key) {
			return $text;
		}

		$defaults = [
			'PLG_SYSTEM_WHATS360VMC_SKIP_NO_TOKEN'        => 'Not sent: the API token is empty.',
			'PLG_SYSTEM_WHATS360VMC_SKIP_NO_DEVICE'       => 'Not sent: the device (instance) is empty.',
			'PLG_SYSTEM_WHATS360VMC_SKIP_NO_TOKEN_NO_DEVICE' => 'Not sent: the API token and the device are both empty.',
			'PLG_SYSTEM_WHATS360VMC_SKIP_NO_HOOKURL'      => 'Not sent: the HookURL is empty.',
			'PLG_SYSTEM_WHATS360VMC_SKIP_NO_RECIPIENTS'   => 'Not sent: no recipient number is set.',
			'PLG_SYSTEM_WHATS360VMC_SKIP_EMPTY_TEMPLATE'  => 'Not sent: the message is empty.',
			'PLG_SYSTEM_WHATS360VMC_SKIP_BAD_NUMBER'      => 'Not sent: the number is not valid. Use the international form, for example 201012345678, with no leading zero.',
			'PLG_SYSTEM_WHATS360VMC_SKIP_ALREADY_SENT'    => 'Not sent: this message was already sent for this order.',
		];

		return $defaults[$key] ?? $key;
	}

	/**
	 * The generic order event. Any store, component or template can raise it.
	 *
	 * A store adapter builds one plain array and fires this event; nothing in the
	 * array is specific to a shop. Recognised keys:
	 *
	 *   event          order_created, order_confirmed, order_cancelled, order_shipped, order_refunded
	 *   order_id       the store's own order id (integer, required)
	 *   order_number   the number the shop shows the customer
	 *   order_total    the order total as a number
	 *   order_currency currency code, such as EGP
	 *   customer_name  the customer's name
	 *   order_status   the order status as the shop shows it, such as Shipped
	 *   tracking_link  the shipment tracking URL, empty when the shop has none
	 *   customer_phone the customer's phone, also usable as a recipient
	 *   store          the shop's name, for the log
	 *
	 * @param   array  $data  The order, in the shape above.
	 *
	 * @return  void
	 *
	 * @since   1.4.0
	 */
	public function onWhats360VmOrderAlert($data = null): void
	{
		$this->ensureLanguage();

		// Bridges dispatch this through the Joomla dispatcher, which hands the
		// listener an event object; the legacy positional array is still accepted
		// so an older bridge that fires the plain array keeps working.
		if ($data instanceof \Joomla\Event\EventInterface) {
			$args = $data->getArguments();
			$data = $args['data'] ?? ($args[0] ?? null);
		}

		if (!\is_array($data)) {
			return;
		}

		$event = isset($data['event']) ? trim((string) $data['event']) : '';

		if ($event === '' || !isset($data['order_id']) || (int) $data['order_id'] < 1) {
			return;
		}

		// Only an event the owner has a switch for may send. The switch name is
		// derived from the event name, and a name nobody has configured must not
		// fall back to "on": any third party able to fire this event could
		// otherwise send messages the owner switched off.
		$switch = 'enable_' . substr($event, 6);

		if (!$this->params->exists($switch)) {
			return;
		}

		$this->handle($event, $data, $switch);
	}

	/**
	 * The message for one event, in the language of the order.
	 *
	 * The per-event boxes come first: templates[event][language]. When the order
	 * language has no box of its own, the same language without its region is
	 * tried (ar for ar-EG), then the first box that is not empty, and only then
	 * the single message on the Plugin tab. An owner who never opens the
	 * Templates tab keeps the one message they already wrote.
	 *
	 * @param   string  $event  Event key, order_created or order_confirmed.
	 * @param   array   $order  The order, in the shape the event documents.
	 *
	 * @return  string
	 *
	 * @since   1.2.8
	 */
	private function templateFor(string $event, array $order): string
	{
		$all = $this->params->get('templates', []);

		// Joomla hands the stored value back as an object for a nested parameter,
		// as an array when it came from the form, and as a string if it was saved
		// as JSON. One shape from here on, so the rest of this method is one code
		// path and the screen and the send path always agree.
		if (\is_string($all)) {
			$all = json_decode($all, true);
		}

		if (\is_object($all)) {
			$all = json_decode(json_encode($all), true);
		}

		$this->templateSource = 'template: single';

		if (\is_array($all) && isset($all[$event]) && \is_array($all[$event])) {
			$byLanguage = $all[$event];
			$language   = $this->orderLanguage($order);

			if ($language !== '' && isset($byLanguage[$language]) && trim((string) $byLanguage[$language]) !== '') {
				$this->templateSource = 'template: ' . $event . '/' . $language;

				return (string) $byLanguage[$language];
			}

			$primary = strtolower(substr($language, 0, 2));

			foreach ($byLanguage as $tag => $text) {
				if (trim((string) $text) === '') {
					continue;
				}

				if ($primary !== '' && strtolower(substr((string) $tag, 0, 2)) === $primary) {
					$this->templateSource = 'template: ' . $event . '/' . $tag;

					return (string) $text;
				}
			}

			foreach ($byLanguage as $tag => $text) {
				if (trim((string) $text) !== '') {
					$this->templateSource = 'template: ' . $event . '/' . $tag;

					return (string) $text;
				}
			}
		}

		return (string) $this->params->get('template', '');
	}

	/**
	 * The language of one order.
	 *
	 * The store adapter records the language the order was placed in. When it does
	 * not carry it, the language the site is being viewed in is the best answer
	 * left, and an empty string is the honest one when neither is there.
	 *
	 * @param   array   $order  The order, in the shape the event documents.
	 *
	 * @return  string
	 *
	 * @since   1.2.8
	 */
	private function orderLanguage(array $order): string
	{
		$tag = trim((string) ($order['language'] ?? ''));

		if ($tag !== '') {
			return $tag;
		}

		try {
			return (string) Factory::getApplication()->getLanguage()->getTag();
		} catch (\Throwable $e) {
			return '';
		}
	}

	/**
	 * Build the message for one event and send it to every recipient.
	 *
	 * @param   string  $event       Event key, order_created or order_confirmed.
	 * @param   array   $order       The order, in the shape the event documents.
	 * @param   string  $switch      Name of the parameter that switches this event on.
	 *
	 * @return  void
	 *
	 * @since   1.0.0
	 */
	private function handle(string $event, array $order, string $switch): void
	{

		// The owner's switch comes first: a switched off event costs nothing and writes nothing.
		if (!(int) $this->params->get($switch, 1)) {
			return;
		}

		$orderId = (int) ($order['order_id'] ?? 0);

		if ($orderId < 1) {
			return;
		}

		$numbers  = $this->numbers($order);
		$template = $this->templateFor($event, $order);

		$missing = $this->sender()->missing();

		if ($missing !== '') {
			$this->writeLog($event, $orderId, '', 'skipped', 0, '', '', $this->skipReason($missing));

			return;
		}

		if ($numbers === []) {
			$this->writeLog($event, $orderId, '', 'skipped', 0, '', '', $this->skipReason('PLG_SYSTEM_WHATS360VMC_SKIP_NO_RECIPIENTS'));

			return;
		}

		if (trim($template) === '') {
			$this->writeLog($event, $orderId, '', 'skipped', 0, '', '', $this->skipReason('PLG_SYSTEM_WHATS360VMC_SKIP_EMPTY_TEMPLATE'));

			return;
		}

		$message = $this->render($template, $this->values($order));
		$name    = $this->customerName($order);

		foreach ($numbers as $number) {
			$jid = $this->toJid($number);

			if ($jid === '') {
				$this->writeLog($event, $orderId, (string) $number, 'skipped', 0, $message, '', $this->skipReason('PLG_SYSTEM_WHATS360VMC_SKIP_BAD_NUMBER'));

				continue;
			}

			// One message per order, event and recipient, however often the event
			// fires. The check and the send are held under one lock, so two
			// requests arriving together cannot both pass the check and both send.
			$lock = $this->lock($event, $orderId, $jid);

			if ($lock['state'] === 'busy') {
				$this->writeLog($event, $orderId, $jid, 'skipped', 0, $message, '', $this->skipReason('PLG_SYSTEM_WHATS360VMC_SKIP_ALREADY_SENT'));

				continue;
			}

			try {
				if ($this->alreadyLogged($event, $orderId, $jid)) {
					$this->writeLog($event, $orderId, $jid, 'skipped', 0, $message, '', $this->skipReason('PLG_SYSTEM_WHATS360VMC_SKIP_ALREADY_SENT'));

					continue;
				}

				$this->send($event, $orderId, $jid, $message, $name);
			} finally {
				$this->unlock($lock['name']);
			}
		}
	}

	/**
	 * Post one message to the service and log the result.
	 *
	 * @param   string  $event    Event key.
	 * @param   int     $orderId  The store's order id.
	 * @param   string  $jid      Recipient in JID form.
	 * @param   string  $message  Message text.
	 * @param   string  $token    Account API token.
	 * @param   string  $device   Device identifier.
	 *
	 * @return  void
	 *
	 * @since   1.0.0
	 */
	private function send(string $event, int $orderId, string $jid, string $message, string $name = ''): void
	{
		$result = $this->sender()->send($jid, $message, $name);

		// Two columns, two owners: our wording goes in the message column, and the
		// response column holds the service's own body and nothing else. A row that
		// mixes our sentence into their JSON is a row nobody can read at a glance.
		$this->writeLog(
			$event,
			$orderId,
			$jid,
			$result['ok'] ? 'sent' : 'failed',
			(int) $result['code'],
			$message,
			(string) $result['raw'],
			trim(($result['ok'] ? '' : (string) $result['error']) . ' ' . $this->templateSource)
		);
	}

	/**
	 * The send service, built from the settings. One place decides whether the
	 * message leaves through the HookURL or through the direct API.
	 *
	 * @return  Sender
	 *
	 * @since   1.1.0
	 */
	private function sender(): Sender
	{
		return new Sender(
			[
				'mode'        => (string) $this->params->get('mode', 'api'),
				'hook_url'    => (string) $this->params->get('hook_url', ''),
				'hook_secret' => (string) $this->params->get('hook_secret', ''),
				'base_url'    => (string) $this->params->get('base_url', Api::BASE),
				'token'       => (string) $this->params->get('token', ''),
				'ai_key'      => (string) $this->params->get('ai_key', ''),
				'device'      => (string) $this->params->get('device', ''),
				'timeout'     => self::TIMEOUT,
			]
		);
	}

	/**
	 * Values available to the message template.
	 *
	 * @param   array   $order  The order, in the shape the event documents.
	 *
	 * @return  array<string, string>
	 *
	 * @since   1.0.0
	 */
	private function values(array $order): array
	{
		$number = '' !== trim((string) ($order['order_number'] ?? ''))
			? (string) $order['order_number']
			: (string) ($order['order_id'] ?? '');

		// A shop that has no customer name must not leave a hole in the sentence.
		// The fallback is a language string, so the message stays one sentence in
		// the site's own language instead of reading "Hi ,".
		$customer = trim((string) ($order['customer_name'] ?? ''));

		if ($customer === '')
		{
			$customer = Text::_('PLG_SYSTEM_WHATS360VMC_CUSTOMER_FALLBACK');
		}

		return [
			'{order_number}'   => $number,
			'{order_total}'    => number_format((float) ($order['order_total'] ?? 0), 2, '.', ''),
			'{order_currency}' => trim((string) ($order['order_currency'] ?? '')),
			'{customer_name}'  => $customer,
			'{order_status}'   => trim((string) ($order['order_status'] ?? '')),
			'{tracking_link}'  => trim((string) ($order['tracking_link'] ?? '')),
			'{customer_phone}' => trim((string) ($order['customer_phone'] ?? '')),
			'{site_name}'      => (string) Factory::getApplication()->getConfig()->get('sitename'),
		];
	}

	/**
	 * Customer name from the order, empty when the store did not pass one.
	 *
	 * @param   array   $order  The order, in the shape the event documents.
	 *
	 * @return  string
	 *
	 * @since   1.0.0
	 */
	private function customerName(array $order): string
	{
		// The store adapter passes the name it already has. No shop table is read here.
		return trim((string) ($order['customer_name'] ?? ''));
	}

	/**
	 * Recipient numbers from the settings, with {customer_phone} filled in.
	 *
	 * The field is a plain list, one number per line or separated by commas. The
	 * token {customer_phone} stands for the phone the order itself carries, so the
	 * customer can be a recipient the same way the WordPress build allows. An
	 * order with no phone adds no recipient and never stops the configured ones:
	 * a shop that does not collect a phone still reaches its own numbers.
	 *
	 * @param   array   $order  The order, in the shape the event documents.
	 *
	 * @return  array<int, string>
	 *
	 * @since   1.0.0
	 */
	private function numbers(array $order = []): array
	{
		$raw     = (string) $this->params->get('recipients', '');
		$phone   = trim((string) ($order['customer_phone'] ?? ''));
		$numbers = [];

		foreach (preg_split('/[,;\n]+/', $raw) ?: [] as $number) {
			$number = trim($number);

			if ($number === '') {
				continue;
			}

			if ($number === '{customer_phone}') {
				$number = $phone;
			}

			if ($number === '') {
				continue;
			}

			if (!\in_array($number, $numbers, true)) {
				$numbers[] = $number;
			}
		}

		return $numbers;
	}

	/**
	 * Turn a typed phone number into the JID the service expects.
	 *
	 * @param   string  $number  Phone number as typed.
	 *
	 * @return  string
	 *
	 * @since   1.0.0
	 */
	private function toJid(string $number): string
	{
		$digits = preg_replace('/[^0-9]/', '', $number);

		if (!\is_string($digits) || $digits === '') {
			return '';
		}

		if (str_starts_with($digits, '00')) {
			$digits = substr($digits, 2);
		}

		// A number typed in its local form ("01012345678") is not a WhatsApp
		// address: stripping the trunk zero sends the message to a different
		// account. Refusing it puts a clear reason in the log instead.
		if (str_starts_with($digits, '0')) {
			return '';
		}

		if (\strlen($digits) < 8) {
			return '';
		}

		return $digits . '@s.whatsapp.net';
	}

	/**
	 * Fill a template and clean up the punctuation an empty value leaves behind.
	 *
	 * The same rules the WordPress version of this plugin uses: a value the shop
	 * does not have must not leave "Hi ," or a label with nothing after it.
	 *
	 * @param   string  $template  Template text with placeholders.
	 * @param   array   $data      Placeholder => value.
	 *
	 * @return  string
	 *
	 * @since   1.0.0
	 */
	private function render(string $template, array $data): string
	{
		return Template::render($template, $data);
	}

	/**
	 * Take the per message lock, so one message goes out however many requests arrive together.
	 *
	 * The lock is a MySQL named lock, which is atomic across connections. On a
	 * database that has no named locks the call throws, and the state comes back
	 * as unavailable: the send then goes ahead under the older read-then-send
	 * check rather than stopping the message altogether.
	 *
	 * @param   string  $event    Event key.
	 * @param   int     $orderId  Order id.
	 * @param   string  $jid      Recipient.
	 *
	 * @return  array{name: string, state: string}
	 *
	 * @since   1.5.8
	 */
	private function lock(string $event, int $orderId, string $jid): array
	{
		$name = 'w360_' . md5($event . '|' . $orderId . '|' . $jid);

		try {
			$db     = $this->database();
			$result = $db->setQuery('SELECT GET_LOCK(' . $db->quote($name) . ', 10)')->loadResult();

			if ((int) $result === 1) {
				return ['name' => $name, 'state' => 'held'];
			}

			// 0 is a timeout, NULL is an error: either way this request must not send.
			return ['name' => '', 'state' => 'busy'];
		} catch (\Throwable $e) {
			return ['name' => '', 'state' => 'unavailable'];
		}
	}

	/**
	 * Release the per message lock.
	 *
	 * @param   string  $name  Lock name, empty when nothing was taken.
	 *
	 * @return  void
	 *
	 * @since   1.5.8
	 */
	private function unlock(string $name): void
	{
		if ($name === '') {
			return;
		}

		try {
			$db = $this->database();
			$db->setQuery('SELECT RELEASE_LOCK(' . $db->quote($name) . ')')->execute();
		} catch (\Throwable $e) {
			// The lock dies with the connection anyway.
		}
	}

	/**
	 * Whether this order, event and recipient already has a message.
	 *
	 * Two kinds of earlier row count, not one. A confirmed send counts, and so
	 * does an attempt the service answered with a 2xx that carried no status the
	 * plugin could read: that message may have gone out, and a second copy to
	 * the customer is worse than a message that never arrived. A definite
	 * refusal - no answer at all, a timeout, a 4xx or a 5xx - is not counted, so
	 * the next attempt is free to try again.
	 *
	 * @param   string  $event    Event key.
	 * @param   int     $orderId  Order id.
	 * @param   string  $jid      Recipient.
	 *
	 * @return  bool
	 *
	 * @since   1.0.0
	 */
	private function alreadyLogged(string $event, int $orderId, string $jid): bool
	{
		try {
			$db        = $this->database();
			$status    = $db->quoteName('status');
			$code      = $db->quoteName('http_code');
			$delivered = '(' . $status . ' = ' . $db->quote('sent')
				. ' OR (' . $status . ' = ' . $db->quote('failed')
				. ' AND ' . $code . ' >= 200'
				. ' AND ' . $code . ' < 300))';

			$query = $db->getQuery(true)
				->select('COUNT(*)')
				->from($db->quoteName('#__whats360vm_order_alerts_log'))
				->where($db->quoteName('event') . ' = ' . $db->quote($event))
				->where($db->quoteName('order_id') . ' = ' . $orderId)
				->where($db->quoteName('recipient') . ' = ' . $db->quote($jid))
				->where($delivered);

			return (int) $db->setQuery($query, 0, 1)->loadResult() > 0;
		} catch (\Throwable $e) {
			return false;
		}
	}

	/**
	 * Write one row to the plugin's log table.
	 *
	 * @param   string  $event     Event key.
	 * @param   int     $orderId   Order id.
	 * @param   string  $recipient Recipient or the number as typed.
	 * @param   string  $status    sent, failed or skipped.
	 * @param   int     $code      HTTP status code, 0 when nothing was sent.
	 * @param   string  $message   Message text.
	 * @param   string  $response  Service answer or reason, every secret already removed.
	 *
	 * @return  void
	 *
	 * @since   1.0.0
	 */
	private function writeLog(string $event, int $orderId, string $recipient, string $status, int $code, string $message, string $response, string $reason = ''): void
	{
		try {
			$db = $this->database();

			$row = (object) [
				'created'    => Factory::getDate()->toSql(),
				'event'      => $event,
				'order_id'   => $orderId,
				'recipient'  => $recipient,
				'status'     => $status,
				'http_code'  => $code,
				'message'    => $message,
				'reason'     => $reason,
				'response'   => $response,
			];

			$db->insertObject('#__whats360vm_order_alerts_log', $row, 'id');
		} catch (\Throwable $e) {
			// A log that cannot be written must never break the shop's checkout.
			try {
				Log::add('Whats360 Order Alerts: ' . $e->getMessage(), Log::ERROR, 'plg_system_whats360vmc');
			} catch (\Throwable $ignored) {
				// Nothing else to do.
			}
		}
	}

	/**
	 * The database driver.
	 *
	 * @return  DatabaseInterface
	 *
	 * @since   1.0.0
	 */
	private function database(): DatabaseInterface
	{
		if (!$this->db instanceof DatabaseInterface) {
			$this->db = Factory::getContainer()->get(DatabaseInterface::class);
		}

		return $this->db;
	}

	/**
	 * One test event from the settings screen.
	 *
	 * Reached through Joomla's own com_ajax, so the plugin exposes no URL of its
	 * own. Only a user who may manage plugins gets an answer, and the values come
	 * from the form as it stands, so an owner can test before saving.
	 *
	 * @return  array<string, mixed>
	 *
	 * @since   1.2.0
	 */
	public function onAjaxWhats360(): array
	{
		$app = Factory::getApplication();

		$identity = $app->getIdentity();

		if ($identity === null || !$identity->authorise('core.manage', 'com_plugins')) {
			return ['ok' => false, 'headline' => Text::_('JLIB_APPLICATION_ERROR_ACCESS_FORBIDDEN'), 'body' => ''];
		}

		// Every button on the settings screen posts the form token, so a request
		// that arrives without it is not answered whatever it asks for.
		if (!Session::checkToken('post')) {
			return ['ok' => false, 'headline' => Text::_('JINVALID_TOKEN_NOTICE'), 'body' => ''];
		}

		$input    = $app->getInput();

		// The AI button and the test button share this one entry point.
		$action = $input->getCmd('action', 'hooktest');

		if ($action === 'ai') {
			return $this->draftMessage();
		}

		if ($action === 'models') {
			return $this->modelList();
		}

		// An empty box means "use what is saved", the same rule the save path
		// follows: a test run from a screen whose boxes were never touched must
		// test the settings that are actually stored.
		$modeIn   = (string) $input->getCmd('mode', '');
		$mode     = $modeIn === '' ? (string) $this->params->get('mode', 'api') : ($modeIn === 'hookurl' ? 'hookurl' : 'api');
		$url      = trim((string) $input->getString('hook_url', ''));
		$secret   = trim((string) $input->getString('hook_secret', ''));
		$token    = trim((string) $input->getString('token', ''));

		// The secret boxes render empty on purpose, so an empty one here means
		// "use what is saved", exactly as an empty box on save does.
		if ($secret === '') {
			$secret = trim((string) $this->params->get('hook_secret', ''));
		}

		if ($token === '') {
			$token = trim((string) $this->params->get('token', ''));
		}

		$device   = trim((string) $input->getString('device', ''));
		$base     = trim((string) $input->getString('base_url', ''));
		$numbersRaw = (string) $input->getString('recipients', '');

		if ($device === '') {
			$device = trim((string) $this->params->get('device', ''));
		}

		if ($base === '') {
			$base = trim((string) $this->params->get('base_url', ''));
		}

		if (trim($numbersRaw) === '') {
			$numbersRaw = (string) $this->params->get('recipients', '');
		}

		$numbers  = array_values(array_filter(array_map('trim', preg_split('/[\s,;]+/', $numbersRaw))));

		if ($numbers === []) {
			return ['ok' => false, 'headline' => Text::_('PLG_SYSTEM_WHATS360VMC_HOOKTEST_NEEDS_RECIPIENT'), 'body' => ''];
		}

		if ($mode === 'hookurl' && stripos($url, 'https://') !== 0) {
			return ['ok' => false, 'headline' => Text::_('PLG_SYSTEM_WHATS360VMC_HOOKTEST_NEEDS_HTTPS'), 'body' => ''];
		}

		if ($mode === 'hookurl' && !$this->isPublicAddress($url)) {
			return ['ok' => false, 'headline' => Text::_('PLG_SYSTEM_WHATS360VMC_HOOKTEST_NEEDS_PUBLIC'), 'body' => ''];
		}

		if ($base !== '' && !$this->isPublicAddress($base)) {
			return ['ok' => false, 'headline' => Text::_('PLG_SYSTEM_WHATS360VMC_HOOKTEST_NEEDS_PUBLIC'), 'body' => ''];
		}

		if ($mode === 'api' && ($token === '' || $device === '')) {
			return ['ok' => false, 'headline' => Text::_('PLG_SYSTEM_WHATS360VMC_HOOKTEST_API_MODE'), 'body' => ''];
		}

		$sender = new Sender(
			[
				'mode'        => $mode,
				'hook_url'    => $url,
				'hook_secret' => $secret,
				'token'       => $token,
				'ai_key'      => (string) $this->params->get('ai_key', ''),
				'device'      => $device,
				'base_url'    => $base,
				'timeout'     => self::TIMEOUT,
			]
		);

		$testText = (string) Text::_('PLG_SYSTEM_WHATS360VMC_HOOKTEST_MESSAGE');

		if ($testText === 'PLG_SYSTEM_WHATS360VMC_HOOKTEST_MESSAGE' || trim($testText) === '') {
			$testText = 'Test from Whats360 Order Alerts. If you can read this on WhatsApp, your setup works.';
		}

		$testName = (string) Text::_('PLG_SYSTEM_WHATS360VMC_HOOKTEST_NAME');

		if ($testName === 'PLG_SYSTEM_WHATS360VMC_HOOKTEST_NAME') {
			$testName = 'Whats360 Order Alerts';
		}

		$testJid = $this->toJid((string) $numbers[0]);

		$result = $sender->send($testJid, $testText, $testName);

		// A test send is a send: it goes in the same log as every order event, so
		// the owner can see that it happened and can match the message in their
		// phone to a row here. Without this, a test that reached the customer left
		// no trace at all.
		$this->writeLog(
			'hooktest',
			0,
			$testJid,
			$result['ok'] ? 'sent' : 'failed',
			(int) $result['code'],
			$testText,
			(string) $result['raw'],
			trim((string) $result['error'])
		);

		return [
			'ok'       => (bool) $result['ok'],
			'headline' => $result['ok']
				? Text::_($mode === 'hookurl' ? 'PLG_SYSTEM_WHATS360VMC_HOOKTEST_OK' : 'PLG_SYSTEM_WHATS360VMC_HOOKTEST_OK_API')
				: (string) $result['error'],
			'body'     => (string) ($result['raw'] !== '' ? $result['raw'] : $result['error']),
			'code'     => (int) $result['code'],
			'mode'     => $mode,
		];
	}

	/**
	 * One draft from the AI button.
	 *
	 * The key and the model come from the plugin's own settings, the situation,
	 * tone and language come from the button, and the answer is text for the
	 * message field. Nothing is saved here and nothing is sent.
	 *
	 * @return  array<string, mixed>
	 *
	 * @since   1.2.5
	 */
	private function draftMessage(): array
	{
		Factory::getApplication()->getLanguage()->load('plg_system_whats360vmc', JPATH_PLUGINS . '/system/whats360');

		$input = Factory::getApplication()->getInput();

		$ai = new Ai($this->params);

		return $ai->draft(
			$input->getCmd('event', 'created'),
			$input->getCmd('tone', 'friendly'),
			$input->getString('language', 'English')
		);
	}

	/**
	 * The model ids the saved key can use, straight from Google.
	 *
	 * @return  array<string, mixed>
	 *
	 * @since   1.2.5
	 */
	private function modelList(): array
	{
		Factory::getApplication()->getLanguage()->load('plg_system_whats360vmc', JPATH_PLUGINS . '/system/whats360');

		return (new Ai($this->params))->models();
	}

	/**
	 * Whether a URL points at a public host.
	 *
	 * The test button is there to reach the owner's own gateway, not whatever
	 * the site can see on its own network, so loopback, private, link-local and
	 * reserved addresses are refused before any request leaves the server.
	 *
	 * @param   string  $url  The URL to check.
	 *
	 * @return  boolean
	 *
	 * @since   1.5.6
	 */
	private function isPublicAddress(string $url): bool
	{
		$host = strtolower(trim((string) parse_url($url, PHP_URL_HOST), '[]'));

		if ($host === '') {
			return false;
		}

		if ($host === 'localhost' || str_ends_with($host, '.localhost')
			|| str_ends_with($host, '.local') || str_ends_with($host, '.internal')) {
			return false;
		}

		if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
			return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
		}

		$resolved = @gethostbynamel($host);

		// A name that does not resolve cannot be dialled at all; the send then
		// fails with its own error, so nothing is refused here for that.
		if (!\is_array($resolved) || $resolved === []) {
			return true;
		}

		foreach ($resolved as $ip) {
			if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
				return false;
			}
		}

		$records = @dns_get_record($host, DNS_AAAA);

		if (\is_array($records)) {
			foreach ($records as $record) {
				$ipv6 = (string) ($record['ipv6'] ?? '');

				if ($ipv6 !== '' && filter_var($ipv6, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
					return false;
				}
			}
		}

		return true;
	}

	/**
	 * The admin screens this plugin offers.
	 *
	 * Every screen is a class behind TabInterface and is added here, in order.
	 * The WordPress build's tabs() does the same job; this is the Joomla seam,
	 * so the remaining screens (connection, devices, send, campaigns, templates,
	 * reports, log, subscription, guide, terms) are each one class and one line
	 * here, and nothing else changes.
	 *
	 * @return  TabRegistry
	 *
	 * @since   1.1.0
	 */
	public function adminTabs(): TabRegistry
	{
		$registry = new TabRegistry();
		$registry->add(new Whats360Tab($this->params));

		return $registry;
	}
}
