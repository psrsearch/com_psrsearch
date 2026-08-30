<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

$s        = (array) $this->stats;
$pending  = (array) $this->pending;
$teamN    = (int) ($pending['team'] ?? 0);
$surveyN  = (int) ($pending['survey'] ?? 0);
$roleN    = (int) ($pending['role'] ?? 0);
$pendingT = $teamN + $surveyN + $roleN;

$fmt = function ($n) { return number_format((int) $n); };
$trends = (array) $this->trends;

$typeLabel = function ($t) {
	switch ((int) $t) { case 1: return 'Admin'; case 2: return 'Astronomer'; case 3: return 'Student'; case 4: return 'Teacher'; case 5: return 'Mentor'; default: return 'Guest'; }
};
// Compact "time ago" for the activity feed.
$ago = function ($dt) {
	$ts = strtotime((string) $dt);
	if (!$ts) { return ''; }
	$d = time() - $ts;
	if ($d < 3600) { $m = max(1, (int) ($d / 60)); return $m . 'm ago'; }
	if ($d < 86400) { return (int) ($d / 3600) . 'h ago'; }
	if ($d < 2592000) { return (int) ($d / 86400) . 'd ago'; }
	return date('M j, Y', $ts);
};
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<div class="cadmin-sectionbar">
				<span class="cadmin-section-title">Admin</span>
			</div>

			<div class="cadmin-head">
				<div>
					<h3>Overview</h3>
					<p class="cadmin-sub">Manage members, teams, schools, trainings and pending requests.</p>
				</div>
			</div>

			<!-- pending requests callout -->
			<?php if ($pendingT > 0): ?>
				<a class="cadmin-alert warn" href="/psrsearch/admin/requests">
					<span class="cadmin-alert-main"><strong><?= $pendingT ?></strong> pending request<?= $pendingT === 1 ? '' : 's' ?> awaiting review</span>
					<span class="cadmin-alert-meta">
						<?php if ($teamN): ?><span><?= $teamN ?> team</span><?php endif ?>
						<?php if ($surveyN): ?><span><?= $surveyN ?> survey</span><?php endif ?>
						<?php if ($roleN): ?><span><?= $roleN ?> role</span><?php endif ?>
					</span>
					<span class="cadmin-alert-cta">Review &rarr;</span>
				</a>
			<?php else: ?>
				<div class="cadmin-alert ok">
					<span class="cadmin-alert-main">No pending requests — you're all caught up 🎉</span>
				</div>
			<?php endif ?>

			<!-- KPI / area cards -->
			<div class="cadmin-dash">
				<a class="cadmin-dashcard" href="/psrsearch/admin/members">
					<div class="n"><?= $fmt($s['members'] ?? 0) ?></div>
					<div class="l">Members</div>
					<p><?= $fmt($s['certified'] ?? 0) ?> certified · view &amp; edit profiles, roles</p>
				</a>
				<a class="cadmin-dashcard" href="/psrsearch/admin/teams">
					<div class="n"><?= $fmt($s['teams'] ?? 0) ?></div>
					<div class="l">Teams</div>
					<p>Members, owners and schools</p>
				</a>
				<a class="cadmin-dashcard" href="/psrsearch/admin/schools">
					<div class="n"><?= $fmt($s['schools'] ?? 0) ?></div>
					<div class="l">Schools</div>
					<p>Members and teams by school</p>
				</a>
				<a class="cadmin-dashcard" href="/psrsearch/admin/trainings">
					<div class="n"><?= $fmt($s['trainings'] ?? 0) ?></div>
					<div class="l">Trainings</div>
					<p>Certification ladders &amp; content</p>
				</a>
				<a class="cadmin-dashcard<?= $pendingT > 0 ? ' is-alert' : '' ?>" href="/psrsearch/admin/requests">
					<div class="n"><?= $pendingT ?></div>
					<div class="l">Requests</div>
					<p>Pending team, survey &amp; role approvals</p>
				</a>
			</div>

			<!-- trends -->
			<div class="cadmin-trends">
				<div class="cadmin-trend"><span class="n"><?= $fmt($trends['graded_week'] ?? 0) ?></span><span class="l">Plots graded · 7 days</span></div>
				<div class="cadmin-trend"><span class="n"><?= $fmt($trends['graded_month'] ?? 0) ?></span><span class="l">Plots graded · 30 days</span></div>
				<div class="cadmin-trend"><span class="n"><?= $fmt($trends['requests_month'] ?? 0) ?></span><span class="l">New requests · 30 days</span></div>
			</div>

			<!-- recent activity -->
			<div class="cadmin-activity">
				<div class="cadmin-panel">
					<h3>Newest members</h3>
					<?php if (!$this->recent_members): ?>
						<p class="cadmin-sub">No members yet.</p>
					<?php else: ?>
						<ul class="cadmin-feed">
							<?php foreach ($this->recent_members as $m): $mid = (int) $m['member_id']; ?>
								<li>
									<a href="/psrsearch/admin/members/<?= $mid ?>"><?= htmlspecialchars(trim($m['firstname'] . ' ' . $m['lastname']) ?: $m['user_name']) ?></a>
									<span class="cadmin-badge noise"><?= $typeLabel($m['member_type']) ?></span>
									<span class="cadmin-feed-meta"><?= htmlspecialchars((string) $m['user_name']) ?></span>
								</li>
							<?php endforeach ?>
						</ul>
					<?php endif ?>
				</div>

				<div class="cadmin-panel">
					<h3>Recent changes</h3>
					<?php if (!$this->recent_changes): ?>
						<p class="cadmin-sub">No recent edits to schools or teams.</p>
					<?php else: ?>
						<ul class="cadmin-feed">
							<?php foreach ($this->recent_changes as $c): $url = '/psrsearch/admin/' . ($c['kind'] === 'school' ? 'schools' : 'teams') . '/' . (int) $c['id']; ?>
								<li>
									<span class="cadmin-badge <?= $c['kind'] === 'school' ? 'pulsar' : 'noise' ?>"><?= $c['kind'] ?></span>
									<a href="<?= $url ?>"><?= htmlspecialchars((string) $c['name']) ?></a>
									<span class="cadmin-feed-meta"><?= htmlspecialchars((string) $c['action']) ?> <?= htmlspecialchars($ago($c['ts'])) ?><?= trim((string) $c['by_name']) !== '' ? ' · ' . htmlspecialchars($c['by_name']) : '' ?></span>
								</li>
							<?php endforeach ?>
						</ul>
					<?php endif ?>
				</div>
			</div>

		</section>
	</div>
</div>
