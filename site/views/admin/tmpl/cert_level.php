<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');
$this->js('cert-admin.js');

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

// The description is authored in markdown (for the grading UI); show a clean
// plain-text version as the admin subtitle.
$plainDesc = (string) $cert['cert_description'];
$plainDesc = preg_replace('/^\s{0,3}#{1,6}\s*/m', '', $plainDesc);  // strip ATX headings
$plainDesc = preg_replace('/(\*\*|__|\*|_|`)/', '', $plainDesc);     // strip emphasis / code marks
$plainDesc = trim($plainDesc);

// Pagination summary + controls, rendered above and below the table (best
// practice for a tall paginated table: don't make the user scroll to page).
$base    = "/psrsearch/admin/certifications/level/$cid";
$page    = (int) $this->page;
$pages   = (int) $this->pages;
$total   = (int) $this->total;
$perPage = (int) $this->per_page;
$first   = $total ? (($page - 1) * $perPage + 1) : 0;
$last    = min($page * $perPage, $total);

$toolbar = function () use ($base, $page, $pages, $total, $first, $last) {
	?>
	<div class="cadmin-toolbar">
		<span class="cadmin-count">Showing <strong><?= $first ?>–<?= $last ?></strong> of <strong><?= $total ?></strong> plots</span>
		<?php if ($pages > 1): ?>
			<nav class="cadmin-pager" aria-label="Plot pages">
				<?php if ($page > 1): ?><a href="<?= $base ?>?page=<?= $page - 1 ?>">‹ Prev</a>
				<?php else: ?><span class="page is-disabled">‹ Prev</span><?php endif ?>
				<span class="page">Page <?= $page ?> of <?= $pages ?></span>
				<?php if ($page < $pages): ?><a href="<?= $base ?>?page=<?= $page + 1 ?>">Next ›</a>
				<?php else: ?><span class="page is-disabled">Next ›</span><?php endif ?>
			</nav>
		<?php endif ?>
	</div>
	<?php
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
					<?php if ($plainDesc && strcasecmp($plainDesc, $cert['cert_title']) !== 0): ?>
						<p class="cadmin-sub"><?= htmlspecialchars($plainDesc) ?></p>
					<?php endif ?>
				</div>
				<a class="cadmin-btn" href="/psrsearch/admin/certifications/plot?cert_id=<?= $cid ?>">+ Add plot</a>
			</div>

			<?php if (!$this->plots): ?>
				<p class="cadmin-sub">No plots are assigned to this level yet.</p>
			<?php else: ?>
				<?php $toolbar(); ?>
					<table class="cadmin-table">
					<thead>
						<tr>
														<th class="col-thumb">Plot</th>
							<th class="col-answer">Answer</th>
							<th class="col-hint">Hint</th>
							<th class="col-actions">Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($this->plots as $p): $pid = (int) $p['id']; ?>
							<tr>
																<td class="col-thumb">
									<?php if ($p['plot_filename']): ?>
										<img class="cadmin-thumb" alt="plot <?= $pid ?>"
											src="/psrsearch/certthumb/<?= $pid ?>"
											data-full="/static/<?= htmlspecialchars($p['plot_path']) ?>/<?= htmlspecialchars($p['plot_filename']) ?>"
											data-caption="Plot #<?= $pid ?><?= $p['jname'] ? ' · ' . htmlspecialchars($p['jname']) : '' ?>">
									<?php else: ?>
										<span class="cadmin-badge noise">no image</span>
									<?php endif ?>
									<div class="cadmin-plotid">#<?= $pid ?></div>
								</td>
								<td class="col-answer">
									<?php if ((string) $p['jname'] !== ''): ?>
										<div class="cadmin-jname"><?= htmlspecialchars($p['jname']) ?></div>
									<?php endif ?>
									<div class="cadmin-answer"><?= $badges($p) ?></div>
								</td>
								<td class="col-hint">
									<?php $hint = (string) $p['hint_text']; ?>
									<div class="cadmin-hint<?= $hint === '' ? ' is-empty' : '' ?>" title="<?= htmlspecialchars($hint) ?>"><?= $hint === '' ? 'no hint' : htmlspecialchars($hint) ?></div>
								</td>
								<td class="col-actions">
									<div class="cadmin-rowactions">
										<a class="cadmin-btn ghost small" href="/psrsearch/admin/certifications/plot/<?= $pid ?>?cert_id=<?= $cid ?>">Edit</a>
										<form method="post" action="/psrsearch/admin/certifications/assign">
											<?php echo Html::input('token'); ?>
											<input type="hidden" name="cert_id" value="<?= $cid ?>">
											<input type="hidden" name="plot_id" value="<?= $pid ?>">
											<input type="hidden" name="op" value="unassign">
											<button class="cadmin-btn ghost small danger" type="submit"
												onclick="return confirm('Remove plot #<?= $pid ?> from this level? (the plot itself is kept)');">Remove</button>
										</form>
									</div>
								</td>
							</tr>
						<?php endforeach ?>
					</tbody>
				</table>
					<?php $toolbar(); ?>
			<?php endif ?>

		</section>
	</div>
</div>
