<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

$token   = Session::getFormToken();
$base    = '/psrsearch/admin/schools';
$q       = (string) $this->q;
$sort    = (string) $this->sort;
$dir     = ((string) $this->dir) === 'desc' ? 'desc' : 'asc';
$page    = (int) $this->page;
$pages   = (int) $this->pages;
$total   = (int) $this->total;
$perPage = (int) $this->per_page;
$first   = $total ? (($page - 1) * $perPage + 1) : 0;
$last    = min($page * $perPage, $total);

// Pager links preserve the active sort + filter.
$pageUrl = function ($n) use ($base, $q, $sort, $dir) {
	return $base . '?page=' . $n . '&sort=' . $sort . '&dir=' . $dir . ($q !== '' ? '&q=' . rawurlencode($q) : '');
};

// A sortable column header: toggles direction when it's the active column,
// otherwise applies the column's natural default direction.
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
		<span class="cadmin-count">Showing <strong><?= $first ?>–<?= $last ?></strong> of <strong><?= $total ?></strong> schools</span>
		<?php if ($pages > 1): ?>
			<nav class="cadmin-pager" aria-label="School pages">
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

			<div class="cadmin-sectionbar">
				<a class="cadmin-back" href="/psrsearch/admin">&larr; Admin</a>
				<span class="cadmin-section-title">Schools</span>
			</div>

			<div class="cadmin-head">
				<div>
					<h3>Schools</h3>
					<p class="cadmin-sub">Manage schools, their members and teams. Type to filter by name or address.</p>
				</div>
				<div style="display:flex; gap:.6rem; align-items:center; flex-wrap:wrap">
					<div class="cadmin-filter cadmin-filter-clearable">
						<input type="search" id="school-filter" class="cadmin-search" placeholder="Filter schools…"
							value="<?= htmlspecialchars($q) ?>" autocomplete="off" spellcheck="false">
						<?php if ($q !== ''): ?><a class="cadmin-clear" href="<?= $base ?>?sort=<?= $sort ?>&dir=<?= $dir ?>" title="Clear filter" aria-label="Clear filter">&times;</a><?php endif ?>
					</div>
					<button type="button" id="school-add-btn" class="cadmin-btn">+ Add school</button>
				</div>
			</div>

			<form id="school-add" class="cadmin-inlineform" method="post" action="<?= $base ?>/create">
				<input type="hidden" name="<?= $token ?>" value="1">
				<input type="text" name="schoolname" placeholder="School name" required>
				<input type="text" name="address" placeholder="Address (optional)">
				<button type="submit" class="cadmin-btn">Create school</button>
			</form>

			<?php $toolbar(); ?>

			<?php if (!$this->schools): ?>
				<p class="cadmin-sub"><?= $q !== '' ? 'No schools match “' . htmlspecialchars($q) . '”.' : 'No schools yet.' ?></p>
			<?php else: ?>
				<div class="cadmin-tablewrap">
					<table class="cadmin-table cadmin-schools">
						<thead>
							<tr>
								<th class="col-id"><?= $sortHeader('id', 'ID', 'asc') ?></th>
								<th class="col-name"><?= $sortHeader('name', 'School', 'asc') ?></th>
								<th class="col-num"><?= $sortHeader('members', 'Members', 'desc') ?></th>
								<th class="col-teams"><?= $sortHeader('teams', 'Teams', 'desc') ?></th>
								<th class="col-addr">Address</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$PREVIEW = 3; // team pills to show inline before "+N more"
							foreach ($this->schools as $s):
								$sid  = (int) $s['school_id'];
								$mc   = (int) $s['member_count'];
								$tc   = (int) $s['team_count'];
								// parse "id\tname" lines (most-recent first) into [id, name]
								$teams = array();
								foreach (array_filter(explode("\n", (string) $s['team_names']), 'strlen') as $line) {
									$parts = explode("\t", $line, 2);
									if (count($parts) === 2) { $teams[] = array((int) $parts[0], $parts[1]); }
								}
								$allNames = array_map(function ($t) { return $t[1]; }, $teams);
							?>
								<tr>
									<td class="col-id"><?= $sid ?></td>
									<td class="col-name"><a href="<?= $base ?>/<?= $sid ?>"><?= htmlspecialchars($s['schoolname']) ?></a></td>
									<td class="col-num">
										<?php if ($mc): ?><a href="<?= $base ?>/<?= $sid ?>#members"><?= $mc ?></a><?php else: ?><span class="cadmin-muted">0</span><?php endif ?>
									</td>
									<td class="col-teams">
										<?php if (!$tc): ?>
											<span class="cadmin-muted">0</span>
										<?php else: ?>
											<div class="cadmin-teams-cell">
												<a class="cadmin-teamcount" href="<?= $base ?>/<?= $sid ?>#teams" title="Manage all <?= $tc ?> team<?= $tc === 1 ? '' : 's' ?>"><?= $tc ?></a>
												<span class="cadmin-teamlist" title="<?= htmlspecialchars(implode(', ', $allNames)) ?>">
													<?php foreach (array_slice($teams, 0, $PREVIEW) as $t): ?>
														<a class="cadmin-pill" href="/psrsearch/teams/<?= (int) $t[0] ?>"><?= htmlspecialchars($t[1]) ?></a>
													<?php endforeach ?>
													<?php if ($tc > $PREVIEW): ?><a class="cadmin-pill more" href="<?= $base ?>/<?= $sid ?>#teams">+<?= $tc - $PREVIEW ?> more</a><?php endif ?>
												</span>
											</div>
										<?php endif ?>
									</td>
									<td class="col-addr"><?= htmlspecialchars((string) $s['address']) ?></td>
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
	var inp  = document.getElementById('school-filter');
	var addForm = document.getElementById('school-add');
	var addBtn  = document.getElementById('school-add-btn');
	var base = <?= json_encode($base) ?>;

	if (inp) {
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
	}

	function openAddForm() {
		if (addForm) { addForm.classList.add('open'); var n = addForm.querySelector('input[name=schoolname]'); if (n) { n.focus(); } }
	}

	// "Add school": clear any active filter first (so the new school lands in the
	// unfiltered list), reopening the form after the reload; otherwise just toggle.
	if (addBtn) {
		addBtn.addEventListener('click', function () {
			var filtered = new URL(window.location.href).searchParams.get('q') || (inp && inp.value.trim());
			if (filtered) {
				var u = new URL(base, window.location.origin);
				u.searchParams.set('add', '1');
				window.location = u.toString();
			} else {
				addForm.classList.toggle('open');
				if (addForm.classList.contains('open')) { openAddForm(); }
			}
		});
	}

	// Reopen the add form after an "Add school"-triggered filter clear.
	if (new URL(window.location.href).searchParams.get('add') === '1') { openAddForm(); }
})();
</script>
