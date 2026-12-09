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

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;

/**
 * One message per event, and one per language inside each event.
 *
 * The value is a nested array: templates[event][language] = text. Joomla stores
 * the whole array as one parameter, so nothing here needs a table, and an
 * uninstall takes it with the rest of the settings.
 *
 * @since  1.2.8
 */
class JFormFieldTemplates extends FormField
{
	/**
	 * Field type.
	 *
	 * @var    string
	 * @since  1.2.8
	 */
	protected $type = 'Templates';

	/**
	 * The events, in the order the plugin sends them.
	 *
	 * @return  array<string, string>
	 *
	 * @since   1.2.8
	 */
	public static function events(): array
	{
		return [
			'order_created'   => Text::_('PLG_SYSTEM_WHATS360VMC_EVENT_CREATED'),
			'order_confirmed' => Text::_('PLG_SYSTEM_WHATS360VMC_EVENT_CONFIRMED'),
			'order_shipped'   => Text::_('PLG_SYSTEM_WHATS360VMC_EVENT_SHIPPED'),
			'order_delivered' => Text::_('PLG_SYSTEM_WHATS360VMC_EVENT_DELIVERED'),
			'order_cancelled' => Text::_('PLG_SYSTEM_WHATS360VMC_EVENT_CANCELLED'),
			'order_refunded'  => Text::_('PLG_SYSTEM_WHATS360VMC_EVENT_REFUNDED'),
		];
	}

	/**
	 * The language codes the boxes are drawn for.
	 *
	 * @return  array<int, string>
	 *
	 * @since   1.2.8
	 */
	private function languages(): array
	{
		$list = (string) $this->form->getValue('template_languages', 'params', '');
		$list = str_replace(["\r", "\n", ";"], ',', $list);

		$out = [];

		foreach (explode(',', $list) as $tag) {
			$tag = trim($tag);

			if ($tag === '') {
				continue;
			}

			$out[] = $tag;
		}

		if ($out === []) {
			// Nothing declared: draw one box per event, in the site language.
			$out[] = (string) ComponentHelper::getParams('com_languages')->get('site', 'en-GB');
		}

		return array_values(array_unique($out));
	}

	/**
	 * The boxes.
	 *
	 * @return  string
	 *
	 * @since   1.2.8
	 */
	protected function getInput(): string
	{
		$value = \is_array($this->value) ? $this->value : [];
		$langs = $this->languages();
		$html  = '<div class="whats360vm-templates">';

		foreach (self::events() as $event => $label) {
			$html .= '<div class="card mb-3"><div class="card-body">'
				. '<h4 class="card-title">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</h4>';

			foreach ($langs as $lang) {
				$text = isset($value[$event][$lang]) ? (string) $value[$event][$lang] : '';
				$id   = 'whats360vm_tpl_' . $event . '_' . preg_replace('/[^A-Za-z0-9]/', '_', $lang);

				$html .= '<div class="mb-2">'
					. '<label class="form-label small" for="' . $id . '">'
					. htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') . '</label>'
					. '<textarea class="form-control" rows="3" id="' . $id . '"'
					. ' name="jform[params][templates][' . $event . '][' . htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') . ']">'
					. htmlspecialchars($text, ENT_QUOTES, 'UTF-8')
					. '</textarea></div>';
			}

			$html .= '</div></div>';
		}

		$html .= '</div>';

		return $html;
	}
}
