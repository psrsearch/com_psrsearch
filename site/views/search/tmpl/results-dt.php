<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('search_view.js');

$surveys = array();

foreach($this->surveys as $survey)
{
	$surveys[] = $survey['alias'];
    $survey_ids[] = $survey['survey_id'];
}

$surveys = implode(', ', $surveys);

foreach ($this->search as $key => $value) {
    $searchfields[$key] = $value;
}

?>
<div class="contentpane">
    <div class="content-header">
		<h2>Search Results</h2>
		<div id="content-header-extra">
				<p>
				<a class="icon-add add btn" title="New Search" href="/psrsearch/search">New Search</a>
				<a class="icon-add add btn" title="Grade Search Results" href="/psrsearch/plots/grade/search">Analyze Search Results</a>
				</p>
		</div>

    </div>
    <div class="contentpaneopen">
	    <section id='section1' class="flex light column first">
			<table id='table1' class="display">
				<caption></caption>
			</table>
		</section>
	    <section id='section2' class="flex light column last">
			<table id='table2' class="display">
				<caption></caption>
			</table>
		</section>
	</div>
</div>
<script type="application/json" id="searchfields"><?= json_encode($searchfields, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
