<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teacher'); ?>

<div class="contentpane">
        <div class="content-header">
		<h2>Teacher (<?= $this->first_name?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h2>
        </div>
        <div class="contentpaneopen">
		<section class="flex light column last">
			<div class="row space-between">
				<h3>Teacher</h3>
	        	</div>

		        <div class="divider"></div>

        		<div class="column">
				<p>Placeholder for any teacher functionality not addressed in dashboard.</p>
				<p>Perhaps this menu is not needed</p>
			</div>
		</section>
	</div>
</div>
