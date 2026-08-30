<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

$base    = '/psrsearch/admin/teams';
$q       = (string) $this->q;
$sort    = (string) $this->sort;
$dir     = ((string) $this->dir) === 'desc' ? 'desc' : 'asc';
$page    = (int) $this->page;
$pages   = (int) $this->pages;
$total   = (int) $this->total;
$perPage = (int) $this->per_page;
$first   = $total ? (($page - 1) * $perPage + 1) : 0;
$last    = min($page * $perPage, $total);

$pageUrl = function ($n) use ($base, $q, $sort, $dir) {
	return $base . '?page=' . $n . '&sort=' . $sort . '&dir=' . $dir . ($q !== '' ? '&q=' . rawurlencode($q) : '');
};

$sortHeader = function ($col, $label, $defaultDir = 'asc') use ($base, $q, $sort, $dir) {
	$active  = ($sort === $col);
	$nextDir = $active ? ($dir === 'asc' ? 'desc' : 'asc') : $defaultDir;
	$arrow   = $active ? ($dir === 'asc' ? ' <span class="cadmin-sortarrow">▲</span>' : ' <span class="cadmin-sortarrow">▼</span>') : '';
	$href    = $base . '?sort=' . $col . '&dir=' . $nextDir . ($q !== '' ? '&q=' . rawurlencode($q) : '');
	return '<a class="cadmin-sort' . ($active ? ' is-active' : '') . '" href="' . $href . '">' . htmlspecialchars($label) . $arrow . '</a>';
};

$toolbar = function () use ($pageUrl, $page, $pages, $total, $first, $last) {
	?>
	<div class="cadmin-toolbar">
		<span class="cadmin-count">Showing <strong><?= $first ?>–<?= $last ?></strong> of <strong><?= $total ?></strong> teams</span>
		<?php if ($pages > 1): ?>
			<nav class="cadmin-pager" aria-label="Team pages">
				<?php if ($page > 1): ?><a href="<?= $pageUrl($page - 1) ?>">‹ Prev</a><?php else: ?><span class="page is-disabled">‹ Prev</span><?php endif ?>
				<span class="page">Page <?= $page ?> of <?= $pages ?></span>
				<?php if ($page < $pages): ?><a href="<?= $pageUrl($page + 1) ?>">Next ›</a><?php else: ?><span class="page is-disabled">Next ›</span><?php endif ?>
			</nav>
		<?php endif ?>
	</div>
	<?php
};

$owner = function ($t) {
	$name = trim((string) ($t['owner_name'] ?? ''));
	if ($name === '') { $name = (string) ($t['owner_user'] ?? ''); }
	return $name;
};
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<div class="cadmin-sectionbar">
				<a class="cadmin-back" href="/psrsearch/admin">&larr; Admin</a>
				<span class="cadmin-section-title">Teams</span>
			</div>

			<div class="cadmin-head">
				<div>
					<h3>Teams</h3>
					<p class="cadmin-sub">Manage teams, their members and school. Type to filter by team name or alias.</p>
				</div>
				<div class="cadmin-filter cadmin-filter-clearable">
					<input type="search" id="team-filter" class="cadmin-search" placeholder="Filter teams…"
						value="<?= htmlspecialchars($q) ?>" autocomplete="off" spellcheck="false">
					<?php if ($q !== ''): ?><a class="cadmin-clear" href="<?= $base ?>?sort=<?= $sort ?>&dir=<?= $dir ?>" title="Clear filter" aria-label="Clear filter">&times;</a><?php endif ?>
				</div>
			</div>

			<?php $toolbar(); ?>

			<?php if (!$this->teams): ?>
				<p class="cadmin-sub"><?= $q !== '' ? 'No teams match “' . htmlspecialchars($q) . '”.' : 'No teams yet.' ?></p>
			<?php else: ?>
				<div class="cadmin-tablewrap">
					<table class="cadmin-table cadmin-schools">
						<thead>
							<tr>
								<th class="col-id"><?= $sortHeader('id', 'ID', 'asc') ?></th>
								<th class="col-name"><?= $sortHeader('name', 'Team', 'asc') ?></th>
								<th><?= $sortHeader('school', 'School', 'asc') ?></th>
								<th class="col-num"><?= $sortHeader('members', 'Members', 'desc') ?></th>
								<th>Owner</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($this->teams as $t): $tid = (int) $t['team_id']; $sid = (int) $t['school_id']; ?>
								<tr>
									<td class="col-id"><?= $tid ?></td>
									<td class="col-name"><a href="<?= $base ?>/<?= $tid ?>"><?= htmlspecialchars($t['team_name']) ?></a></td>
									<td><?php if ($sid): ?><a href="/psrsearch/admin/schools/<?= $sid ?>"><?= htmlspecialchars((string) ($t['school_name'] ?? ('#' . $sid))) ?></a><?php else: ?><span class="cadmin-muted">—</span><?php endif ?></td>
									<td class="col-num"><?= (int) $t['member_count'] ?></td>
									<td><?php if ((int) $t['owner'] && $owner($t) !== ''): ?><a href="/psrsearch/admin/members/<?= (int) $t['owner'] ?>"><?= htmlspecialchars($owner($t)) ?></a><?php else: ?><span class="cadmin-muted">—</span><?php endif ?></td>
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
	var inp = document.getElementById('team-filter');
	if (!inp) { return; }
	if (inp.value) { inp.focus(); var v = inp.value; inp.value = ''; inp.value = v; }
	var timer;
	inp.addEventListener('input', function () {
		clearTimeout(timer);
		timer = setTimeout(function () {
			var u = new URL(window.location.href);
			var val = inp.value.trim();
			if (val) { u.searchParams.set('q', val); } else { u.searchParams.delete('q'); }
			u.searchParams.delete('page');
			window.location = u.toString();
		}, 300);
	});
})();
</script>
