<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

$token   = Session::getFormToken();
$team    = $this->team;
$tid     = (int) $team['team_id'];
$sid     = (int) $team['school_id'];
$base    = $this->base;                 // /psrsearch/admin/teams/<tid>
$q       = (string) $this->q;
$page    = (int) $this->page;
$pages   = (int) $this->pages;
$total   = (int) $this->total;
$perPage = (int) $this->per_page;
$first   = $total ? (($page - 1) * $perPage + 1) : 0;
$last    = min($page * $perPage, $total);

$ownerName = trim((string) ($team['owner_name'] ?? '')) ?: (string) ($team['owner_user'] ?? '');

$typeLabel = function ($t) {
	switch ((int) $t) { case 3: return 'Student'; case 4: return 'Teacher'; case 5: return 'Mentor'; default: return 'Member'; }
};
$pageUrl = function ($n) use ($base, $q) {
	return $base . '?page=' . $n . ($q !== '' ? '&q=' . rawurlencode($q) : '');
};
$when = function ($dt) {
	$dt = (string) $dt;
	if ($dt === '' || strpos($dt, '0000-00-00') === 0) { return ''; }
	$ts = strtotime($dt);
	return $ts ? date('M j, Y \a\t g:ia', $ts) : '';
};
$who = function ($name, $user) { $name = trim((string) $name); return $name !== '' ? $name : (string) $user; };
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<div class="cadmin-sectionbar">
				<a class="cadmin-back" href="/psrsearch/admin/teams">&larr; Teams</a>
				<span class="cadmin-section-title"><?= htmlspecialchars($team['team_name']) ?></span>
			</div>

			<!-- Team details -->
			<div class="cadmin-panel">
				<div class="cadmin-panel-head">
					<h3>Team details</h3>
					<button type="button" class="cadmin-btn ghost small" id="team-edit-toggle"
						onclick="var e=document.getElementById('team-editview'),s=document.getElementById('team-summary');var on=e.classList.toggle('open');s.classList.toggle('hidden',on);this.textContent=on?'Cancel':'Edit';if(on){document.getElementById('f-teamname').focus();}">Edit</button>
				</div>

				<!-- read-only summary -->
				<div id="team-summary">
					<div class="cadmin-stats">
						<a class="cadmin-stat" href="#members"><span class="n"><?= (int) $team['member_count'] ?></span><span class="l">Members</span></a>
						<div class="cadmin-stat"><span class="n cadmin-mono">#<?= $tid ?></span><span class="l">Team ID</span></div>
					</div>
					<div class="cadmin-detail-line">
						<span class="cadmin-detail-label">School</span>
						<?php if ($sid): ?><span class="cadmin-detail-value"><a href="/psrsearch/admin/schools/<?= $sid ?>"><?= htmlspecialchars((string) ($team['school_name'] ?? ('#' . $sid))) ?></a></span><?php else: ?><span class="cadmin-muted">None</span><?php endif ?>
					</div>
					<div class="cadmin-detail-line">
						<span class="cadmin-detail-label">Owner</span>
						<?php if ((int) $team['owner'] && $ownerName !== ''): ?><span class="cadmin-detail-value"><a href="/psrsearch/admin/members/<?= (int) $team['owner'] ?>"><?= htmlspecialchars($ownerName) ?></a></span><?php else: ?><span class="cadmin-muted">None</span><?php endif ?>
					</div>
					<div class="cadmin-detail-line">
						<span class="cadmin-detail-label">Alias</span>
						<?php if (trim((string) $team['alias']) !== ''): ?><span class="cadmin-detail-value cadmin-mono"><?= htmlspecialchars($team['alias']) ?></span><?php else: ?><span class="cadmin-muted">None</span><?php endif ?>
					</div>
					<?php if (trim((string) $team['description']) !== ''): ?>
						<div class="cadmin-detail-line"><span class="cadmin-detail-label">Description</span><span class="cadmin-detail-value"><?= htmlspecialchars($team['description']) ?></span></div>
					<?php endif ?>
					<?php if ($when($team['created'] ?? '') !== ''): $by = $who($team['created_by_name'] ?? '', $team['created_by_user'] ?? ''); ?>
						<div class="cadmin-detail-line"><span class="cadmin-detail-label">Created</span><span class="cadmin-detail-value cadmin-audit"><?= htmlspecialchars($when($team['created'])) ?><?php if ($by !== ''): ?> by <?= htmlspecialchars($by) ?><?php endif ?></span></div>
					<?php endif ?>
					<?php if ($when($team['modified'] ?? '') !== ''): $by = $who($team['modified_by_name'] ?? '', $team['modified_by_user'] ?? ''); ?>
						<div class="cadmin-detail-line"><span class="cadmin-detail-label">Last modified</span><span class="cadmin-detail-value cadmin-audit"><?= htmlspecialchars($when($team['modified'])) ?><?php if ($by !== ''): ?> by <?= htmlspecialchars($by) ?><?php endif ?></span></div>
					<?php endif ?>
				</div>

				<!-- edit form -->
				<form id="team-editview" class="cadmin-editview" method="post" action="<?= $base ?>/edit">
					<input type="hidden" name="<?= $token ?>" value="1">
					<label class="cadmin-field">
						<span class="cadmin-detail-label">Name</span>
						<input id="f-teamname" class="cadmin-input" type="text" name="team_name" value="<?= htmlspecialchars($team['team_name']) ?>" required>
					</label>
					<label class="cadmin-field">
						<span class="cadmin-detail-label">Alias</span>
						<input class="cadmin-input" type="text" name="alias" value="<?= htmlspecialchars((string) $team['alias']) ?>" required>
					</label>
					<label class="cadmin-field">
						<span class="cadmin-detail-label">Description</span>
						<input class="cadmin-input" type="text" name="description" value="<?= htmlspecialchars((string) $team['description']) ?>" placeholder="Optional">
					</label>
					<label class="cadmin-field">
						<span class="cadmin-detail-label">School</span>
						<select class="cadmin-input" name="school_id">
							<option value="0"<?= $sid ? '' : ' selected' ?>>— none —</option>
							<?php foreach ($this->schools as $s): ?>
								<option value="<?= (int) $s['school_id'] ?>"<?= $sid === (int) $s['school_id'] ? ' selected' : '' ?>><?= htmlspecialchars($s['schoolname']) ?></option>
							<?php endforeach ?>
						</select>
					</label>
					<div><button type="submit" class="cadmin-btn">Save changes</button></div>
				</form>

				<div class="cadmin-panel-foot">
					<span class="cadmin-sub">A team can be deleted once it has no members and no plot activity.</span>
					<form method="post" action="<?= $base ?>/delete"
						onsubmit="return confirm('Delete this team? This cannot be undone.');">
						<input type="hidden" name="<?= $token ?>" value="1">
						<button type="submit" class="cadmin-btn ghost danger">Delete team</button>
					</form>
				</div>
			</div>

			<!-- Members -->
			<div class="cadmin-panel" id="members">
				<div class="cadmin-head">
					<div><h3>Members <span class="cadmin-countbadge"><?= (int) $team['member_count'] ?></span></h3></div>
					<div style="display:flex; gap:.6rem; align-items:center; flex-wrap:wrap">
						<?php if ((int) $team['member_count'] > 0 || $q !== ''): ?>
							<div class="cadmin-filter cadmin-filter-clearable">
								<input type="search" id="member-filter" class="cadmin-search" placeholder="Filter members…"
									value="<?= htmlspecialchars($q) ?>" autocomplete="off" spellcheck="false">
								<?php if ($q !== ''): ?><a class="cadmin-clear" href="<?= $base ?>#members" title="Clear filter" aria-label="Clear filter">&times;</a><?php endif ?>
							</div>
						<?php endif ?>
						<button type="button" id="member-add-btn" class="cadmin-btn" data-picker="member-add" data-input="member-q" data-label="+ Add member">+ Add member</button>
					</div>
				</div>

				<div id="member-add" class="cadmin-picker">
					<div class="cadmin-picker-bar">
						<input type="search" id="member-q" class="cadmin-search" placeholder="Search members by name, username or email…" autocomplete="off">
						<button type="button" class="cadmin-picker-x" data-close="member-add" aria-label="Cancel">&times;</button>
					</div>
					<div id="member-results" class="cadmin-results"></div>
				</div>

				<?php if ($total > 0): ?>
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
				<?php endif ?>

				<?php if (!$this->members): ?>
					<p class="cadmin-sub"><?= $q !== '' ? 'No members match “' . htmlspecialchars($q) . '”.' : 'No members on this team.' ?></p>
				<?php else: ?>
					<div class="cadmin-tablewrap">
						<table class="cadmin-table cadmin-schools">
							<thead><tr><th class="col-name">Name</th><th>Type</th><th>Role</th><th>Username</th><th class="col-actions">Actions</th></tr></thead>
							<tbody>
								<?php foreach ($this->members as $m): $mid = (int) $m['member_id']; ?>
									<tr>
										<td class="col-name"><a href="/psrsearch/admin/members/<?= $mid ?>"><?= htmlspecialchars(trim($m['firstname'] . ' ' . $m['lastname'])) ?></a></td>
										<td><span class="cadmin-badge noise"><?= $typeLabel($m['member_type']) ?></span></td>
										<td><?php if ((int) $m['leader']): ?><span class="cadmin-badge pulsar">leader</span><?php endif ?></td>
										<td><?= htmlspecialchars((string) $m['user_name']) ?></td>
										<td class="col-actions">
											<a class="cadmin-btn ghost small" href="/psrsearch/admin/members/<?= $mid ?>">Edit</a>
											<form method="post" action="<?= $base ?>/remove-member" style="display:inline"
												onsubmit="return confirm('Remove this member from the team?');">
												<input type="hidden" name="<?= $token ?>" value="1">
												<input type="hidden" name="member_id" value="<?= $mid ?>">
												<button type="submit" class="cadmin-btn ghost small danger">Remove</button>
											</form>
										</td>
									</tr>
								<?php endforeach ?>
							</tbody>
						</table>
					</div>
				<?php endif ?>
			</div>

		</section>
	</div>
</div>

<script>
(function () {
	var token = <?= json_encode($token) ?>;
	var base  = <?= json_encode($base) ?>;

	var filter = document.getElementById('member-filter');
	if (filter) {
		if (filter.value) { var v = filter.value; filter.value = ''; filter.value = v; }
		var ft;
		filter.addEventListener('input', function () {
			clearTimeout(ft);
			ft = setTimeout(function () {
				var u = new URL(window.location.href);
				var val = filter.value.trim();
				if (val) { u.searchParams.set('q', val); } else { u.searchParams.delete('q'); }
				u.searchParams.delete('page');
				window.location = u.toString();
			}, 300);
		});
	}

	// add-member picker with × / Esc / click-away cancel
	var activePicker = null;
	function closePicker() {
		if (!activePicker) { return; }
		var a = activePicker; activePicker = null;
		a.panel.classList.remove('open');
		if (a.input) { a.input.value = ''; }
		var res = a.panel.querySelector('.cadmin-results'); if (res) { res.innerHTML = ''; }
		if (a.btn) { a.btn.textContent = a.label; }
	}
	function openPicker(btn) {
		closePicker();
		var panel = document.getElementById(btn.getAttribute('data-picker'));
		var input = document.getElementById(btn.getAttribute('data-input'));
		if (!panel) { return; }
		panel.classList.add('open');
		activePicker = { panel: panel, input: input, btn: btn, label: btn.getAttribute('data-label') };
		btn.textContent = 'Cancel';
		if (input) { input.focus(); }
	}
	document.querySelectorAll('[data-picker]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			if (activePicker && activePicker.panel.id === btn.getAttribute('data-picker')) { closePicker(); }
			else { openPicker(btn); }
		});
	});
	document.querySelectorAll('.cadmin-picker-x').forEach(function (x) { x.addEventListener('click', closePicker); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closePicker(); } });
	document.addEventListener('click', function (e) {
		if (!activePicker) { return; }
		if (activePicker.panel.contains(e.target)) { return; }
		if (activePicker.btn && activePicker.btn.contains(e.target)) { return; }
		closePicker();
	});

	function esc(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' })[c]; }); }
	var input = document.getElementById('member-q');
	var box   = document.getElementById('member-results');
	if (input && box) {
		var timer;
		input.addEventListener('input', function () {
			clearTimeout(timer);
			var qv = input.value.trim();
			if (qv.length < 2) { box.innerHTML = ''; return; }
			timer = setTimeout(function () {
				fetch(base + '/member-search?q=' + encodeURIComponent(qv), { credentials: 'same-origin' })
					.then(function (r) { return r.json(); })
					.then(function (j) {
						var rows = (j && j.results) || [];
						if (!rows.length) { box.innerHTML = '<div class="cadmin-result empty">No matches</div>'; return; }
						box.innerHTML = '';
						rows.forEach(function (row) {
							var el = document.createElement('div'); el.className = 'cadmin-result';
							var name = esc(((row.firstname || '') + ' ' + (row.lastname || '')).trim() || row.user_name);
							var meta = [row.user_name, row.email].filter(Boolean).map(esc).join(' · ');
							el.innerHTML = '<span><strong>' + name + '</strong>' + (meta ? ' <small>' + meta + '</small>' : '') + '</span>';
							var btn = document.createElement('button');
							btn.type = 'button'; btn.className = 'cadmin-btn ghost small'; btn.textContent = 'Add';
							btn.addEventListener('click', function () {
								var body = new FormData(); body.append(token, '1'); body.append('member_id', row.member_id);
								fetch(base + '/add-member', { method: 'POST', body: body, credentials: 'same-origin' }).then(function () { window.location.reload(); });
							});
							el.appendChild(btn); box.appendChild(el);
						});
					});
			}, 250);
		});
	}
})();
</script>
