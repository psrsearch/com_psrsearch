<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('survey_view.js');

?>

<div class="contentpane">

    <div class="content-header">
		<h2>Survey: <?= $this->survey['survey_name'] ?> (<?= $this->survey['survey_shortname']?>)</h2>
    </div>

    <div class="contentpaneopen">

		<h3>Plots scored as: <?= $this->view ?></h3>

	    <section class="flex light column last">

		<table id='plot_list' class="display">
			<thead>
				<tr>
					<th>ID</th>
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
				</tr>
			</thead>
			<tbody>
			</tbody>
		</table>

		</section>

	</div>

</div>

<script type="application/json" id="view"><?= json_encode($this->view, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="survey_id"><?= json_encode($this->survey['id'], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>