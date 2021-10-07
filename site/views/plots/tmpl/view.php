<?php
use \Components\Psrsearch\Helpers;

$this->js("d3.min.js")->js("psrplots.js")->js("plots_view.js");
$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('plots'); ?>

<div class="contentpane">
        <div class="content-header sr-only">
                <h2 class="sr-only">Plots</h2>
        </div>

        <div class="contentpaneopen">

		<section class="flex light first">
			<div class="column3">
       				<div class='row'><div class='key'>Telescope</div><div class='value' id="telescope"></div></div>
       				<div class='row'><div class='key'>RA</div><div class='value' id="ra"></div></div>
	       			<div class='row'><div class='key'>DEC</div><div class='value' id="dec"></div></div>
       				<div class='row'><div class='key'>Date of observation</div><div class='value' id="odate"></div></div>
       				<div class='row'><div class='key'>MJD</div><div class='value' id="mjd"></div></div>
			</div>
			<div class="column3">
       				<div class='row'><div class='key'>DM</div><div class='value' id="dm"></div></div>
	       			<div class='row'><div class='key'>Period</div><div class='value' id="period"></div></div>
       				<div class='row'><div class='key'>Pdot</div><div class='value' id="pdot"></div></div>
       				<div class='row'><div class='key'>Chi-squared</div><div class='value' id="chi2"></div></div>
       				<div class='row'><div class='key'>Sigma</div><div class='value' id="sigma"></div></div>
				<div class="row"><div class='key'>PEACE Score</div><div class='value' id="score"></div></div>
			</div>
			<div class="column3">
				<div class="row"><a href="https://pulsar.cgca-hub.org/compute">Galactic Dispersion Model</a></div>
				<div class="row" id="gdm"></div>
				<div class="row">&nbsp;</div>
				<div class="row"><a href="https://pulsar.cgca-hub.org/search">Pulsar Survey Scraper</a></div>
				<div class="row" id="pss"></div>
			</div>
		</section>

		<section class="flex space-around" id='plots-links'>
			<div><a href="/forum">Post question to a forum</a></div>
			<div><a href="https://www.atnf.csiro.au/research/pulsar/psrcat/">ATNF Pulsar Catalog</a></div>
		</section>

		<section class="flex light wrap space-around">
			<div class="column">
				<div id='chart1'></div>
			</div>	
			<div class="column">
				<div id='chart2'></div>
			</div>
			<div class="column">
				<div id='chart3'></div>
			</div>
			<div class="column">
				<div id='chart4'></div>
			</div>
		</section>

	</div>
</div>


<script>

data = <?php echo $this->data; ?>

update_page(data);

</script>
