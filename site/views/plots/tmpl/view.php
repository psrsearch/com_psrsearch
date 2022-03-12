<?php
use \Components\Psrsearch\Helpers;

$this->js("d3.v7.min.js")->js("mousetrap.min.js")->js("psrplots.js")->js("plots_view.js");
$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('plots'); ?>

<div class="contentpane" id="grade-view">
        <div class="content-header sr-only">
                <h2 class="sr-only">Plots</h2>
        </div>

        <div class="contentpaneopen">

		<section class="flex light first">
			<div class="column3">
       				<div class='row' title="The telescope is the instrument used to to record data during an observation."><div class='key'>Telescope</div><div class='value' id="telescope"></div></div>
       				<div class='row' title="Right Acension (RA) is one of two coordinates which indicate where an object in space is located on the
celestial sphere. RA represents the longitude of the celestial sphere, ranges from 0 to 360 degrees, and is usually written in hours, minutes and seconds."><div class='key'>RA</div><div class='value' id="ra"></div></div>
	       			<div class='row' title="Declination (Dec) .indicates where an object in space is located on the celestial sphere. Dec represents the latitude of the celestial sphere, ranges from -90 to +90 degrees, and is usually written in degrees, minutes and seconds."><div class='key'>DEC</div><div class='value' id="dec"></div></div>
       				<div class='row'><div class='key'>Date of observation</div><div class='value' id="odate"></div></div>
       				<div class='row' title="Modified Julian Day (MJD) is the day on which the data were observed, using a date convention commonly used by astronomers. The MJD is the number of days that have passed since midnight on November 17, 1858."><div class='key'>MJD</div><div class='value' id="mjd"></div></div>
				<div class="row"><div class='key'>PEACE Score</div><div class='value' id="score"></div></div>
			</div>
			<div class="column3">
       				<div class='row' title="The Dispersion Measure (or DM) represents the integrated column density of free electrons between an object in space and the telescope. It is measured from the time delay between the lowest and highest frequency channels."><div class='key'>DM</div><div class='value' id="dm"></div></div>
	       			<div class='row' title="The period is the inverse of the candidate frequency detected in the spectral analysis. For a pulsar, it should correspond to the amount of time it takes for one full rotation."><div class='key'>Period</div><div class='value' id="period"></div></div>
       				<div class='row' title="Pdot is the period derivative which is the rate of change of the period over time."><div class='key'>Pdot</div><div class='value' id="pdot"></div></div>
       				<div class='row' title="Chi-squared is a statistic denoting the significance of the pulse profile. Higher chi-squared values indicate that the profile is less consistent with noise and more likely to be a real signal."><div class='key'>Chi-squared</div><div class='value' id="chi2"></div></div>
       				<div class='row' title="Sigma represents the significance of the profile's chi-squared values. Higher values of sigma correspond to profiles that are less consistent with noise."><div class='key'>Sigma</div><div class='value' id="sigma"></div></div>
				    <div class="row"> <div class="key">ID</div><div class='value2' id='plotid'>PlotID</div><div id='copyplotlink' title="Copy plot link to clipboard"></div></div>
			</div>
			<div class="column3">
				<div class="row"><a href="https://pulsar.cgca-hub.org/compute">Galactic Dispersion Model</a></div>
				<div class="row" id="gdm"></div>
				<div class="row">&nbsp;</div>
				<div class="row"><a href="https://pulsar.cgca-hub.org/search">Pulsar Survey Scraper</a></div>
				<div class="row" id="pss"></div>
			</div>
		</section>

		<section class="flex light wrap space-between">
			<div class="chart column" id="profile-plot">
				<div id='chart1'></div>
			</div>
			<div class="chart column" id="subints-plot">
				<div id='chart2'></div>
			</div>
			<div class="chart column" id="subbands-plot">
				<div id='chart3'></div>
			</div>
			<div class="chart column" id="DM-plot">
				<div id='chart4'></div>
			</div>
		</section>

	</div>
</div>

<script type="application/json" id="plot-data"><?= json_encode($this->data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>


<script>
function getDataFromElementById(id, extract = false, json = false) {
    var element = document.getElementById(id);
    if (element == null) return null;
    var string = element.textContent || element.innerText; // fallback for IE ≤ 8
    if (string == "") return "";
    data = JSON.parse(string);
    if (extract) { element.innerHTML = ''; }
    if (json) { data = JSON.parse(data); }
    return(data)
}

data = getDataFromElementById('plot-data', extract = true, json = true);
console.log("data = '" + data + "'");
console.log(data['id']);

update_page(data);

</script>
