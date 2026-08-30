<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

// Server-paged member score report (same paged style as the level plot lists),
// with a reactive name filter (q) that narrows across ALL members, not just the
// current page.
$base    = $this->base . '/progress';
$q       = (string) $this->q;
$dir     = ((string) $this->dir) === 'desc' ? 'desc' : 'asc';
$page    = (int) $this->page;
$pages   = (int) $this->pages;
$total   = (int) $this->total;
$perPage = (int) $this->per_page;
$first   = $total ? (($page - 1) * $perPage + 1) : 0;
$last    = min($page * $perPage, $total);

// Preserve the active filter + sort direction across pager links.
$pageUrl = function ($n) use ($base, $q, $dir) {
	$qs = 'page=' . $n . '&dir=' . $dir . ($q !== '' ? '&q=' . rawurlencode($q) : '');
	return $base . '?' . $qs;
};

// The Name header toggles the sort direction (server-side, since paged).
$sortUrl = $base . '?dir=' . ($dir === 'asc' ? 'desc' : 'asc') . ($q !== '' ? '&q=' . rawurlencode($q) : '');
$arrow   = $dir === 'asc' ? '▲' : '▼';

$toolbar = function () use ($pageUrl, $page, $pages, $total, $first, $last) {
	?>
	<div class="cadmin-toolbar">
		<span class="cadmin-count">Showing <strong><?= $first ?>–<?= $last ?></strong> of <strong><?= $total ?></strong> members</span>
		<?php if ($pages > 1): ?>
			<nav class="cadmin-pager" aria-label="Member pages">
				<?php if ($page > 1): ?><a href="<?= $pageUrl($page - 1) ?>">‹ Prev</a>
				<?php else: ?><span class="page is-disabled">‹ Prev</span><?php endif ?>
				<span class="page">Page <?= $page ?> of <?= $pages ?></span>
				<?php if ($page < $pages): ?><a href="<?= $pageUrl($page + 1) ?>">Next ›</a>
				<?php else: ?><span class="page is-disabled">Next ›</span><?php endif ?>
			</nav>
		<?php endif ?>
	</div>
	<?php
};
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<?php Helpers\Html::cert_admin_header('progress', $this->training, $this->base) ?>

			<div class="cadmin-head">
				<div>
					<h3>Member progress</h3>
					<p class="cadmin-sub">Scores and attempt counts per level. Type a name to filter.</p>
				</div>
				<div class="cadmin-filter">
					<input type="search" id="member-filter" class="cadmin-search" placeholder="Filter by name…"
						value="<?= htmlspecialchars($q) ?>" autocomplete="off" spellcheck="false">
				</div>
			</div>

			<?php $toolbar(); ?>

			<?php if (!$this->summaries): ?>
				<p class="cadmin-sub"><?= $q !== '' ? 'No members match “' . htmlspecialchars($q) . '”.' : 'No members have completed any level yet.' ?></p>
			<?php else: ?>
				<div class="cadmin-tablewrap">
					<table class="cadmin-table cadmin-scores">
						<thead>
							<tr>
								<th class="col-name"><a class="cadmin-sort is-active" href="<?= $sortUrl ?>">Name <span class="cadmin-sortarrow"><?= $arrow ?></span></a></th>
								<th>Level</th>
								<th>L1</th>
								<th>L2</th>
								<th>L3</th>
								<th>L4</th>
								<th>L5</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($this->summaries as $item): ?>
								<?php $cell = function ($s, $c) {
									$s = (int) $s; $c = (int) $c;
									if (!$c) { return '<span class="cadmin-badge noise">—</span>'; }
									$cls = $s >= 80 ? 'pass' : 'fail';
									$attempts = $c > 1 ? ' <span class="cadmin-attempts">×' . $c . '</span>' : '';
									return '<span class="cadmin-score ' . $cls . '">' . $s . '</span>' . $attempts;
								}; ?>
								<tr>
									<td class="col-name"><?= htmlspecialchars(trim($item['firstname'] . ' ' . $item['lastname'])) ?></td>
									<td><span class="cadmin-maxlevel">L<?= (int) $item['max_cert_id'] ?></span></td>
									<td><?= $cell($item['cert1_score'], $item['cert1_count']) ?></td>
									<td><?= $cell($item['cert2_score'], $item['cert2_count']) ?></td>
									<td><?= $cell($item['cert3_score'], $item['cert3_count']) ?></td>
									<td><?= $cell($item['cert4_score'], $item['cert4_count']) ?></td>
									<td><?= $cell($item['cert5_score'], $item['cert5_count']) ?></td>
								</tr>
							<?php endforeach ?>
						</tbody>
					</table>
				</div>
				<?php $toolbar(); ?>
			<?php endif ?>

		</section>
	</div>
</div>

<script>
(function () {
	var inp = document.getElementById('member-filter');
	if (!inp) { return; }

	// Keep the caret at the end after the reload so typing feels continuous.
	if (inp.value) {
		inp.focus();
		var v = inp.value; inp.value = ''; inp.value = v;
	}

	var timer;
	inp.addEventListener('input', function () {
		clearTimeout(timer);
		timer = setTimeout(function () {
			var u = new URL(window.location.href);
			var val = inp.value.trim();
			if (val) { u.searchParams.set('q', val); } else { u.searchParams.delete('q'); }
			u.searchParams.delete('page'); // new filter -> back to page 1
			window.location = u.toString();
		}, 300);
	});
})();
</script>
