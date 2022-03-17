<?php
use \Components\Psrsearch\Helpers;

$this->js("jquery.magnific-popup.min.js")->js("d3.v7.min.js")->js("d3fc.js")->js("mousetrap.min.js")->js("psrplots.js")->js("plots_view.js");
$this->css('magnific-popup.css')->css();

?>

<?php Helpers\Html::psrsearch_navbar('plots'); ?>

<div class="contentpane" id="grade-view">
        <div class="content-header sr-only">
                <h2 class="sr-only">Plots</h2>
        </div>

        <div class="contentpaneopen">

		<section id="meta" class="flex light first wrap space-around">
			<div><table class="t-meta">
				<tr>
					<td title="The telescope is the instrument used to to record data during an observation.">Telescope</td>
					<td id="telescope"></td>
				</tr>
				<tr>
					<td title="Right Acension (RA) is one of two coordinates which indicate where an object in space is located on the
celestial sphere. RA represents the longitude of the celestial sphere, ranges from 0 to 360 degrees, and is usually written in hours, minutes and seconds.">RA</td>
					<td id="ra"></td>
				</tr>
				<tr>
					<td title="Declination (Dec) .indicates where an object in space is located on the celestial sphere. Dec represents the latitude of the celestial sphere, ranges from -90 to +90 degrees, and is usually written in degrees, minutes and seconds.">DEC</td>
					<td id="dec"></td>
				</tr>	
				<tr>
				<td>Date</td>
					<td id="odate"></td>
				</tr>
			</table>
			</div>
			<div><table class="t-meta">
				<tr>
					<td title="Modified Julian Day (MJD) is the day on which the data were observed, using a date convention commonly used by astronomers. The MJD is the number of days that have passed since midnight on November 17, 1858.">MJD</td>
					<td id="mjd"></td>
				</tr>
				<tr>
					<td>PEACE Score</td>
					<td id="score"></td>
				</tr>
				<tr>
					<td title="The Dispersion Measure (or DM) represents the integrated column density of free electrons between an object in space and the telescope. It is measured from the time delay between the lowest and highest frequency channels.">DM</td>
					<td id="dm"></td>
				</tr>
				<tr>
					<td title="The period is the inverse of the candidate frequency detected in the spectral analysis. For a pulsar, it should correspond to the amount of time it takes for one full rotation.">Period</td>
					<td id="period"></td>
				</tr>
			</table></div>

			<div><table class="t-meta">
				<tr>
       				<td title="Pdot is the period derivative which is the rate of change of the period over time.">Pdot</td>
					<td id="pdot"></td>
				</tr>
				<tr>
       				<td title="Chi-squared is a statistic denoting the significance of the pulse profile. Higher chi-squared values indicate that the profile is less consistent with noise and more likely to be a real signal.">ChiSquared</td>
					<td id="chi2"></td>
				</tr>
				<tr>
       				<td title="Sigma represents the significance of the profile's chi-squared values. Higher values of sigma correspond to profiles that are less consistent with noise.">Sigma</td>
					<td id="sigma"></td>
				</tr>
				<tr>
				    <td>ID</td>
					<td id='plotid'>PlotID</td>
				</tr>
                                <?php if ($this->prepfold): ?>
                                <tr>
                                    <td>Prepfold</td>
                                        <td id='prepfold'><a class='prepfold-popup' href="/psrsearch/plots/prepfold/<?= $this->plot_id ?>">PREPFOLD</a></td>
                                </tr>
                                <?php endif ?>

			</table></div>

			<div><table>
				<tr>
					<td><a href="https://pulsar.cgca-hub.org/compute">Galactic Dispersion Model</td>
				</tr>
				<tr>
					<td id="gdm"></td>
				</tr>
			</table></div>
			<div><table>
				<tr>
					<td><a href="https://pulsar.cgca-hub.org/search">Pulsar Survey Scraper</a></td>
				</tr>
				<tr>
					<td id="pss"></td>
				</tr>
			</table></div>

		</section>

		<section id="plots" class="flex light wrap space-between">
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


$('.prepfold-popup').magnificPopup({
  type: 'image'
  // other options
});

function getDataFromElementById(id, extract = false, json = false) {
    var element = document.getElementById(id);
    if (element == null) return null;
    var string = element.textContent || element.innerText; // fallback for IE ≤ 8
    if (string == "") return "";
    data = JSON.parse(string);
    if (extract) { element.innerHTML = ''; }
    if (json) { data.data = JSON.parse(data.data); }
    return(data)
}

data = getDataFromElementById('plot-data', extract = true, json = true);

update_page(data.data);

</script>
