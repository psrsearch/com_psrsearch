<?php use \Components\Psrsearch\Helpers; include __DIR__ . '/_header.php'; ?>

<?php if ($this->finished): include __DIR__ . '/_finished.php'; else: ?>

		<section class="flex light column">
			<div class="flex column">
				<?php if ($cert['cert_description']): ?>
					<div class="cert-desc"><?= htmlspecialchars($cert['cert_description']) ?></div>
				<?php endif ?>

				<img class="cert-plot" alt="candidate plot"
					src="/static/<?= htmlspecialchars($this->plot['plot_path']) ?>/<?= htmlspecialchars($this->plot['plot_filename']) ?>">

				<form action="<?= $base ?>/grade" method="post" class="cert-controls">
					<?php echo Helpers\Html::input('token'); ?>
					<label for="jname">Pulsar name (JNAME):</label>
					<input type="text" id="jname" name="jname" placeholder="e.g. J0006+1834">
					<button type="submit" class="button">Submit</button>
				</form>
				<p><small>Look the candidate up in the
					<a href="https://www.atnf.csiro.au/research/pulsar/psrcat/" target="_blank" rel="noopener">ATNF pulsar catalog</a>
					using its position, period and DM.</small></p>
			</div>
		</section>

<?php endif ?>

<?php include __DIR__ . '/_footer.php'; ?>
