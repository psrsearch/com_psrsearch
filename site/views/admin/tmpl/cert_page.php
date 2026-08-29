<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('admin-modern.css')->css('psrsearch-editor.css');
$this->js('psrsearch-editor.js');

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

				<textarea name="content" id="cert-editor" style="width:100%;min-height:400px"><?php echo htmlspecialchars($this->content); ?></textarea>
				<script>
				(function () {
					function init() {
						var el = document.getElementById('cert-editor');
						if (!el || !window.PsrsearchEditor) { return; }
						window.PsrsearchEditor.create(el, {
							imageUploadUrl: '/psrsearch/admin/certifications/upload-image',
							tokenField: '<?php echo Session::getFormToken(); ?>'
						}).then(function (editor) {
							var form = el.closest('form');
							if (form) {
								// sync editor HTML back to the textarea before submit
								form.addEventListener('submit', function () { el.value = editor.getData(); });
							}
						}).catch(function (e) { console.error(e); });
					}
					if (document.readyState === 'loading') {
						document.addEventListener('DOMContentLoaded', init);
					} else {
						init();
					}
				})();
				</script>

				<div class="actions">
					<button type="submit" class="cadmin-btn">Save page</button>
					<a class="cadmin-btn ghost" href="<?= $backUrl ?>">Cancel</a>
				</div>
			</form>

		</section>
	</div>
</div>
