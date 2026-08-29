<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css');

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="content-header">
		<h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('certifications') ?>
	</div>

	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<?php Helpers\Html::cert_admin_navbar('content') ?>

			<div class="cadmin-head">
				<div>
					<h3>Certification content</h3>
					<p class="cadmin-sub">Edit the questions and answer keys for each certification level.</p>
				</div>
				<a class="cadmin-btn" href="/psrsearch/admin/certifications/plot">+ New plot</a>
			</div>

			<div class="cadmin-cards">
				<?php foreach ($this->certifications as $c): ?>
					<a class="cadmin-card" href="/psrsearch/admin/certifications/level/<?= (int) $c['id'] ?>">
						<div class="lvl">Level <?= (int) $c['cert_type'] ?> &middot; <?= htmlspecialchars($c['cert_name']) ?></div>
						<h4><?= htmlspecialchars($c['cert_title']) ?></h4>
						<p><?= htmlspecialchars(mb_strimwidth((string) $c['cert_description'], 0, 90, '…')) ?></p>
						<div class="count"><?= (int) $c['plot_count'] ?> <span>plots</span></div>
					</a>
				<?php endforeach ?>
			</div>

		</section>
	</div>
</div>
