<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('activity_view.js');

?>

<?php Helpers\Html::psrsearch_navbar('activity'); ?>

<div class="contentpane">

    <div class="content-header">
		<h2>Activity (<?= $this->first_name?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h2>
		<?php Helpers\Html::activity_navbar($this->menuitem, $this->member_id) ?>
    </div>

    <div class="contentpaneopen">

	    <section class="flex light column last">
      	    <div class="row space-between">
           		<h3><?= $this->title ?></h3>
	        </div>

			<div class="divider"></div>

			<table id='plot_list' class="display">
				<thead>
					<tr>
						<th>ID</th>
						<th>Graded</th>
						<th>RA</th>
						<th>DEC</th>
						<th>MJD</th>
						<th>Period (ms)</th>
						<th>DM (pc cm3)</th>
						<th>X2</th>
						<th>Profile</th>
						<th>Subints</th>
						<th>Subbands</th>
						<th>DMcurve</th>
						<th>RFI</th>
						<th>Known</th>
						<th>Comment</th>
					</tr>
				</thead>
			</table>

		</section>

	</div>

</div>

<script type="application/json" id="filters"><?= json_encode($this->filters, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="member_id"><?= json_encode($this->member_id, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="view"><?= json_encode($this->view, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
