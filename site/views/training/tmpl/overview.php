<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('certification.css');

$base  = $this->base;
$level = (int) $this->level;
$total = max(1, (int) $this->total);
$pct   = max(0, min(100, (int) round($level / $total * 100)));
?>

<?php Helpers\Html::psrsearch_navbar(''); ?>

<div class="contentpane cert-page">
	<div class="contentpaneopen">
		<div class="cert-container">

			<div class="cert-eyebrow">
				<span>Certification</span>
				<span class="cert-badge"><?= $level ?> / <?= $total ?> levels</span>
			</div>

			<div class="cert-progress">
				<div class="bar"><span style="width:<?= $pct ?>%"></span></div>
				<div class="label"><?= $level ?> of <?= $total ?> levels complete</div>
			</div>

			<?php if ($this->getError()): ?>
				<p class="cert-error"><?php echo $this->getError(); ?></p>
			<?php endif ?>

			<?php if (trim((string) $this->page_content) !== ''): ?>
				<div class="cert-intro">
					<?php echo Html::content('prepare', $this->page_content, '', 'com_psrsearch.certification.text'); ?>
				</div>
			<?php else: ?>
				<div class="cert-intro">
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
				</div>
			<?php endif ?>

			<div class="cert-actions">
				<?php if ($this->next): ?>
					<p class="cert-next">Next up: <strong><?= htmlspecialchars($this->next['cert_title']) ?></strong></p>
					<form action="<?= $base ?>/start" method="post">
						<?php echo Html::input('token'); ?>
						<button type="submit" class="cert-btn">Get started</button>
					</form>
					<?php if ($level > 0): ?>
						<form action="<?= $base ?>/reset" method="post"
							onsubmit="return confirm('This clears your certification progress and starts over. Continue?');">
							<?php echo Html::input('token'); ?>
							<button type="submit" class="cert-btn ghost">Start over</button>
						</form>
					<?php endif ?>
				<?php else: ?>
					<p class="cert-done">You've completed every certification level — you're certified!</p>
				<?php endif ?>
			</div>

		</div>
	</div>
</div>
