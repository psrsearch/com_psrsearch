<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

$cert = $this->cert;
$cid  = (int) $cert['id'];

// Answer badge(s) for a plot's flags.
$badges = function ($p) {
	$out = '';
	if ((int) $p['pulsar']) { $out .= '<span class="cadmin-badge pulsar">pulsar</span> '; }
	if ((int) $p['rfi'])    { $out .= '<span class="cadmin-badge rfi">RFI</span> '; }
	if ((int) $p['noise'])  { $out .= '<span class="cadmin-badge noise">noise</span> '; }
	return $out ?: '<span class="cadmin-badge noise">—</span>';
};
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
				<a href="/psrsearch/admin/certifications">Certification content</a> &rsaquo;
				Level <?= (int) $cert['cert_type'] ?>
			</div>

			<div class="cadmin-head">
				<div>
					<h3><?= htmlspecialchars($cert['cert_title']) ?></h3>
					<p class="cadmin-sub"><?= htmlspecialchars($cert['cert_description']) ?></p>
				</div>
				<a class="cadmin-btn" href="/psrsearch/admin/certifications/plot?cert_id=<?= $cid ?>">+ Add plot</a>
			</div>

			<?php if (!$this->plots): ?>
				<p class="cadmin-sub">No plots are assigned to this level yet.</p>
			<?php else: ?>
				<table class="cadmin-table">
					<thead>
						<tr>
							<th>Plot</th>
							<th>ID</th>
							<th>Answer</th>
							<th>JNAME</th>
							<th>Hint</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($this->plots as $p): ?>
							<tr>
								<td>
									<?php if ($p['plot_filename']): ?>
										<img class="cadmin-thumb" loading="lazy" alt="plot <?= (int) $p['id'] ?>"
											src="/static/<?= htmlspecialchars($p['plot_path']) ?>/<?= htmlspecialchars($p['plot_filename']) ?>">
									<?php else: ?>
										<span class="cadmin-badge noise">no image</span>
									<?php endif ?>
								</td>
								<td><?= (int) $p['id'] ?></td>
								<td><?= $badges($p) ?></td>
								<td><?= htmlspecialchars((string) $p['jname']) ?></td>
								<td><?= htmlspecialchars(mb_strimwidth((string) $p['hint_text'], 0, 60, '…')) ?></td>
								<td>
									<a class="cadmin-btn ghost small" href="/psrsearch/admin/certifications/plot/<?= (int) $p['id'] ?>?cert_id=<?= $cid ?>">Edit</a>
									<form method="post" action="/psrsearch/admin/certifications/assign" style="display:inline">
										<?php echo Html::input('token'); ?>
										<input type="hidden" name="cert_id" value="<?= $cid ?>">
										<input type="hidden" name="plot_id" value="<?= (int) $p['id'] ?>">
										<input type="hidden" name="op" value="unassign">
										<button class="cadmin-btn ghost small" type="submit"
											onclick="return confirm('Remove plot #<?= (int) $p['id'] ?> from this level? (the plot itself is kept)');">Remove</button>
									</form>
								</td>
							</tr>
						<?php endforeach ?>
					</tbody>
				</table>
			<?php endif ?>

		</section>
	</div>
</div>
