<?php

use \Components\Psrsearch\Helpers;

$this->css();

$base = $this->base;
?>

<?php Helpers\Html::psrsearch_navbar(''); ?>

<div class="contentpane">

	<header id="content-header">
		<div class="column">
			<h2>Certification</h2>
			<h4>Completed levels: <?= (int) $this->level ?> / 5</h4>
		</div>
	</header>

	<div class="contentpaneopen">

		<?php if ($this->getError()): ?>
			<section class="flex light column">
				<div class="flex column">
					<p class="error"><?php echo $this->getError(); ?></p>
				</div>
			</section>
		<?php endif ?>

		<section class="flex light column">
			<div class="flex column">
				<h3><?= htmlspecialchars($this->member['firstname']) ?>, welcome to the Pulsar Science Collaboratory</h3>
				<p>
					Thank you for helping search for pulsars in data from the Green Bank Telescope.
					Before you grade real candidates, this short certification walks you through the
					kinds of plots you'll see. There are five levels, each with ten plots — identify
					eight correctly to pass a level and move on. Pass them all and you're certified.
				</p>
				<ul>
					<li><strong>Level 1 — Is it a pulsar?</strong> Tell pulsars from noise.</li>
					<li><strong>Level 2 — Identify the pulsar.</strong> Match a plot to its ATNF catalog name.</li>
					<li><strong>Level 3 — RFI or noise?</strong> Distinguish interference from noise.</li>
					<li><strong>Level 4 — Full plot analysis.</strong> Grade the four sub-plots and classify.</li>
					<li><strong>Level 5 — Single-pulse plots.</strong> Grade single-pulse candidates.</li>
				</ul>

				<?php if ($this->next): ?>
					<p>Your next level: <strong><?= htmlspecialchars($this->next['cert_title']) ?></strong>.</p>
					<div class="flex">
						<form action="<?= $base ?>/start" method="post" style="display:inline">
							<?php echo Helpers\Html::input('token'); ?>
							<button type="submit" class="button">Get started</button>
						</form>

						<?php if ($this->level > 0): ?>
							<form action="<?= $base ?>/reset" method="post" style="display:inline; margin-left:1rem"
								onsubmit="return confirm('This clears your certification progress and starts over. Continue?');">
								<?php echo Helpers\Html::input('token'); ?>
								<button type="submit" class="button secondary">Start over</button>
							</form>
						<?php endif ?>
					</div>
				<?php else: ?>
					<p>You've completed every certification level. You're certified!</p>
				<?php endif ?>
			</div>
		</section>

	</div>
</div>
