<?php
/**
 * Shared "you finished this level" panel (score + pass/fail + next action).
 * Included by the per-level layouts when $this->finished is true. Uses the
 * $base / $cert locals set in _header.php.
 */
use \Components\Psrsearch\Helpers;
?>
		<section class="flex light column">
			<div class="flex column">
				<h3>You finished this level.</h3>
				<p>You scored <strong><?= (int) $this->score ?>%</strong>.</p>

				<?php if ($this->passed): ?>
					<p>You passed <strong><?= htmlspecialchars($cert['cert_title']) ?></strong>.</p>
					<form action="<?= $base ?>/start" method="post">
						<?php echo Helpers\Html::input('token'); ?>
						<button type="submit" class="button">Continue to the next level</button>
					</form>
				<?php else: ?>
					<p>You're close. Review the videos and study materials, then try this level again.</p>
					<form action="<?= $base ?>/start" method="post">
						<?php echo Helpers\Html::input('token'); ?>
						<button type="submit" class="button">Try again</button>
					</form>
				<?php endif ?>
			</div>
		</section>
