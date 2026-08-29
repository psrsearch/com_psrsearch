<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

// Reduce a markdown-authored description to clean plain text for the card blurb.
$plain = function ($md) {
	$d = (string) $md;
	$d = preg_replace('/^\s{0,3}#{1,6}\s*/m', '', $d);       // ATX headings
	$d = preg_replace('/\[([^\]]*)\]\([^)]*\)/', '$1', $d);   // links -> their text
	$d = preg_replace('/(\*\*|__|\*|_|`)/', '', $d);          // emphasis / code marks
	return trim(preg_replace('/\s+/', ' ', $d));
};

$token       = Session::getFormToken();
$reorderable = (bool) $this->reorderable;

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<?php Helpers\Html::cert_admin_header('content') ?>

			<div class="cadmin-head">
				<div>
					<h3>Certification content</h3>
					<p class="cadmin-sub">Edit the questions and answer keys for each certification level. The <strong>Level</strong> shown on a card is the credential it grants — an editable field, not the card's position.</p>
				</div>
				<div style="display:flex; gap:.5rem; flex-wrap:wrap">
					<a class="cadmin-btn ghost" href="/psrsearch/admin/certifications/page/overview">Edit overview page</a>
					<a class="cadmin-btn" href="/psrsearch/admin/certifications/plot">+ New plot</a>
				</div>
			</div>

			<?php if ($reorderable): ?>
				<p class="cadmin-reorder-note ok">Drag the <span class="cadmin-grip">⠿</span> handle to reorder the ladder. Members progress in this order.</p>
			<?php else: ?>
				<p class="cadmin-reorder-note locked">
					<span class="lock">🔒</span> Reordering is locked while the legacy certification app is live (it sequences members by level id, so a reorder would desync the two apps). You can still edit a level's granted number and add new levels above the current top.
				</p>
			<?php endif ?>

			<div class="cadmin-cards" id="cert-ladder" data-reorder="<?= $reorderable ? '1' : '0' ?>">
				<?php foreach ($this->certifications as $c): ?>
					<div class="cadmin-card cert-card<?= $reorderable ? '' : ' locked' ?>" data-id="<?= (int) $c['id'] ?>">
						<div class="cert-card-top">
							<span class="cadmin-grip" title="<?= $reorderable ? 'Drag to reorder' : 'Reordering is locked' ?>">⠿</span>
							<span class="lvl">Level <?= (int) $c['cert_type'] ?> &middot; <?= htmlspecialchars($c['cert_name']) ?></span>
							<?php if (!(int) $c['required']): ?><span class="cert-opt">optional</span><?php endif ?>
						</div>
						<a class="cert-card-body" href="/psrsearch/admin/certifications/level/<?= (int) $c['id'] ?>">
							<h4><?= htmlspecialchars($c['cert_title']) ?></h4>
							<p><?= htmlspecialchars(mb_strimwidth($plain($c['cert_description']), 0, 90, '…')) ?></p>
							<div class="count"><?= (int) $c['plot_count'] ?> <span>plots</span></div>
						</a>

						<form class="cert-meta" method="post" action="/psrsearch/admin/certifications/meta">
							<input type="hidden" name="<?= $token ?>" value="1">
							<input type="hidden" name="cert_id" value="<?= (int) $c['id'] ?>">
							<label>Level
								<input type="number" name="cert_type" value="<?= (int) $c['cert_type'] ?>" min="1" step="1">
							</label>
							<label class="cert-req">
								<input type="checkbox" name="required" value="1" <?= (int) $c['required'] ? 'checked' : '' ?>>
								Required
							</label>
							<button type="submit" class="cadmin-btn ghost sm">Save</button>
						</form>
					</div>
				<?php endforeach ?>

				<div class="cadmin-card cert-add" data-noreorder="1">
					<button type="button" class="cert-add-toggle" onclick="document.getElementById('cert-add-form').classList.toggle('open'); this.style.display='none';">
						<span class="plus">+</span> Add certification
					</button>
					<form id="cert-add-form" class="cert-add-form" method="post" action="/psrsearch/admin/certifications/create">
						<input type="hidden" name="<?= $token ?>" value="1">
						<label>Short name <small>(used in the URL)</small>
							<input type="text" name="cert_name" placeholder="e.g. singlepulse" required>
						</label>
						<label>Title
							<input type="text" name="cert_title" placeholder="e.g. Single Pulse Plots">
						</label>
						<label>Granted level <small>(blank = next above the top)</small>
							<input type="number" name="cert_type" min="1" step="1" placeholder="auto">
						</label>
						<label class="cert-req">
							<input type="checkbox" name="required" value="1" checked>
							Required
						</label>
						<button type="submit" class="cadmin-btn">Create level</button>
					</form>
				</div>
			</div>

		</section>
	</div>
</div>

<?php if ($reorderable): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.3/Sortable.min.js"></script>
<script>
(function () {
	var el = document.getElementById('cert-ladder');
	if (!el || el.getAttribute('data-reorder') !== '1' || typeof Sortable === 'undefined') { return; }
	Sortable.create(el, {
		handle: '.cadmin-grip',
		animation: 150,
		filter: '[data-noreorder]',        // the "add" card never moves
		draggable: '.cert-card',
		onEnd: function () {
			var ids = Array.prototype.map.call(
				el.querySelectorAll('.cert-card'),
				function (c) { return c.getAttribute('data-id'); }
			);
			var body = new FormData();
			body.append('<?= $token ?>', '1');
			ids.forEach(function (id) { body.append('order[]', id); });
			fetch('/psrsearch/admin/certifications/reorder', { method: 'POST', body: body, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (j) { if (!j || !j.ok) { alert((j && j.error && j.error.message) || 'Reorder failed.'); location.reload(); } })
				.catch(function () { alert('Reorder failed.'); location.reload(); });
		}
	});
})();
</script>
<?php endif ?>
