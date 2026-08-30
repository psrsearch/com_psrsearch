<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

$token = Session::getFormToken();

$when = function ($dt) {
	$dt = (string) $dt;
	if ($dt === '' || strpos($dt, '0000-00-00') === 0) { return ''; }
	$ts = strtotime($dt);
	return $ts ? date('M j, Y', $ts) : '';
};
$who = function ($name, $user) {
	$name = trim((string) $name);
	return $name !== '' ? $name : (string) $user;
};

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<div class="cadmin-sectionbar">
				<a class="cadmin-back" href="/psrsearch/admin">&larr; Admin</a>
				<span class="cadmin-section-title">Trainings</span>
			</div>

			<div class="cadmin-head">
				<div>
					<h3>Trainings</h3>
					<p class="cadmin-sub">Each training is a laddered sequence of levels a member works through to earn a credential. PSC Certification is the first; add more below.</p>
				</div>
			</div>

			<div class="cadmin-cards">
				<?php foreach ($this->trainings as $t): ?>
					<?php $base = '/psrsearch/admin/trainings/' . (int) $t['id']; ?>
					<div class="cadmin-card cert-card">
						<div class="cert-card-top">
							<span class="lvl"><?= htmlspecialchars($t['name']) ?></span>
							<?php if (!(int) $t['active']): ?><span class="cert-opt">inactive</span><?php endif ?>
						</div>
						<a class="cert-card-body" href="<?= $base ?>">
							<h4><?= htmlspecialchars($t['title']) ?></h4>
							<p><?= htmlspecialchars(mb_strimwidth((string) $t['description'], 0, 90, '…')) ?></p>
							<div class="count"><?= (int) $t['level_count'] ?> <span>levels</span></div>
						</a>
						<?php $cwhen = $when($t['created'] ?? ''); $mwhen = $when($t['modified'] ?? ''); ?>
						<?php if ($cwhen !== '' || $mwhen !== ''): ?>
							<div class="cadmin-card-audit">
								<?php if ($cwhen !== ''): $cby = $who($t['created_by_name'] ?? '', $t['created_by_user'] ?? ''); ?>
									<div>Created <?= htmlspecialchars($cwhen) ?><?php if ($cby !== ''): ?> · <?= htmlspecialchars($cby) ?><?php endif ?></div>
								<?php endif ?>
								<?php if ($mwhen !== ''): $mby = $who($t['modified_by_name'] ?? '', $t['modified_by_user'] ?? ''); ?>
									<div>Modified <?= htmlspecialchars($mwhen) ?><?php if ($mby !== ''): ?> · <?= htmlspecialchars($mby) ?><?php endif ?></div>
								<?php endif ?>
							</div>
						<?php endif ?>
						<div class="cert-meta">
							<a class="cadmin-btn ghost sm" href="<?= $base ?>">Manage</a>
							<a class="cadmin-btn ghost sm" href="<?= $base ?>/progress">Member scores</a>
						</div>
					</div>
				<?php endforeach ?>

				<div class="cadmin-card cert-add" data-noreorder="1">
					<button type="button" class="cert-add-toggle" onclick="document.getElementById('training-add-form').classList.toggle('open'); this.style.display='none';">
						<span class="plus">+</span> Add training
					</button>
					<form id="training-add-form" class="cert-add-form" method="post" action="/psrsearch/admin/trainings/create">
						<input type="hidden" name="<?= $token ?>" value="1">
						<label>Short name <small>(used in the URL)</small>
							<input type="text" name="name" placeholder="e.g. rfi-hunt" required>
						</label>
						<label>Title
							<input type="text" name="title" placeholder="e.g. RFI Hunt">
						</label>
						<label>Description
							<input type="text" name="description" placeholder="One line shown on the card">
						</label>
						<label>Credential role <small>(psc role granted on completion; optional)</small>
							<input type="text" name="credential_role" placeholder="e.g. psc-rfi-hunter">
						</label>
						<label>Plots per attempt
							<input type="number" name="set_size" value="10" min="1" step="1">
						</label>
						<label>Pass threshold <small>(percent to pass a level)</small>
							<input type="number" name="pass_threshold" value="80" min="1" max="100" step="1">
						</label>
						<button type="submit" class="cadmin-btn">Create training</button>
					</form>
				</div>
			</div>

		</section>
	</div>
</div>
