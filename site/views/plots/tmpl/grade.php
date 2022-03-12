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

		<form id="grade" method="POST">
		<section class="flex light wrap space-between">
			<div class="chart column" id="profile-plot">
				<div id='chart1'></div>
				<div class="row bottom-border">
					<div class="grade-option grade-selected" id="b-notapulsar1">
						<input type="radio" name="profile" value="1" id="r-notapulsar1" class="input-hidden mousetrap" tabindex="0" />
						<label for="r-notapulsar1">
							<div class="column align-center">
								<div class="grade-icon" id="notapulsar1"></div>
								<p><span class="underline">N</span>ot a pulsar</p>
							</div>
						</label>
					</div>
					<div class="grade-option" id="b-maybeapulsar1">
						<input type="radio" name="profile" value="2" id="r-maybeapulsar1" class="input-hidden mousetrap" tabindex="0" />
						<label for="r-maybeapulsar1">
						<div class="column align-center">
								<div class="grade-icon" id="maybeapulsar1"></div>
								<p><span class="underline">M</span>aybe</p>
							</div>
						</label>
					</div>
					<div class="grade-option" id="b-isapulsar1">
						<input type="radio" name="profile" value="3" id="r-isapulsar1" class="input-hidden mousetrap" tabindex="0" />
						<label for="r-isapulsar1">
							<div class="column align-center">
								<div class="grade-icon" id="isapulsar1"></div>
								<p><span class="underline">P</span>ulsar</p>
							</div>
						</label>
					</div>
				</div>	
			</div>
			<div class="chart column" id="subints-plot">
				<div id='chart2'></div>
				<div class="row bottom-border">
					<div class="grade-option grade-selected" id="b-notapulsar2">
						<input type="radio" name="subints" value="1" id="r-notapulsar2" class="input-hidden mousetrap" />
						<label for="r-notapulsar2">
							<div class="column align-center">
								<div class="grade-icon" id="notapulsar2"></div>
								<p><span class="underline">N</span>ot a pulsar</p>
							</div>
						</label>
					</div>
					<div class="grade-option" id="b-maybeapulsar2">
						<input type="radio" name="subints" value="2" id="r-maybeapulsar2" class="input-hidden mousetrap" />
						<label for="r-maybeapulsar2">
						<div class="column align-center">
								<div class="grade-icon" id="maybeapulsar2"></div>
								<p><span class="underline">M</span>aybe</p>
							</div>
						</label>
					</div>
					<div class="grade-option" id="b-isapulsar2">
						<input type="radio" name="subints" value="3" id="r-isapulsar2" class="input-hidden mousetrap" />
						<label for="r-isapulsar2">
							<div class="column align-center">
								<div class="grade-icon" id="isapulsar2"></div>
								<p><span class="underline">P</span>ulsar</p>
							</div>
						</label>
					</div>
				</div>	
			</div>
			<div class="chart column" id="subbands-plot">
				<div id='chart3'></div>
				<div class="row bottom-border">
					<div class="grade-option grade-selected" id="b-notapulsar3">
						<input type="radio" name="subbands" value="1" id="r-notapulsar3" class="input-hidden mousetrap" />
						<label for="r-notapulsar3">
							<div class="column align-center">
								<div class="grade-icon" id="notapulsar3"></div>
								<p><span class="underline">N</span>ot a pulsar</p>
							</div>
						</label>
					</div>
					<div class="grade-option" id="b-maybeapulsar3">
						<input type="radio" name="subbands" value="2" id="r-maybeapulsar3" class="input-hidden mousetrap" />
						<label for="r-maybeapulsar3">
						<div class="column align-center">
								<div class="grade-icon" id="maybeapulsar3"></div>
								<p><span class="underline">M</span>aybe</p>
							</div>
						</label>
					</div>
					<div class="grade-option" id="b-isapulsar3">
						<input type="radio" name="subbands" value="3" id="r-isapulsar3" class="input-hidden mousetrap" />
						<label for="r-isapulsar3">
							<div class="column align-center">
								<div class="grade-icon" id="isapulsar3"></div>
								<p><span class="underline">P</span>ulsar</p>
							</div>
						</label>
					</div>
				</div>	
			</div>
			<div class="chart column" id="DM-plot">
				<div id='chart4'></div>
				<div class="row bottom-border">
					<div class="grade-option grade-selected" id="b-notapulsar4">
						<input type="radio" name="DM" value="1" id="r-notapulsar4" class="input-hidden mousetrap" />
						<label for="r-notapulsar4">
							<div class="column align-center">
								<div class="grade-icon" id="notapulsar4"></div>
								<p><span class="underline">N</span>ot a pulsar</p>
							</div>
						</label>
					</div>
					<div class="grade-option" id="b-maybeapulsar4">
						<input type="radio" name="DM" value="2" id="r-maybeapulsar4" class="input-hidden mousetrap" />
						<label for="r-maybeapulsar4">
						<div class="column align-center">
								<div class="grade-icon" id="maybeapulsar4"></div>
								<p><span class="underline">M</span>aybe</p>
							</div>
						</label>
					</div>
					<div class="grade-option" id="b-isapulsar4">
						<input type="radio" name="DM" value="3"  id="r-isapulsar4" class="input-hidden mousetrap" />
						<label for="r-isapulsar4">
							<div class="column align-center">
								<div class="grade-icon" id="isapulsar4"></div>
								<p><span class="underline">P</span>ulsar</p>
							</div>
						</label>
					</div>
				</div>	
			</div>
		</section>

		<section class="flex light row space-between" id="your-grade">
			<div class="row bottom-border space-evenly" id='plot-type'>

				 <div class="grade-option" id="b-noise">
					<input type="radio" name="plotType" value="1" id="r-noise" class="input-hidden mousetrap" />
                                        <label for="r-noise">
						<div class="column align-center">
							<div class="grade-icon" id="yg-noise-button"></div>
								<p>Noise (<span class="underline">z</span>)</p>
						</div>
					</label>
				</div>
				<div class="grade-option" id="b-rfi">
					<input type="radio" name="plotType" value="2" id="r-rfi" class="input-hidden mousetrap" />
                                        <label for="r-rfi">
						<div class="column align-center">
							<div class="grade-icon" id="yg-rfi-button"></div>
								<p><span class="underline">R</span>FI</p>
						</div>
					</label>
				</div>
				<div class="grade-option" id="b-newpulsar">
					<input type="radio" name="plotType" value="3" id="r-newpulsar" class="input-hidden mousetrap" />
                                        <label for="r-newpulsar">
						<div class="column align-center">
							<div class="grade-icon" id="yg-newpulsar-button"></div>
								<p>Ne<span class="underline">w</span> pulsar</p>
						</div>
					</label>
				</div>
				<div class="grade-option" id="b-knownpulsar">
					<input type="radio" name="plotType" value="4" id="r-knownpulsar" class="input-hidden mousetrap" />
                                        <label for="r-knownpulsar">
						<div class="column align-center">
							<div class="grade-icon" id="yg-isknown-button"></div>
								<p><span class="underline">K</span>nown pulsar</p>
						</div>
					</label>
				</div>
			</div>
			<div class="column" id="knownpulsar">
				<div class="column">
					<label for="known">Known pulsar name</label>
				        <textarea id="known" name="known" rows="1" cols="40"></textarea>
				</div>
				<div id="atnf-link"><a href="http://www.atnf.csiro.au/research/pulsar/psrcat/" target="_blank">List of Known Pulsars: ATNF Pulsar Catalog</a></div>
			</div>

			<div class="column" id="comments">
				<label for="comment">Comments</label>
				<textarea id="comment" name="comment" rows="2" cols="40"></textarea>
			</div>
		</section>

		<section class="flex row dark last space-between">
			<button id="submitit" name="action" value="submit"><span class="underline">F</span>inish</button>
			<button id="skip" name="action" value="skip"><span class="underline">S</span>kip</button>
			<input id="plot_id" type="hidden" name="id" value="">
		</section>
		</form>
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
