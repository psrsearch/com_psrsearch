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

		</section>
	</div>
</div>
