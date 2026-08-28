<?php use \Components\Psrsearch\Helpers; $this->js('training.js'); include __DIR__ . '/_header.php'; ?>

<?php if ($this->finished): include __DIR__ . '/_finished.php'; else:
	$dir = '/static/' . $this->plot['plot_path'];
	$file = $this->plot['plot_filename'];
	$sub = function ($name) use ($dir, $file) {
		return htmlspecialchars($dir . '/' . $name . '/' . $name . '-' . $file);
	};
	$grade_select = function ($name) {
		echo '<select name="' . $name . '" class="cert-grade" required>'
			. '<option value="">— grade —</option>'
			. '<option value="1">Not a pulsar</option>'
			. '<option value="2">Maybe a pulsar</option>'
			. '<option value="3">Pulsar</option>'
			. '</select>';
	};
?>

		<section class="flex light column">
			<div class="flex column">
				<?php if ($cert['cert_description']): ?>
					<div class="cert-desc"><?= htmlspecialchars($cert['cert_description']) ?></div>
				<?php endif ?>

				<form action="<?= $base ?>/grade" method="post">
					<?php echo Helpers\Html::input('token'); ?>

					<div class="cert-grid">
						<div>
							<p><strong>Best profile</strong></p>
							<img class="cert-subplot" src="<?= $sub('bestprofile') ?>" alt="best profile"><br>
							<?php $grade_select('bestprofile'); ?>
						</div>
						<div>
							<p><strong>Phase vs time</strong></p>
							<img class="cert-subplot" src="<?= $sub('phasetime') ?>" alt="phase vs time"><br>
							<?php $grade_select('phasetime'); ?>
						</div>
						<div>
							<p><strong>Phase vs frequency</strong></p>
							<img class="cert-subplot" src="<?= $sub('phasefreq') ?>" alt="phase vs frequency"><br>
							<?php $grade_select('phasefreq'); ?>
						</div>
						<div>
							<p><strong>DM curve</strong></p>
							<img class="cert-subplot" src="<?= $sub('dm') ?>" alt="DM curve"><br>
							<?php $grade_select('dm'); ?>
						</div>
						<div>
							<p><strong>Summary</strong></p>
							<img class="cert-subplot" src="<?= $sub('summary') ?>" alt="summary">
						</div>
						<div>
							<p><strong>Reduced &chi;&sup2;</strong></p>
							<img class="cert-subplot" src="<?= $sub('rchi2') ?>" alt="reduced chi-squared">
						</div>
					</div>

					<div class="cert-controls">
						<span>Overall, this is:</span>
						<label><input type="radio" name="type" value="noise" required> Noise</label>
						<label><input type="radio" name="type" value="RFI"> RFI</label>
						<label><input type="radio" name="type" value="pulsar"> Pulsar</label>
						<span class="cert-jname" style="display:none">
							<label for="jname">JNAME:</label>
							<input type="text" id="jname" name="jname" placeholder="e.g. J0006+1834">
						</span>
						<button type="submit" class="button">Submit</button>
					</div>
				</form>
			</div>
		</section>

<?php endif ?>

<?php include __DIR__ . '/_footer.php'; ?>
