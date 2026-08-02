<?php

/**
 * @package     Joomla.Site
 * @subpackage  mod_lm_proverb
 *
 * @copyright   Copyright (C) LOMART. Tous droits réservés.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

$quoteText = '';
$author    = '';

if ($assisted && is_array($quote)) {
	$quoteText = nl2br(
		htmlspecialchars($quote['text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
		false
	);
	$author = htmlspecialchars($quote['author'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<div class="lm-proverb<?php echo $moduleclass_sfx; ?>">
	<?php if ($assisted && $quote !== null) : ?>
		<blockquote class="lm-proverb__quote">
			<p class="lm-proverb__text">
				<?php if ($quote_italic) : ?><em><?php endif; ?>
				<?php if ($quote_bold) : ?><strong class="lm-proverb__quote-bold"><?php endif; ?>
				<?php echo $quoteText; ?>
				<?php if ($quote_bold) : ?></strong><?php endif; ?>
				<?php if ($quote_italic) : ?></em><?php endif; ?>
			</p>
			<?php if ($author !== '') : ?>
				<footer class="lm-proverb__attribution">
					<?php if ($author_dash) : ?><span class="lm-proverb__dash" aria-hidden="true">&mdash;</span> <?php endif; ?>
					<?php if ($author_bold) : ?><strong class="lm-proverb__author"><?php endif; ?>
					<?php if ($author_italic) : ?><em class="lm-proverb__author-italic"><?php endif; ?>
					<?php echo $author; ?>
					<?php if ($author_italic) : ?></em><?php endif; ?>
					<?php if ($author_bold) : ?></strong><?php endif; ?>
				</footer>
			<?php endif; ?>
		</blockquote>
	<?php else : ?>
		<?php // Legacy mode intentionally allows administrator-supplied HTML. ?>
		<?php echo $content; ?>
	<?php endif; ?>
</div>
