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
					<button type="submit" class="button" name="type" value="pulsar">This is a pulsar</button>
					<button type="submit" class="button secondary" name="type" value="noise">This is not a pulsar</button>
				</form>
			</div>
		</section>

<?php endif ?>

<?php include __DIR__ . '/_footer.php'; ?>
