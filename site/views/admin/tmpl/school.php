<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

$token   = Session::getFormToken();
$school  = $this->school;
$sid     = (int) $school['school_id'];
$base    = $this->base;                 // /psrsearch/admin/schools/<sid>
$q       = (string) $this->q;
$page    = (int) $this->page;
$pages   = (int) $this->pages;
$total   = (int) $this->total;
$perPage = (int) $this->per_page;
$first   = $total ? (($page - 1) * $perPage + 1) : 0;
$last    = min($page * $perPage, $total);
$canDelete = ((int) $school['member_count'] === 0 && (int) $school['team_count'] === 0);

$typeLabel = function ($t) {
	switch ((int) $t) {
		case 3: return 'Student';
		case 4: return 'Teacher';
		case 5: return 'Mentor';
		default: return 'Member';
	}
};

$pageUrl = function ($n) use ($base, $q) {
	return $base . '?page=' . $n . ($q !== '' ? '&q=' . rawurlencode($q) : '');
};

// Audit helpers: format a timestamp, and resolve a "by" name (empty if unknown).
$when = function ($dt) {
	$dt = (string) $dt;
	if ($dt === '' || strpos($dt, '0000-00-00') === 0) { return ''; }
	$ts = strtotime($dt);
	return $ts ? date('M j, Y \a\t g:ia', $ts) : '';
};
$who = function ($name, $user) {
	$name = trim((string) $name);
	if ($name !== '') { return $name; }
	return (string) $user;
};
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<div class="cadmin-sectionbar">
				<a class="cadmin-back" href="/psrsearch/admin/schools">&larr; Schools</a>
				<span class="cadmin-section-title"><?= htmlspecialchars($school['schoolname']) ?></span>
			</div>

			<!-- School details -->
			<div class="cadmin-panel">
				<div class="cadmin-panel-head">
					<h3>School details</h3>
					<button type="button" class="cadmin-btn ghost small" id="school-edit-toggle"
						onclick="var e=document.getElementById('school-editview'),s=document.getElementById('school-summary');var on=e.classList.toggle('open');s.classList.toggle('hidden',on);this.textContent=on?'Cancel':'Edit';if(on){document.getElementById('f-schoolname').focus();}">Edit</button>
				</div>

				<!-- read-only summary -->
				<div id="school-summary">
					<div class="cadmin-stats">
						<a class="cadmin-stat" href="#members"><span class="n"><?= (int) $school['member_count'] ?></span><span class="l">Members</span></a>
						<a class="cadmin-stat" href="#teams"><span class="n"><?= (int) $school['team_count'] ?></span><span class="l">Teams</span></a>
						<div class="cadmin-stat"><span class="n cadmin-mono">#<?= $sid ?></span><span class="l">School ID</span></div>
					</div>
					<div class="cadmin-detail-line">
						<span class="cadmin-detail-label">Address</span>
						<?php if (trim((string) $school['address']) !== ''): ?>
							<span class="cadmin-detail-value"><?= htmlspecialchars($school['address']) ?></span>
						<?php else: ?>
							<span class="cadmin-muted">No address on file</span>
						<?php endif ?>
					</div>
					<?php if ($when($school['created'] ?? '') !== ''): $by = $who($school['created_by_name'] ?? '', $school['created_by_user'] ?? ''); ?>
						<div class="cadmin-detail-line">
							<span class="cadmin-detail-label">Created</span>
							<span class="cadmin-detail-value cadmin-audit"><?= htmlspecialchars($when($school['created'])) ?><?php if ($by !== ''): ?> by <?= htmlspecialchars($by) ?><?php endif ?></span>
						</div>
					<?php endif ?>
					<?php if ($when($school['modified'] ?? '') !== ''): $by = $who($school['modified_by_name'] ?? '', $school['modified_by_user'] ?? ''); ?>
						<div class="cadmin-detail-line">
							<span class="cadmin-detail-label">Last modified</span>
							<span class="cadmin-detail-value cadmin-audit"><?= htmlspecialchars($when($school['modified'])) ?><?php if ($by !== ''): ?> by <?= htmlspecialchars($by) ?><?php endif ?></span>
						</div>
					<?php endif ?>
				</div>

				<!-- edit form (revealed by Edit) -->
				<form id="school-editview" class="cadmin-editview" method="post" action="<?= $base ?>/edit">
					<input type="hidden" name="<?= $token ?>" value="1">
					<label class="cadmin-field">
						<span class="cadmin-detail-label">Name</span>
						<input id="f-schoolname" class="cadmin-input" type="text" name="schoolname" value="<?= htmlspecialchars($school['schoolname']) ?>" required>
					</label>
					<label class="cadmin-field">
						<span class="cadmin-detail-label">Address</span>
						<input class="cadmin-input" type="text" name="address" value="<?= htmlspecialchars((string) $school['address']) ?>" placeholder="Optional">
					</label>
					<div><button type="submit" class="cadmin-btn">Save changes</button></div>
				</form>

				<div class="cadmin-panel-foot">
					<?php if (!$canDelete): ?><span class="cadmin-sub">A school can be deleted once it has no members or teams.</span><?php else: ?><span></span><?php endif ?>
					<form method="post" action="<?= $base ?>/delete"
						onsubmit="return confirm('Delete this school? This cannot be undone.');">
						<input type="hidden" name="<?= $token ?>" value="1">
						<button type="submit" class="cadmin-btn ghost danger"<?= $canDelete ? '' : ' disabled' ?>>Delete school</button>
					</form>
				</div>
			</div>

			<!-- Teams -->
			<div class="cadmin-panel" id="teams">
				<div class="cadmin-head">
					<div><h3>Teams <span class="cadmin-countbadge"><?= (int) $school['team_count'] ?></span></h3></div>
					<button type="button" id="team-add-btn" class="cadmin-btn" data-picker="team-add" data-input="team-q" data-label="+ Add team">+ Add team</button>
				</div>

				<div id="team-add" class="cadmin-picker">
					<div class="cadmin-picker-bar">
						<input type="search" id="team-q" class="cadmin-search" placeholder="Search teams to move into this school…" autocomplete="off">
						<button type="button" class="cadmin-picker-x" data-close="team-add" aria-label="Cancel">&times;</button>
					</div>
					<div id="team-results" class="cadmin-results"></div>
				</div>

				<?php if (!$this->teams): ?>
					<p class="cadmin-sub">No teams in this school.</p>
				<?php else: ?>
					<div class="cadmin-tablewrap">
						<table class="cadmin-table cadmin-schools">
							<thead><tr><th class="col-name">Team</th><th>Members</th><th class="col-actions">Actions</th></tr></thead>
							<tbody>
								<?php foreach ($this->teams as $t): $tid = (int) $t['team_id']; ?>
									<tr>
										<td class="col-name"><a href="/psrsearch/teams/<?= $tid ?>"><?= htmlspecialchars($t['team_name']) ?></a></td>
										<td><?= (int) $t['member_count'] ?></td>
										<td class="col-actions">
											<a class="cadmin-btn ghost small" href="/psrsearch/teams/<?= $tid ?>">View</a>
											<form method="post" action="<?= $base ?>/remove-team" style="display:inline"
												onsubmit="return confirm('Delete team “<?= htmlspecialchars($t['team_name']) ?>”? This cannot be undone.');">
												<input type="hidden" name="<?= $token ?>" value="1">
												<input type="hidden" name="team_id" value="<?= $tid ?>">
												<button type="submit" class="cadmin-btn ghost small danger">Delete</button>
											</form>
										</td>
									</tr>
								<?php endforeach ?>
							</tbody>
						</table>
					</div>
				<?php endif ?>
			</div>

			<!-- Members -->
			<div class="cadmin-panel" id="members">
				<div class="cadmin-head">
					<div><h3>Members <span class="cadmin-countbadge"><?= (int) $school['member_count'] ?></span></h3></div>
					<div style="display:flex; gap:.6rem; align-items:center; flex-wrap:wrap">
						<?php if ((int) $school['member_count'] > 0 || $q !== ''): ?>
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
					<p class="cadmin-sub"><?= $q !== '' ? 'No members match “' . htmlspecialchars($q) . '”.' : 'No members in this school.' ?></p>
				<?php else: ?>
					<div class="cadmin-tablewrap">
						<table class="cadmin-table cadmin-schools">
							<thead><tr><th class="col-name">Name</th><th>Type</th><th>Username</th><th class="col-actions">Actions</th></tr></thead>
							<tbody>
								<?php foreach ($this->members as $m): $mid = (int) $m['member_id']; ?>
									<tr>
										<td class="col-name"><a href="/psrsearch/admin/members/<?= $mid ?>"><?= htmlspecialchars(trim($m['firstname'] . ' ' . $m['lastname'])) ?></a></td>
										<td><span class="cadmin-badge noise"><?= $typeLabel($m['member_type']) ?></span></td>
										<td><?= htmlspecialchars((string) $m['user_name']) ?></td>
										<td class="col-actions">
											<a class="cadmin-btn ghost small" href="/psrsearch/admin/members/<?= $mid ?>">Edit</a>
											<form method="post" action="<?= $base ?>/remove-member" style="display:inline"
												onsubmit="return confirm('Remove this member from the school?');">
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

	// Debounced member filter (server-side, paged).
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

	// A live "add" picker: type -> fetch candidates -> click Add -> POST -> reload.
	function wirePicker(inputId, resultsId, searchAction, addAction, idField, render) {
		var input = document.getElementById(inputId);
		var box   = document.getElementById(resultsId);
		if (!input || !box) { return; }
		var timer;
		input.addEventListener('input', function () {
			clearTimeout(timer);
			var q = input.value.trim();
			if (q.length < 2) { box.innerHTML = ''; return; }
			timer = setTimeout(function () {
				fetch(base + '/' + searchAction + '?q=' + encodeURIComponent(q), { credentials: 'same-origin' })
					.then(function (r) { return r.json(); })
					.then(function (j) {
						var rows = (j && j.results) || [];
						if (!rows.length) { box.innerHTML = '<div class="cadmin-result empty">No matches</div>'; return; }
						box.innerHTML = '';
						rows.forEach(function (row) {
							var el = document.createElement('div');
							el.className = 'cadmin-result';
							el.innerHTML = '<span>' + render(row) + '</span>';
							var btn = document.createElement('button');
							btn.type = 'button'; btn.className = 'cadmin-btn ghost small'; btn.textContent = 'Add';
							btn.addEventListener('click', function () {
								var body = new FormData();
								body.append(token, '1');
								body.append(idField, row[idField]);
								fetch(base + '/' + addAction, { method: 'POST', body: body, credentials: 'same-origin' })
									.then(function () { window.location.reload(); });
							});
							el.appendChild(btn);
							box.appendChild(el);
						});
					});
			}, 250);
		});
	}

	function esc(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' })[c]; }); }

	// Add-picker open/close: a toggle button opens it (label -> "Cancel"); the ×
	// button, the Escape key, or clicking away all cancel it (and clear it).
	var activePicker = null; // { panel, input, btn, label }
	function closePicker() {
		if (!activePicker) { return; }
		var a = activePicker; activePicker = null;
		a.panel.classList.remove('open');
		if (a.input) { a.input.value = ''; }
		var res = a.panel.querySelector('.cadmin-results');
		if (res) { res.innerHTML = ''; }
		if (a.btn) { a.btn.textContent = a.label; a.btn.classList.remove('is-open'); }
	}
	function openPicker(btn) {
		closePicker();
		var panel = document.getElementById(btn.getAttribute('data-picker'));
		var input = document.getElementById(btn.getAttribute('data-input'));
		if (!panel) { return; }
		panel.classList.add('open');
		activePicker = { panel: panel, input: input, btn: btn, label: btn.getAttribute('data-label') };
		btn.textContent = 'Cancel';
		btn.classList.add('is-open');
		if (input) { input.focus(); }
	}
	document.querySelectorAll('[data-picker]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			if (activePicker && activePicker.panel.id === btn.getAttribute('data-picker')) { closePicker(); }
			else { openPicker(btn); }
		});
	});
	document.querySelectorAll('.cadmin-picker-x').forEach(function (x) {
		x.addEventListener('click', closePicker);
	});
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closePicker(); } });
	document.addEventListener('click', function (e) {
		if (!activePicker) { return; }
		if (activePicker.panel.contains(e.target)) { return; }        // inside the picker
		if (activePicker.btn && activePicker.btn.contains(e.target)) { return; } // the toggle handles itself
		closePicker();                                                // clicked/moved away
	});

	wirePicker('member-q', 'member-results', 'member-search', 'add-member', 'member_id', function (r) {
		var name = esc(((r.firstname || '') + ' ' + (r.lastname || '')).trim() || r.user_name);
		var meta = [r.user_name, r.email].filter(Boolean).map(esc).join(' · ');
		return '<strong>' + name + '</strong>' + (meta ? ' <small>' + meta + '</small>' : '');
	});
	wirePicker('team-q', 'team-results', 'team-search', 'add-team', 'team_id', function (r) {
		return '<strong>' + esc(r.team_name) + '</strong>' + (r.alias ? ' <small>' + esc(r.alias) + '</small>' : '');
	});
})();
</script>
