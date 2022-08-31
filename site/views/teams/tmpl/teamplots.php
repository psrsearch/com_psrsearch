<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('teams_view.js');

?>

<?php Helpers\Html::psrsearch_navbar('team'); ?>

<div class="contentpane">

    <div class="content-header">
		<h2>Team: <?= $this->team_name ?></h2>
		<?php Helpers\Html::team_navbar('plots',$this->team_id) ?>
    </div>

    <div class="contentpaneopen">

	    <section class="flex light column first last">
      	    <div class="row space-between">
			   <h3><?php Helpers\Html::team_activity_navbar($this->menuitem, $this->team_id) ?></h3>
	        </div>

			<div class="divider"></div>

			<table id='plot_list' class="display">
				<thead>
					<tr>
						<th>ID</th>
						<th>Member</th>
						<th>Graded</th>
						<th>RA</th>
						<th>DEC</th>
						<th>MJD</th>
						<th>Period (ms)</th>
						<th>DM (pcc)</th>
						<th>X<sup>2</sup></th>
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
<script type="application/json" id="team_id"><?= json_encode($this->team_id, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="member_id"><?= json_encode($this->member_id, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="view"><?= json_encode($this->view, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
