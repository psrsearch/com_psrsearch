<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('dashboard') ?>
        </div>


        <div class="contentpaneopen">

		<section class="flex light column last">
			<div class="row space-between">
				<h3>Dashboard</h3>
			</div>

			<div class="divider"></div>

			<div class="flex column">
				<p>This is the Administrator's Dashboard.</p>
				<p>Content to be determined</p>
			</div>
		</section>

	</div>
</div>

