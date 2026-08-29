<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css')->css('certification.css');

$slug    = $this->slug;
$cert    = $this->cert;
$isLevel = (bool) $cert;
$backUrl = $isLevel ? '/psrsearch/admin/certifications/level/' . (int) $cert['id'] : '/psrsearch/admin/certifications';
$title   = $isLevel
	? 'Level ' . (int) $cert['cert_type'] . ' page — ' . htmlspecialchars($cert['cert_title'])
	: 'Overview page';
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="contentpaneopen">
		<section class="flex light column last cadmin">

			<?php Helpers\Html::cert_admin_header('content') ?>

			<div class="cadmin-crumbs">
				<a href="/psrsearch/admin/certifications">Certification content</a>
				<?php if ($isLevel): ?>&rsaquo; <a href="<?= $backUrl ?>">Level <?= (int) $cert['cert_type'] ?></a><?php endif ?>
				&rsaquo; Edit page
			</div>

			<div class="cadmin-head">
				<h3><?= $title ?></h3>
			</div>

			<p class="cadmin-sub">
				This is the page members see<?= $isLevel ? ' for this level' : '' ?>. Embed a video with
				<code>[[Video(https://www.youtube.com/watch?v=…)]]</code>, a Vimeo link, or an uploaded
				file name — YouTube, Vimeo and self-hosted files are all supported.
			</p>

			<form class="cadmin-form" method="post" action="/psrsearch/admin/certifications/page-save" style="max-width:none">
				<?php echo Html::input('token'); ?>
				<input type="hidden" name="slug" value="<?= htmlspecialchars($slug) ?>">

				<?php
				// The updated core ckeditor5 plugin: pass our upload endpoint and
				// the CSRF token so the editor's image-upload button posts here.
				echo \Hubzero\Html\Editor::getInstance('ckeditor5')->display(
					'content', $this->content, '100%', '480', '60', '20', true, 'cert-editor', null, null,
					array(
						'uploadUrl' => '/psrsearch/admin/certifications/upload-image',
						'token'     => Session::getFormToken()
					)
				);
				?>

				<div class="actions">
					<button type="submit" class="cadmin-btn">Save page</button>
					<a class="cadmin-btn ghost" href="<?= $backUrl ?>">Cancel</a>
				</div>
			</form>

		</section>
	</div>
</div>
