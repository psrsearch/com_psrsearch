<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

$token   = Session::getFormToken();
$base    = '/psrsearch/admin/members';
$q       = (string) $this->q;
$sort    = (string) $this->sort;
$dir     = ((string) $this->dir) === 'desc' ? 'desc' : 'asc';
$page    = (int) $this->page;
$pages   = (int) $this->pages;
$total   = (int) $this->total;
$perPage = (int) $this->per_page;
$first   = $total ? (($page - 1) * $perPage + 1) : 0;
$last    = min($page * $perPage, $total);
$impersonating = (int) $this->impersonating;

$typeLabel = function ($t) {
	switch ((int) $t) { case 1: return 'Admin'; case 2: return 'Astronomer'; case 3: return 'Student'; case 4: return 'Teacher'; case 5: return 'Mentor'; default: return 'Guest'; }
};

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
		<span class="cadmin-count">Showing <strong><?= $first ?>–<?= $last ?></strong> of <strong><?= $total ?></strong> members</span>
		<?php if ($pages > 1): ?>
			<nav class="cadmin-pager" aria-label="Member pages">
				<?php if ($page > 1): ?><a href="<?= $pageUrl($page - 1) ?>">‹ Prev</a><?php else: ?><span class="page is-disabled">‹ Prev</span><?php endif ?>
				<span class="page">Page <?= $page ?> of <?= $pages ?></span>
				<?php if ($page < $pages): ?><a href="<?= $pageUrl($page + 1) ?>">Next ›</a><?php else: ?><span class="page is-disabled">Next ›</span><?php endif ?>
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
				<span class="cadmin-section-title">Members</span>
				<?php if ($impersonating): ?>
					<form class="cadmin-impersonating" method="post" action="/psrsearch/admin/members/unimpersonate">
						<input type="hidden" name="<?= $token ?>" value="1">
						<span>Impersonating #<?= $impersonating ?></span>
						<button type="submit" class="cadmin-btn ghost small">Stop</button>
					</form>
				<?php endif ?>
			</div>

			<div class="cadmin-head">
				<div>
					<h3>Members</h3>
					<p class="cadmin-sub">Filter by name, username or email. Open a member to edit their details and roles.</p>
				</div>
				<div class="cadmin-filter cadmin-filter-clearable">
					<input type="search" id="member-filter" class="cadmin-search" placeholder="Filter members…"
						value="<?= htmlspecialchars($q) ?>" autocomplete="off" spellcheck="false">
					<?php if ($q !== ''): ?><a class="cadmin-clear" href="<?= $base ?>?sort=<?= $sort ?>&dir=<?= $dir ?>" title="Clear filter" aria-label="Clear filter">&times;</a><?php endif ?>
				</div>
			</div>

			<?php $toolbar(); ?>

			<?php if (!$this->members): ?>
				<p class="cadmin-sub"><?= $q !== '' ? 'No members match “' . htmlspecialchars($q) . '”.' : 'No members.' ?></p>
			<?php else: ?>
				<div class="cadmin-tablewrap">
					<table class="cadmin-table cadmin-schools">
						<thead>
							<tr>
								<th class="col-id"><?= $sortHeader('id', 'ID', 'asc') ?></th>
								<th class="col-name"><?= $sortHeader('name', 'Name', 'asc') ?></th>
								<th><?= $sortHeader('type', 'Type', 'asc') ?></th>
								<th><?= $sortHeader('username', 'Username', 'asc') ?></th>
								<th><?= $sortHeader('email', 'Email', 'asc') ?></th>
								<th>School</th>
								<th>Roles</th>
								<th class="col-actions">Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($this->members as $m): $mid = (int) $m['member_id']; $sid = (int) $m['school_id']; ?>
								<tr<?= $impersonating === $mid ? ' class="is-impersonated"' : '' ?>>
									<td class="col-id"><?= $mid ?></td>
									<td class="col-name"><a href="<?= $base ?>/<?= $mid ?>"><?= htmlspecialchars(trim($m['firstname'] . ' ' . $m['lastname'])) ?: '<span class="cadmin-muted">(no name)</span>' ?></a></td>
									<td><span class="cadmin-badge noise"><?= $typeLabel($m['member_type']) ?></span></td>
									<td><?= htmlspecialchars((string) $m['user_name']) ?></td>
									<td><?= htmlspecialchars((string) $m['email']) ?></td>
									<td><?php if ($sid): ?><a href="/psrsearch/admin/schools/<?= $sid ?>"><?= htmlspecialchars((string) ($m['school_name'] ?? ('#' . $sid))) ?></a><?php else: ?><span class="cadmin-muted">—</span><?php endif ?></td>
									<td>
										<?php $roles = array_filter(explode(',', (string) $m['roles'])); if ($roles): ?>
											<?php foreach ($roles as $r): ?><span class="cadmin-pill"><?= htmlspecialchars($r) ?></span> <?php endforeach ?>
										<?php else: ?><span class="cadmin-muted">—</span><?php endif ?>
									</td>
									<td class="col-actions">
										<a class="cadmin-btn ghost small" href="<?= $base ?>/<?= $mid ?>">Edit</a>
										<form method="post" action="<?= $base ?>/impersonate/<?= $mid ?>" style="display:inline">
											<input type="hidden" name="<?= $token ?>" value="1">
											<input type="hidden" name="member_id" value="<?= $mid ?>">
											<button type="submit" class="cadmin-btn ghost small">Impersonate</button>
										</form>
									</td>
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
