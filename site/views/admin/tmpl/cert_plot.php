<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');
$this->js('cert-admin.js');

$plot     = $this->plot;                 // null when creating
$editing  = (bool) $plot;
$cid      = (int) $this->cert_id;        // level we came from (0 if none)
$assigned = $this->assigned;             // cert ids this plot belongs to

$val = function ($key, $default = '') use ($plot) {
	return htmlspecialchars((string) ($plot[$key] ?? $default));
};
$flag = function ($key) use ($plot) { return ($plot && (int) ($plot[$key] ?? 0)) ? ' checked' : ''; };
$has_img = $plot && $plot['plot_filename'];
$thumb   = $has_img ? '/psrsearch/certthumb/' . (int) $plot['id'] : '';
$full    = $has_img ? '/static/' . $plot['plot_path'] . '/' . $plot['plot_filename'] : '';
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="content-header">
		<h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('certifications') ?>
	</div>

	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<?php Helpers\Html::cert_admin_navbar('content') ?>

			<div class="cadmin-crumbs">
				<a href="/psrsearch/admin/certifications">Certification content</a>
				<?php if ($cid): ?>&rsaquo; <a href="/psrsearch/admin/certifications/level/<?= $cid ?>">Level</a><?php endif ?>
				&rsaquo; <?= $editing ? 'Edit plot #' . (int) $plot['id'] : 'New plot' ?>
			</div>

			<div class="cadmin-head">
				<h3><?= $editing ? 'Edit plot #' . (int) $plot['id'] : 'New plot' ?></h3>
			</div>

			<form class="cadmin-form" method="post" action="/psrsearch/admin/certifications/save">
				<?php echo Html::input('token'); ?>
				<input type="hidden" name="id" value="<?= $editing ? (int) $plot['id'] : 0 ?>">
				<input type="hidden" name="cert_id" value="<?= $cid ?>">

				<div class="grid">
					<div class="cadmin-field full">
						<label>Plot image preview</label>
						<div class="cadmin-preview">
							<?php if ($has_img): ?>
								<img src="<?= htmlspecialchars($thumb) ?>" alt="plot preview"
									data-full="<?= htmlspecialchars($full) ?>"
									data-caption="Plot #<?= (int) $plot['id'] ?>" style="max-width:320px">
							<?php else: ?>
								<div class="missing">No image — set the path and filename below. (Image upload is a later step.)</div>
							<?php endif ?>
						</div>
					</div>

					<div class="cadmin-field full">
						<label>Correct answer</label>
						<div class="cadmin-choices">
							<label><input type="checkbox" name="pulsar" value="1"<?= $flag('pulsar') ?>> Pulsar</label>
							<label><input type="checkbox" name="rfi" value="1"<?= $flag('rfi') ?>> RFI</label>
							<label><input type="checkbox" name="noise" value="1"<?= $flag('noise') ?>> Noise</label>
							<label><input type="checkbox" name="new" value="1"<?= $flag('new') ?>> New pulsar</label>
						</div>
						<span class="hint">The grader is scored against these flags (and the JNAME for known-pulsar levels).</span>
					</div>

					<div class="cadmin-field">
						<label for="jname">Pulsar name (JNAME)</label>
						<input type="text" id="jname" name="jname" value="<?= $val('jname') ?>" placeholder="e.g. J0006+1834">
					</div>

					<div class="cadmin-field">
						<label for="plot_type">Plot type</label>
						<select id="plot_type" name="plot_type">
							<?php foreach (array('prepfold', 'singlepulse') as $pt): ?>
								<option value="<?= $pt ?>"<?= ($plot && $plot['plot_type'] === $pt) ? ' selected' : '' ?>><?= $pt ?></option>
							<?php endforeach ?>
						</select>
					</div>

					<div class="cadmin-field full">
						<label for="hint_text">Hint / feedback text</label>
						<textarea id="hint_text" name="hint_text" placeholder="Shown when the grader answers incorrectly."><?= $val('hint_text') ?></textarea>
					</div>

					<div class="cadmin-field">
						<label for="plot_path">Image path</label>
						<input type="text" id="plot_path" name="plot_path" value="<?= $val('plot_path', 'certifications/plots') ?>">
						<span class="hint">Relative to the /static store.</span>
					</div>

					<div class="cadmin-field">
						<label for="plot_filename">Image filename</label>
						<input type="text" id="plot_filename" name="plot_filename" value="<?= $val('plot_filename') ?>" placeholder="e.g. abc123.png">
					</div>

					<div class="cadmin-field full">
						<label>Assigned to levels</label>
						<div class="cadmin-choices">
							<?php foreach ($this->certifications as $c): ?>
								<label>
									<input type="checkbox" name="levels[]" value="<?= (int) $c['id'] ?>"
										<?= in_array((int) $c['id'], $assigned) ? ' checked' : '' ?>>
									L<?= (int) $c['cert_type'] ?> · <?= htmlspecialchars($c['cert_name']) ?>
								</label>
							<?php endforeach ?>
						</div>
					</div>
				</div>

				<div class="actions">
					<button type="submit" class="cadmin-btn">Save plot</button>
					<a class="cadmin-btn ghost" href="<?= $cid ? "/psrsearch/admin/certifications/level/$cid" : '/psrsearch/admin/certifications' ?>">Cancel</a>

					<?php if ($editing): ?>
						<span style="flex:1"></span>
					<?php endif ?>
				</div>
			</form>

			<?php if ($editing): ?>
				<form class="cadmin-form" method="post" action="/psrsearch/admin/certifications/delete"
					style="margin-top:1rem; max-width:820px; padding:1rem 1.5rem;"
					onsubmit="return confirm('Permanently delete plot #<?= (int) $plot['id'] ?> and remove it from every level?');">
					<?php echo Html::input('token'); ?>
					<input type="hidden" name="plot_id" value="<?= (int) $plot['id'] ?>">
					<input type="hidden" name="cert_id" value="<?= $cid ?>">
					<button type="submit" class="cadmin-btn danger">Delete this plot</button>
				</form>
			<?php endif ?>

		</section>
	</div>
</div>
