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

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<?php Helpers\Html::cert_admin_header('content') ?>

			<div class="cadmin-head">
				<div>
					<h3>Certification content</h3>
					<p class="cadmin-sub">Edit the questions and answer keys for each certification level.</p>
				</div>
				<div style="display:flex; gap:.5rem; flex-wrap:wrap">
					<a class="cadmin-btn ghost" href="/psrsearch/admin/certifications/page/overview">Edit overview page</a>
					<a class="cadmin-btn" href="/psrsearch/admin/certifications/plot">+ New plot</a>
				</div>
			</div>

			<div class="cadmin-cards">
				<?php foreach ($this->certifications as $c): ?>
					<a class="cadmin-card" href="/psrsearch/admin/certifications/level/<?= (int) $c['id'] ?>">
						<div class="lvl">Level <?= (int) $c['cert_type'] ?> &middot; <?= htmlspecialchars($c['cert_name']) ?></div>
						<h4><?= htmlspecialchars($c['cert_title']) ?></h4>
						<p><?= htmlspecialchars(mb_strimwidth($plain($c['cert_description']), 0, 90, '…')) ?></p>
						<div class="count"><?= (int) $c['plot_count'] ?> <span>plots</span></div>
					</a>
				<?php endforeach ?>
			</div>

		</section>
	</div>
</div>
