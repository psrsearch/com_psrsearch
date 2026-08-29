<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('certification.css');

$base     = $this->base;
$cert     = $this->cert;
$level    = (int) $this->level;
$gradeUrl = $base . '/' . $cert['cert_name'];
?>

<?php Helpers\Html::psrsearch_navbar(''); ?>

<div class="contentpane cert-page">
	<div class="contentpaneopen">
		<div class="cert-container">

			<div class="cert-eyebrow">
				<span>Level <?= (int) $cert['cert_type'] ?> · <?= htmlspecialchars($cert['cert_title']) ?></span>
				<span class="cert-badge">10 plots</span>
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
					<h3>Welcome back, <?= htmlspecialchars($this->member['firstname']) ?></h3>
					<?php if ($level == 0): ?>
						<p>It looks like you're working on your very first certification. Let's get started!</p>
					<?php endif ?>
					<?php
					// Fall back to the level's short description, stripped of markdown.
					$d = (string) $cert['cert_description'];
					$d = preg_replace('/^\s{0,3}#{1,6}\s*/m', '', $d);      // headings
					$d = preg_replace('/\[([^\]]*)\]\([^)]*\)/', '$1', $d);  // links -> text
					$d = preg_replace('/(\*\*|__|\*|_|`)/', '', $d);         // emphasis
					$d = trim(preg_replace('/\s+/', ' ', $d));
					?>
					<?php if ($d !== ''): ?>
						<p><?= htmlspecialchars($d) ?></p>
					<?php endif ?>
					<p>This level contains ten plots. Correctly identify eight of them to pass and move on.</p>
				</div>
			<?php endif ?>

			<div class="cert-actions">
				<a class="cert-btn" href="<?= $gradeUrl ?>">Begin grading</a>
				<a class="cert-btn ghost" href="<?= $base ?>">Back to overview</a>
			</div>

		</div>
	</div>
</div>
