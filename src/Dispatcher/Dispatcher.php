<?php

/**
 * @package     Joomla.Site
 * @subpackage  mod_lm_proverb
 *
 * @copyright   Copyright (C) LOMART. Tous droits réservés.
 * @license     GNU General Public License version 2 or later
 */

namespace Lomart\Module\LmProverb\Site\Dispatcher;

defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Plugin\PluginHelper;
use Lomart\Module\LmProverb\Site\Helper\ProverbHelper;

final class Dispatcher extends AbstractModuleDispatcher
{
	protected function getLayoutData(): array
	{
		$data   = parent::getLayoutData();
		$params = $data['params'];

		$modeValue  = $params->get('mode', 0);
		$mode       = $modeValue === 'monthly' ? 'monthly' : (int) $modeValue;
		$dateOrigin = (string) $params->get('date_origin', 'NOW');
		$timeZone   = (string) $this->app->get('offset', 'UTC');
		$inputMode  = (string) $params->get('input_mode', 'assisted');
		$quotes     = ProverbHelper::parseStructuredQuotes($params->get('quotes', []));
		$assisted   = $inputMode !== 'legacy' && $quotes !== [];
		$quote      = null;
		$content    = '';
		$debugItems = [];

		if ($assisted) {
			$quote      = ProverbHelper::selectItem($quotes, $mode, $dateOrigin, null, $timeZone);
			$debugItems = array_column($quotes, 'text');
		} else {
			$phrases    = ProverbHelper::parsePhrases((string) $params->get('proverb', ''));
			$phrase     = ProverbHelper::selectPhrase($phrases, $mode, $dateOrigin, null, $timeZone);
			$content    = (string) $params->get('prefix', '')
				. $phrase
				. (string) $params->get('suffix', '');
			$debugItems = $phrases;

			if ((bool) $params->get('prepare_content', 0)) {
				PluginHelper::importPlugin('content');
				$content = HTMLHelper::_('content.prepare', $content, '', 'mod_lm_proverb.content');
			}
		}

		if ((bool) $params->get('debug', 0)) {
			$preview = array_map(
				static fn (string $item): string => substr(trim(strip_tags($item)), 0, 120),
				array_slice($debugItems, 0, 25)
			);

			$this->app->enqueueMessage(
				Text::sprintf('MOD_LMP_DEBUG_MESSAGE', count($debugItems), implode(' | ', $preview)),
				'notice'
			);
		}

		$data['assisted']           = $assisted;
		$data['quote']              = is_array($quote) ? $quote : null;
		$data['quote_italic']       = (bool) $params->get('quote_italic', 1);
		$data['quote_bold']         = (bool) $params->get('quote_bold', 0);
		$data['author_bold']        = (bool) $params->get('author_bold', 1);
		$data['author_italic']      = (bool) $params->get('author_italic', 0);
		$data['author_dash']        = (bool) $params->get('author_dash', 1);
		$data['content']            = $content;
		$data['moduleclass_sfx']    = htmlspecialchars(
			(string) $params->get('moduleclass_sfx', ''),
			ENT_QUOTES | ENT_SUBSTITUTE,
			'UTF-8'
		);

		return $data;
	}
}
