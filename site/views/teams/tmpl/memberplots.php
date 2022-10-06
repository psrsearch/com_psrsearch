<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('teams_view.js');

?>

<?php Helpers\Html::psrsearch_navbar('team'); ?>

<div class="contentpane">

	<header id="content-header">
		<h2>Team: <u><?= $this->team_name ?></u> - <?= $this->firstname ?> <?= $this->lastname ?></h2>

		<div id="content-header-extra">
				<p>
						<a class="icon-add add btn" title="View Team" href="/psrsearch/teams/<?= $this->team_id ?>">View Team</a>
				</p>
		</div>
	</header>

    <div class="contentpaneopen">

	    <section class="flex light column first last">
      	    <div class="row space-between">
			  <?php Helpers\Html::teammember_activity_navbar($this->menuitem, $this->team_id, $this->member_id) ?>
	        </div>

			<div class="divider"></div>

			<table id='member_plot_list' class="display">
				<thead>
					<tr>
						<th>ID</th>
						<th>Member</th>
						<th>Graded</th>
						<th>RA</th>
						<th>DEC</th>
						<th>MJD</th>
						<th title="Period (ms)">Period</th>
						<th title="Dispersion Measure (pcc)">DM</th>
						<th>X<sup>2</sup></th>
						<th>P1</th>
						<th>P2</th>
						<th>P3</th>
						<th>P4</th>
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
