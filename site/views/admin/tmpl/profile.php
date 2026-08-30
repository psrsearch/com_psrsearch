<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

$token  = Session::getFormToken();
$member = $this->member;
$mid    = (int) $member['member_id'];
$sid    = (int) ($member['school_id'] ?? 0);
$roles  = (array) $this->roles;
$typeId = (int) ($member['member_type_id'] ?? 0);
$name   = trim($member['firstname'] . ' ' . $member['lastname']);

$types = array(3 => 'Student', 4 => 'Teacher', 5 => 'Mentor', 2 => 'Astronomer', 1 => 'Admin');
$roleDefs = array(
	'admin' => 'Admin', 'psc-certified' => 'PSC Certified', 'team-creator' => 'Team Creator',
	'survey-creator' => 'Survey Creator', 'member' => 'Member', 'astronomer' => 'Astronomer',
);
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<div class="cadmin-sectionbar">
				<a class="cadmin-back" href="/psrsearch/admin/members">&larr; Members</a>
				<span class="cadmin-section-title"><?= htmlspecialchars($name ?: $member['user_name']) ?></span>
				<form class="cadmin-impersonating" method="post" action="/psrsearch/admin/members/impersonate/<?= $mid ?>">
					<input type="hidden" name="<?= $token ?>" value="1">
					<input type="hidden" name="member_id" value="<?= $mid ?>">
					<button type="submit" class="cadmin-btn ghost small">Impersonate</button>
				</form>
			</div>

			<!-- Member details -->
			<div class="cadmin-panel">
				<div class="cadmin-panel-head">
					<h3>Member details</h3>
					<button type="button" class="cadmin-btn ghost small" id="member-edit-toggle"
						onclick="var e=document.getElementById('member-editview'),s=document.getElementById('member-summary');var on=e.classList.toggle('open');s.classList.toggle('hidden',on);this.textContent=on?'Cancel':'Edit';if(on){document.getElementById('f-firstname').focus();}">Edit</button>
				</div>

				<div id="member-summary">
					<div class="cadmin-stats">
						<div class="cadmin-stat"><span class="n cadmin-mono">#<?= $mid ?></span><span class="l">Member ID</span></div>
						<div class="cadmin-stat"><span class="n" style="font-size:1.05rem"><?= htmlspecialchars($types[$typeId] ?? 'Guest') ?></span><span class="l">Type</span></div>
						<div class="cadmin-stat"><span class="n" style="font-size:1.05rem"><?= (int) $member['activated'] ? 'Active' : 'Inactive' ?></span><span class="l">Status</span></div>
					</div>
					<div class="cadmin-detail-line"><span class="cadmin-detail-label">Username</span><span class="cadmin-detail-value cadmin-mono"><?= htmlspecialchars((string) $member['user_name']) ?></span></div>
					<div class="cadmin-detail-line"><span class="cadmin-detail-label">Email</span><span class="cadmin-detail-value"><?= htmlspecialchars((string) $member['email']) ?: '<span class="cadmin-muted">—</span>' ?></span></div>
					<div class="cadmin-detail-line"><span class="cadmin-detail-label">School</span><?php if ($sid): ?><span class="cadmin-detail-value"><a href="/psrsearch/admin/schools/<?= $sid ?>"><?= htmlspecialchars((string) ($member['school_name'] ?? ('#' . $sid))) ?></a></span><?php else: ?><span class="cadmin-muted">None</span><?php endif ?></div>
					<div class="cadmin-detail-line"><span class="cadmin-detail-label">Hub user ID</span><span class="cadmin-detail-value cadmin-mono"><?= $this->user_id ? (int) $this->user_id : '<span class="cadmin-muted">unlinked</span>' ?></span></div>
				</div>

				<form id="member-editview" class="cadmin-editview" method="post" action="/psrsearch/admin/members/<?= $mid ?>">
					<input type="hidden" name="<?= $token ?>" value="1">
					<input type="hidden" name="form" value="details">
					<div class="cadmin-field-row">
						<label class="cadmin-field"><span class="cadmin-detail-label">First name</span>
							<input id="f-firstname" class="cadmin-input" type="text" name="firstname" value="<?= htmlspecialchars((string) $member['firstname']) ?>"></label>
						<label class="cadmin-field"><span class="cadmin-detail-label">Last name</span>
							<input class="cadmin-input" type="text" name="lastname" value="<?= htmlspecialchars((string) $member['lastname']) ?>"></label>
					</div>
					<div class="cadmin-field-row">
						<label class="cadmin-field"><span class="cadmin-detail-label">Type</span>
							<select class="cadmin-input short" name="member_type" style="max-width:11rem">
								<?php foreach ($types as $tv => $tl): ?><option value="<?= $tv ?>"<?= $typeId === $tv ? ' selected' : '' ?>><?= $tl ?></option><?php endforeach ?>
							</select></label>
						<label class="cadmin-field cadmin-check"><input type="checkbox" name="activated" value="1" <?= (int) $member['activated'] ? 'checked' : '' ?>><span>Activated</span></label>
					</div>
					<div><button type="submit" class="cadmin-btn">Save details</button></div>
				</form>
			</div>

			<!-- Roles -->
			<div class="cadmin-panel">
				<h3>Roles</h3>
				<form method="post" action="/psrsearch/admin/members/<?= $mid ?>">
					<input type="hidden" name="<?= $token ?>" value="1">
					<input type="hidden" name="form" value="roles">
					<div class="cadmin-rolegrid">
						<?php foreach ($roleDefs as $key => $label): ?>
							<label class="cadmin-role"><input type="checkbox" name="<?= $key ?>-role" <?= in_array($key, $roles) ? 'checked' : '' ?>><span><?= $label ?></span></label>
						<?php endforeach ?>
					</div>
					<div style="margin-top:.9rem"><button type="submit" class="cadmin-btn">Save roles</button></div>
				</form>
			</div>

			<!-- Teams -->
			<?php if ($this->teams): ?>
			<div class="cadmin-panel">
				<h3>Teams <span class="cadmin-countbadge"><?= count($this->teams) ?></span></h3>
				<div class="cadmin-tablewrap">
					<table class="cadmin-table cadmin-schools">
						<thead><tr><th class="col-name">Team</th><th>Role</th><th>Plots</th><th>New</th><th>Known</th><th>Maybe</th><th>RFI</th><th>Noise</th></tr></thead>
						<tbody>
							<?php foreach ($this->teams as $team): if (!($team['member'] || $team['mentor'] || $team['leader'])) continue; ?>
								<tr>
									<td class="col-name"><a href="/psrsearch/admin/teams/<?= (int) $team['team_id'] ?>"><?= htmlspecialchars($team['team_name']) ?></a></td>
									<td><?php if ($team['leader']): ?><span class="cadmin-badge pulsar">leader</span><?php elseif ($team['mentor']): ?><span class="cadmin-badge rfi">mentor</span><?php else: ?><span class="cadmin-badge noise">member</span><?php endif ?></td>
									<td><a href="/psrsearch/teams/<?= (int) $team['team_id'] ?>/<?= $mid ?>/plots/all"><?= (int) $team['num_plots_reviewed'] ?></a></td>
									<td><?= (int) $team['num_new'] ?></td><td><?= (int) $team['num_known'] ?></td><td><?= (int) $team['num_maybe'] ?></td><td><?= (int) $team['num_rfi'] ?></td><td><?= (int) $team['num_noise'] ?></td>
								</tr>
							<?php endforeach ?>
						</tbody>
					</table>
				</div>
			</div>
			<?php endif ?>

			<!-- Surveys -->
			<?php if ($this->surveys): ?>
			<div class="cadmin-panel">
				<h3>Surveys <span class="cadmin-countbadge"><?= count($this->surveys) ?></span></h3>
				<div class="cadmin-tablewrap">
					<table class="cadmin-table cadmin-schools">
						<thead><tr><th class="col-name">Survey</th><th>Role</th><th>Plots</th><th>New</th><th>Known</th><th>Maybe</th><th>RFI</th><th>Noise</th></tr></thead>
						<tbody>
							<?php foreach ($this->surveys as $survey): if (!($survey['member'] || $survey['manager'] || $survey['owner'])) continue; ?>
								<tr>
									<td class="col-name"><a href="/psrsearch/surveys/<?= (int) $survey['survey_id'] ?>"><?= htmlspecialchars($survey['title']) ?></a></td>
									<td><?php if ($survey['owner']): ?><span class="cadmin-badge pulsar">owner</span><?php elseif ($survey['manager']): ?><span class="cadmin-badge rfi">manager</span><?php else: ?><span class="cadmin-badge noise">member</span><?php endif ?></td>
									<td><a href="/psrsearch/surveys/<?= (int) $survey['survey_id'] ?>/<?= $mid ?>/plots/all"><?= (int) $survey['num_plots_reviewed'] ?></a></td>
									<td><?= (int) $survey['num_new'] ?></td><td><?= (int) $survey['num_known'] ?></td><td><?= (int) $survey['num_maybe'] ?></td><td><?= (int) $survey['num_rfi'] ?></td><td><?= (int) $survey['num_noise'] ?></td>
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
