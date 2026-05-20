<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('survey_view.js');

?>

<?php Helpers\Html::psrsearch_navbar('survey'); ?>

<div class="contentpane">

	<header id="content-header">
		<h2>Survey Plots (<?=$this->view?>): <u><?= $this->survey_alias ?></u></h2>

		<div id="content-header-extra">
				<p>
						<?php if ($this->member_id && 0): ?>
						<a class="icon-add add btn" title="View Survey" href="/psrsearch/surveys/<?= $this->survey_alias?>/plots/<?= $this->view ?>">View Survey Plots</a>
						<?php endif ?>
						<a class="icon-add add btn" title="View Survey" href="/psrsearch/surveys/<?= $this->survey_alias?>">View Survey</a>
				</p>
		</div>
	</header>

    <div class="contentpaneopen">

	    <section class="flex light column first last">
      	    <div class="row space-between">
			   <?php Helpers\Html::survey_activity_navbar($this->menuitem, $this->survey_alias) ?>
	        </div>

			<div class="divider"></div>

			<table id='survey_plot_list' class="display">
				<thead>
					<tr>
						<th>ID</th>
						<th>RA</th>
						<th>DEC</th>
						<th>MJD</th>
						<th title="Period (ms)">Period</th>
						<th title="Dispersion Measure (pcc)">DM</th>
						<th>X<sup>2</sup></th>
						<th>Subplot 1</th>
						<th>Subplot 2</th>
						<th>Subplot 3</th>
						<th>Subplot 4</th>
						<th>Subplot Score</th>
						<th>Grade</th>
						<th>Count</th>
					</tr>
				</thead>
			</table>

		</section>

	</div>

</div>

<script type="application/json" id="filters"><?= json_encode($this->filters, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="survey_id"><?= json_encode($this->survey_id, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="survey_alias"><?= json_encode($this->survey_alias, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="member_id"><?= json_encode($this->member_id, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="view"><?= json_encode($this->view, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
