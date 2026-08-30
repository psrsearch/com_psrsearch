<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

$token  = Session::getFormToken();
$filter = (string) $this->filter;
$counts = (array) $this->counts;
$ret    = base64_encode(Request::getString('REQUEST_URI', '', 'server'));

$teamN   = (int) ($counts['team'] ?? 0);
$surveyN = (int) ($counts['survey'] ?? 0);
$roleN   = (int) ($counts['role'] ?? 0);
$allN    = $teamN + $surveyN + $roleN;

$when = function ($dt) {
	$dt = (string) $dt;
	if ($dt === '' || strpos($dt, '0000-00-00') === 0) { return ''; }
	$ts = strtotime($dt);
	return $ts ? date('M j, Y \a\t g:ia', $ts) : '';
};

// Accept / Reject action cell — posts to the admin requests endpoint, which
// grants the requested access (team/survey/role) and marks the request.
$actions = function ($id) use ($token, $filter) {
	?>
	<form class="cadmin-req-actions" method="post" action="/psrsearch/admin/requests<?= $filter === 'all' ? '' : '/' . $filter ?>">
		<input type="hidden" name="<?= $token ?>" value="1">
		<input type="hidden" name="request_id" value="<?= (int) $id ?>">
		<input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
		<button type="submit" name="action" value="accept" class="cadmin-btn good small">Accept</button>
		<button type="submit" name="action" value="reject" class="cadmin-btn ghost small danger">Reject</button>
	</form>
	<?php
};

$role = function ($type) { return '<span class="cadmin-pill">' . htmlspecialchars((string) $type) . '</span>'; };

// A tab link with a pending-count badge.
$tab = function ($key, $label, $n) use ($filter) {
	$href = '/psrsearch/admin/requests' . ($key === 'all' ? '' : '/' . $key);
	$cls  = 'cadmin-tab' . ($filter === $key ? ' is-active' : '');
	$badge = $n > 0 ? ' <span class="cadmin-tabcount">' . $n . '</span>' : '';
	return '<a class="' . $cls . '" href="' . $href . '">' . htmlspecialchars($label) . $badge . '</a>';
};

$show = function ($section) use ($filter) { return $filter === 'all' || $filter === $section; };
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<div class="cadmin-sectionbar">
				<a class="cadmin-back" href="/psrsearch/admin">&larr; Admin</a>
				<span class="cadmin-section-title">Requests</span>
				<nav class="cadmin-tabs">
					<?= $tab('all', 'All', $allN) ?>
					<?= $tab('teams', 'Teams', $teamN) ?>
					<?= $tab('surveys', 'Surveys', $surveyN) ?>
					<?= $tab('roles', 'Roles', $roleN) ?>
				</nav>
			</div>

			<div class="cadmin-head">
				<div>
					<h3>Pending requests</h3>
					<p class="cadmin-sub">Approve or reject requests to join teams and surveys, and requests for PSC roles.</p>
				</div>
			</div>

			<?php if ($allN === 0): ?>
				<p class="cadmin-sub">There are no pending requests. 🎉</p>
			<?php endif ?>

			<?php /* ---- Team role requests ---- */ ?>
			<?php if ($show('teams') && $this->team_requests): ?>
				<div class="cadmin-panel">
					<h3>Team requests <span class="cadmin-countbadge"><?= $teamN ?></span></h3>
					<div class="cadmin-tablewrap">
						<table class="cadmin-table cadmin-schools">
							<thead><tr><th class="col-name">Member</th><th>Wants</th><th>Team</th><th>Comment</th><th>Requested</th><th class="col-actions">Action</th></tr></thead>
							<tbody>
								<?php foreach ($this->team_requests as $r): if ((int) $r['state'] !== 1) continue; ?>
									<tr>
										<td class="col-name"><a href="/psrsearch/admin/members/<?= (int) $r['member_id'] ?>"><?= htmlspecialchars($r['name'] ?: ('#' . $r['member_id'])) ?></a></td>
										<td><?= $role($r['type']) ?></td>
										<td><a href="/psrsearch/admin/teams/<?= (int) $r['target_id'] ?>"><?= htmlspecialchars((string) ($r['team_name'] ?? ('#' . $r['target_id']))) ?></a></td>
										<td class="cadmin-req-comment"><?= htmlspecialchars((string) $r['comment']) ?></td>
										<td class="cadmin-audit"><?= htmlspecialchars($when($r['created'])) ?></td>
										<td class="col-actions"><?php $actions($r['id']); ?></td>
									</tr>
								<?php endforeach ?>
							</tbody>
						</table>
					</div>
				</div>
			<?php endif ?>

			<?php /* ---- Survey role requests ---- */ ?>
			<?php if ($show('surveys') && $this->survey_requests): ?>
				<div class="cadmin-panel">
					<h3>Survey requests</h3>
					<div class="cadmin-tablewrap">
						<table class="cadmin-table cadmin-schools">
							<thead><tr><th class="col-name">Member</th><th>Wants</th><th>Survey</th><th>Comment</th><th>Requested</th><th class="col-actions">Action</th></tr></thead>
							<tbody>
								<?php foreach ($this->survey_requests as $r): if ((int) $r['state'] !== 1) continue; ?>
									<tr>
										<td class="col-name"><a href="/psrsearch/admin/members/<?= (int) $r['member_id'] ?>"><?= htmlspecialchars($r['name'] ?: ('#' . $r['member_id'])) ?></a></td>
										<td><?= $role($r['type']) ?></td>
										<td><a href="/psrsearch/surveys/<?= (int) $r['target_id'] ?>"><?= htmlspecialchars((string) ($r['title'] ?? ('#' . $r['target_id']))) ?></a></td>
										<td class="cadmin-req-comment"><?= htmlspecialchars((string) $r['comment']) ?></td>
										<td class="cadmin-audit"><?= htmlspecialchars($when($r['created'])) ?></td>
										<td class="col-actions"><?php $actions($r['id']); ?></td>
									</tr>
								<?php endforeach ?>
							</tbody>
						</table>
					</div>
				</div>
			<?php endif ?>

			<?php /* ---- Survey team requests (requester is a TEAM) ---- */ ?>
			<?php if ($show('surveys') && $this->survey_team_requests): ?>
				<div class="cadmin-panel">
					<h3>Survey requests from teams</h3>
					<div class="cadmin-tablewrap">
						<table class="cadmin-table cadmin-schools">
							<thead><tr><th class="col-name">Team</th><th>Wants</th><th>Survey</th><th>Comment</th><th>Requested</th><th class="col-actions">Action</th></tr></thead>
							<tbody>
								<?php foreach ($this->survey_team_requests as $r): if ((int) $r['state'] !== 1) continue; ?>
									<tr>
										<td class="col-name"><a href="/psrsearch/admin/teams/<?= (int) $r['member_id'] ?>"><?= htmlspecialchars($r['name'] ?: ('#' . $r['member_id'])) ?></a></td>
										<td><?= $role($r['type']) ?></td>
										<td><a href="/psrsearch/surveys/<?= (int) $r['target_id'] ?>"><?= htmlspecialchars((string) ($r['title'] ?? ('#' . $r['target_id']))) ?></a></td>
										<td class="cadmin-req-comment"><?= htmlspecialchars((string) $r['comment']) ?></td>
										<td class="cadmin-audit"><?= htmlspecialchars($when($r['created'])) ?></td>
										<td class="col-actions"><?php $actions($r['id']); ?></td>
									</tr>
								<?php endforeach ?>
							</tbody>
						</table>
					</div>
				</div>
			<?php endif ?>

			<?php /* ---- PSC role requests ---- */ ?>
			<?php if ($show('roles') && $this->role_requests): ?>
				<div class="cadmin-panel">
					<h3>PSC role requests <span class="cadmin-countbadge"><?= $roleN ?></span></h3>
					<div class="cadmin-tablewrap">
						<table class="cadmin-table cadmin-schools">
							<thead><tr><th class="col-name">Member</th><th>Requests role</th><th>Comment</th><th>Requested</th><th class="col-actions">Action</th></tr></thead>
							<tbody>
								<?php foreach ($this->role_requests as $r): if ((int) $r['state'] !== 1) continue; ?>
									<tr>
										<td class="col-name"><a href="/psrsearch/admin/members/<?= (int) $r['member_id'] ?>"><?= htmlspecialchars($r['name'] ?: ('#' . $r['member_id'])) ?></a></td>
										<td><?= $role($r['type']) ?></td>
										<td class="cadmin-req-comment"><?= htmlspecialchars((string) $r['comment']) ?></td>
										<td class="cadmin-audit"><?= htmlspecialchars($when($r['created'])) ?></td>
										<td class="col-actions"><?php $actions($r['id']); ?></td>
									</tr>
								<?php endforeach ?>
							</tbody>
						</table>
					</div>
				</div>
			<?php endif ?>

		</section>
	</div>
</div>
