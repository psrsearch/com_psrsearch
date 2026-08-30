<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

$token   = Session::getFormToken();
$base    = '/psrsearch/admin/schools';
$q       = (string) $this->q;
$page    = (int) $this->page;
$pages   = (int) $this->pages;
$total   = (int) $this->total;
$perPage = (int) $this->per_page;
$first   = $total ? (($page - 1) * $perPage + 1) : 0;
$last    = min($page * $perPage, $total);

$pageUrl = function ($n) use ($base, $q) {
	return $base . '?page=' . $n . ($q !== '' ? '&q=' . rawurlencode($q) : '');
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
					<div class="cadmin-filter">
						<input type="search" id="school-filter" class="cadmin-search" placeholder="Filter schools…"
							value="<?= htmlspecialchars($q) ?>" autocomplete="off" spellcheck="false">
					</div>
					<button type="button" class="cadmin-btn" onclick="document.getElementById('school-add').classList.toggle('open');">+ Add school</button>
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
								<th class="col-name">School</th>
								<th class="col-num">Members</th>
								<th class="col-teams">Teams</th>
								<th class="col-addr">Address</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$PREVIEW = 3; // team names to show inline before "+N more"
							foreach ($this->schools as $s):
								$sid  = (int) $s['school_id'];
								$mc   = (int) $s['member_count'];
								$tc   = (int) $s['team_count'];
								$names = array_filter(array_map('trim', explode("\n", (string) $s['team_names'])), 'strlen');
							?>
								<tr>
									<td class="col-name"><a href="<?= $base ?>/<?= $sid ?>"><?= htmlspecialchars($s['schoolname']) ?></a></td>
									<td class="col-num">
										<?php if ($mc): ?><a href="<?= $base ?>/<?= $sid ?>#members"><?= $mc ?></a><?php else: ?><span class="cadmin-muted">0</span><?php endif ?>
									</td>
									<td class="col-teams">
										<?php if (!$tc): ?>
											<span class="cadmin-muted">0</span>
										<?php else: ?>
											<a class="cadmin-teamlink" href="<?= $base ?>/<?= $sid ?>#teams" title="<?= htmlspecialchars(implode(', ', $names)) ?>">
												<?php foreach (array_slice($names, 0, $PREVIEW) as $tn): ?>
													<span class="cadmin-pill"><?= htmlspecialchars($tn) ?></span>
												<?php endforeach ?>
												<?php if ($tc > $PREVIEW): ?><span class="cadmin-pill more">+<?= $tc - $PREVIEW ?> more</span><?php endif ?>
											</a>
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
	var inp = document.getElementById('school-filter');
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
