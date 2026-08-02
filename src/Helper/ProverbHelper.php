<?php

/**
 * @package     Joomla.Site
 * @subpackage  mod_lm_proverb
 *
 * @copyright   Copyright (C) LOMART. Tous droits réservés.
 * @license     GNU General Public License version 2 or later
 */

namespace Lomart\Module\LmProverb\Site\Helper;

defined('_JEXEC') or die;

final class ProverbHelper
{
	/**
	 * Convert the repeatable subform value into a clean list of quotations.
	 *
	 * @return array<int, array{text: string, author: string}>
	 */
	public static function parseStructuredQuotes(mixed $value): array
	{
		if (is_string($value)) {
			$decoded = json_decode($value, true);
			$value   = is_array($decoded) ? $decoded : [];
		} elseif (is_object($value) && method_exists($value, 'toArray')) {
			$value = $value->toArray();
		} elseif (is_object($value)) {
			$value = (array) $value;
		}

		if (!is_array($value)) {
			return [];
		}

		$quotes = [];

		foreach ($value as $entry) {
			if (is_object($entry) && method_exists($entry, 'toArray')) {
				$entry = $entry->toArray();
			} elseif (is_object($entry)) {
				$entry = (array) $entry;
			}

			if (!is_array($entry)) {
				continue;
			}

			$text   = $entry['text'] ?? '';
			$author = $entry['author'] ?? '';

			if (!is_scalar($text) || !is_scalar($author)) {
				continue;
			}

			$text   = trim((string) $text);
			$author = trim((string) $author);

			if ($text === '') {
				continue;
			}

			$quotes[] = [
				'text'   => $text,
				'author' => $author,
			];
		}

		return $quotes;
	}

	/**
	 * Convert the textarea value into a clean, sequential list of phrases.
	 *
	 * @return array<int, string>
	 */
	public static function parsePhrases(string $value): array
	{
		$lines   = preg_split('/\R/u', $value) ?: [];
		$phrases = [];

		foreach ($lines as $line) {
			$line = trim($line);

			if ($line !== '') {
				$phrases[] = $line;
			}
		}

		return $phrases;
	}

	/**
	 * Select a random phrase or the phrase for the configured time cycle.
	 *
	 * @param  array<int, string>  $phrases
	 */
	public static function selectPhrase(
		array $phrases,
		int|string $mode,
		string $dateOrigin,
		?int $timestamp = null,
		string $timeZone = 'UTC'
	): string {
		$selected = self::selectItem($phrases, $mode, $dateOrigin, $timestamp, $timeZone);

		return is_string($selected) ? $selected : '';
	}

	/**
	 * Select an item randomly or according to the configured time cycle.
	 */
	public static function selectItem(
		array $items,
		int|string $mode,
		string $dateOrigin,
		?int $timestamp = null,
		string $timeZone = 'UTC'
	): mixed {
		$items = array_values($items);
		$count = count($items);

		if ($count === 0) {
			return null;
		}

		if ($mode === 'monthly') {
			$period = self::calendarMonthPeriod($dateOrigin, $timestamp ?? time(), $timeZone);
			$index  = (($period % $count) + $count) % $count;

			return $items[$index];
		}

		$seconds = is_numeric($mode) ? (int) $mode : 0;

		if ($seconds <= 0) {
			return $items[array_rand($items)];
		}

		$now     = $timestamp ?? time();
		$origin  = strtotime($dateOrigin);
		$origin  = $origin === false ? $now : $origin;
		$period = (int) floor(($now - $origin) / $seconds);
		$index  = (($period % $count) + $count) % $count;

		return $items[$index];
	}

	/**
	 * Calculate the number of calendar-month boundaries since the origin.
	 */
	private static function calendarMonthPeriod(
		string $dateOrigin,
		int $timestamp,
		string $timeZone
	): int {
		try {
			$zone = new \DateTimeZone($timeZone);
		} catch (\Exception) {
			$zone = new \DateTimeZone('UTC');
		}

		$now = (new \DateTimeImmutable('@' . $timestamp))->setTimezone($zone);

		try {
			$origin = new \DateTimeImmutable($dateOrigin, $zone);
		} catch (\Exception) {
			$origin = $now;
		}

		$origin = $origin->setTimezone($zone);

		$nowMonth    = ((int) $now->format('Y') * 12) + (int) $now->format('n');
		$originMonth = ((int) $origin->format('Y') * 12) + (int) $origin->format('n');

		return $nowMonth - $originMonth;
	}
}
