<?php
/**
 * Shared top chrome for a certification level page. Included by the per-level
 * layouts (pulsar / knownpulsar / rfi / full / singlepulse). Runs in the view
 * scope, so $this and the $base / $cert locals it sets are visible to the
 * including template and to _finished.php.
 */

use \Components\Psrsearch\Helpers;

$this->css();

$base = $this->base;
$cert = $this->cert;
?>

<?php Helpers\Html::psrsearch_navbar(''); ?>

<style>
.cert-plot { max-width: 100%; height: auto; border: 1px solid #ccd5e8; }
.cert-subplot { max-width: 100%; height: auto; }
.cert-grid { display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-start; }
.cert-desc { margin-bottom: 1rem; }
.cert-feedback.success { color: #1e3a68; }
.cert-feedback.warning { color: #d64a3a; }
.cert-controls { margin-top: 1rem; display: flex; flex-wrap: wrap; gap: .75rem; align-items: center; }
</style>

<div class="contentpane">

	<header id="content-header">
		<div class="column">
			<h2><?= htmlspecialchars($cert['cert_title']) ?></h2>
			<h4>Certification level <?= (int) $this->level + 1 ?> of 5</h4>
		</div>
		<?php if (!$this->finished): ?>
			<div class="column">
				<h4>Completed: <?= (int) $this->completed ?> / 10 &middot; Correct: <?= (int) $this->correct ?></h4>
			</div>
		<?php endif ?>
	</header>

	<div class="contentpaneopen">

		<?php if ($this->getError()): ?>
			<section class="flex light column">
				<div class="flex column"><p class="error"><?php echo $this->getError(); ?></p></div>
			</section>
		<?php endif ?>

		<?php if ($this->feedback): ?>
			<section class="flex light column">
				<div class="flex column">
					<p class="cert-feedback <?= $this->feedback['category'] === 'success' ? 'success' : 'warning' ?>">
						<?= htmlspecialchars($this->feedback['feedback']) ?>
					</p>
				</div>
			</section>
		<?php endif ?>
