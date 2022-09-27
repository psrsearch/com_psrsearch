<?php
use \Components\Psrsearch\Helpers;

$this->js("jquery.magnific-popup.min.js")->js("d3.v7.min.js")->js("d3fc.js")->js("mousetrap.min.js")->js("psrplots.js")->js("plots_view.js");
$this->css('magnific-popup.css')->css();

?>

<?php Helpers\Html::psrsearch_navbar('plots'); ?>

<div class="contentpane" id="grade-spp-view">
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
				<td title="Modified Julian Day (MJD) is the day on which the data were observed, using a date convention commonly used by astronomers. The MJD is the number of days that have passed since midnight on November 17, 1858.">MJD</td>
					<td id="mjd"></td>
				</tr>
			</table>
			</div>
			<div><table class="t-meta">
				<tr>
					<td>Date</td>
					<td id="odate"></td>
				</tr>
				<tr>
					<td>N samples</td>
					<td id="nsample"></td>
				</tr>
				<tr>
					<td>Sampling time</td>
					<td id="tsample"></td>
				</tr>
				<tr>
					<td>Freq(ctr)</td>
					<td id="cfreq"></td>
				</tr>
			</table></div>

			<div><table class="t-meta">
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

		<form id="grade" method="POST">

			<section id="plots" class="flex light">

				<div class="chart column" id="snr_histo-plot">
					<div id='chart5'></div>
					<div class="flex grades row center">

						<div class="grade-option" id="b-notapulsar1">
							<input type="radio" name="plot1" value="1" id="r-notapulsar1" class="input-hidden mousetrap" />
							<label for="r-notapulsar1">
								<div class="column align-center">
									<div class="grade-icon" id="notapulsar1"></div>
									<div class="grade-label"><span class="underline">N</span>ot</div>
								</div>
							</label>
						</div>

						<div class="grade-option" id="b-maybeapulsar1">
							<input type="radio" name="plot1" value="2" id="r-maybeapulsar1" class="input-hidden mousetrap" />
							<label for="r-maybeapulsar1">
								<div class="column align-center">
									<div class="grade-icon" id="maybeapulsar1"></div>
									<div class="grade-label"><span class="underline">M</span>aybe</div>
								</div>
							</label>
						</div>

						<div class="grade-option" id="b-isapulsar1">
							<input type="radio" name="plot1" value="3" id="r-isapulsar1" class="input-hidden mousetrap" />
							<label for="r-isapulsar1">
								<div class="column align-center">
									<div class="grade-icon" id="isapulsar1"></div>
									<div class="grade-label"><span class="underline">P</span>ulsar</div>
								</div>
							</label>
						</div>

				</div>
			
			</div>

			<div class="chart column" id="dm_histo-plot">
				<div id='chart6'></div>
				<div class="flex grades row center">

					<div class="grade-option" id="b-notapulsar2">
						<input type="radio" name="plot2" value="1" id="r-notapulsar2" class="input-hidden mousetrap" />
						<label for="r-notapulsar2">
							<div class="column align-center">
								<div class="grade-icon" id="notapulsar2"></div>
								<div class="grade-label"><span class="underline">N</span>ot</div>
							</div>
						</label>
					</div>

					<div class="grade-option" id="b-maybeapulsar2">
						<input type="radio" name="plot2" value="2" id="r-maybeapulsar2" class="input-hidden mousetrap" />
						<label for="r-maybeapulsar2">
						<div class="column align-center">
								<div class="grade-icon" id="maybeapulsar2"></div>
								<div class="grade-label"><span class="underline">M</span>aybe</div>
							</div>
						</label>
					</div>

					<div class="grade-option" id="b-isapulsar2">
						<input type="radio" name="plot2" value="3" id="r-isapulsar2" class="input-hidden mousetrap" />
						<label for="r-isapulsar2">
							<div class="column align-center">
								<div class="grade-icon" id="isapulsar2"></div>
								<div class="grade-label"><span class="underline">P</span>ulsar</div>
							</div>
						</label>
					</div>

				</div>
			</div>

			<div class="chart column" id="snr_dm-plot">
				<div id='chart7'></div>
				<div class="flex grades row center">

					<div class="grade-option" id="b-notapulsar3">
						<input type="radio" name="plot3" value="1" id="r-notapulsar3" class="input-hidden mousetrap" />
						<label for="r-notapulsar3">
							<div class="column align-center">
								<div class="grade-icon" id="notapulsar3"></div>
								<div class="grade-label"><span class="underline">N</span>ot</div>
							</div>
						</label>
					</div>

					<div class="grade-option" id="b-maybeapulsar3">
						<input type="radio" name="plot3" value="2" id="r-maybeapulsar3" class="input-hidden mousetrap" />
						<label for="r-maybeapulsar3">
						<div class="column align-center">
								<div class="grade-icon" id="maybeapulsar3"></div>
								<div class="grade-label"><span class="underline">M</span>aybe</div>
							</div>
						</label>
					</div>

					<div class="grade-option" id="b-isapulsar3">
						<input type="radio" name="plot3" value="3" id="r-isapulsar3" class="input-hidden mousetrap" />
						<label for="r-isapulsar3">
							<div class="column align-center">
								<div class="grade-icon" id="isapulsar3"></div>
								<div class="grade-label"><span class="underline">P</span>ulsar</div>
							</div>
						</label>
					</div>

				</div>	
			</div>

			<div class="chart column" id="dm_time-plot">
				<div id='chart8'></div>
				<div class="flex grades row center">

					<div class="grade-option" id="b-notapulsar4">
						<input type="radio" name="plot4" value="1" id="r-notapulsar4" class="input-hidden mousetrap" />
						<label for="r-notapulsar4">
							<div class="column align-center">
								<div class="grade-icon" id="notapulsar4"></div>
								<div class="grade-label"><span class="underline">N</span>ot</div>
							</div>
						</label>
					</div>

					<div class="grade-option" id="b-maybeapulsar4">
						<input type="radio" name="plot4" value="2" id="r-maybeapulsar4" class="input-hidden mousetrap" />
						<label for="r-maybeapulsar4">
						<div class="column align-center">
								<div class="grade-icon" id="maybeapulsar4"></div>
								<div class="grade-label"><span class="underline">M</span>aybe</div>
							</div>
						</label>
					</div>

					<div class="grade-option" id="b-isapulsar4">
						<input type="radio" name="plot4" value="3"  id="r-isapulsar4" class="input-hidden mousetrap" />
						<label for="r-isapulsar4">
							<div class="column align-center">
								<div class="grade-icon" id="isapulsar4"></div>
								<div class="grade-label"><span class="underline">P</span>ulsar</div>
							</div>
						</label>
					</div>

				</div>	
			</div>
			
		</section>

		<section class="flex light row nowrap space-between" id="your-grade">

			<div class="flex grades row center" id='plot-type'>

				 <div class="grade-option" id="b-noise">
					<input type="radio" name="plotType" value="1" id="r-noise" class="input-hidden mousetrap" />
                    <label for="r-noise">
						<div class="column align-center">
							<div class="grade-icon" id="yg-noise-button"></div>
							<div class="grade-label">Noise (<span class="underline">z</span>)</div>
						</div>
					</label>
				</div>

				<div class="grade-option" id="b-rfi">
					<input type="radio" name="plotType" value="2" id="r-rfi" class="input-hidden mousetrap" />
                    <label for="r-rfi">
						<div class="column align-center">
							<div class="grade-icon" id="yg-rfi-button"></div>
							<div class="grade-label"><span class="underline">R</span>FI</div>
						</div>
					</label>
				</div>

				<div class="grade-option" id="b-newpulsar">
					<input type="radio" name="plotType" value="3" id="r-newpulsar" class="input-hidden mousetrap" />
                    <label for="r-newpulsar">
						<div class="column align-center">
							<div class="grade-icon" id="yg-newpulsar-button"></div>
							<div class="grade-label">Ne<span class="underline">w</span> pulsar</div>
						</div>
					</label>
				</div>

				<div class="grade-option" id="b-knownpulsar">
					<input type="radio" name="plotType" value="4" id="r-knownpulsar" class="input-hidden mousetrap" />
                    <label for="r-knownpulsar">
						<div class="column align-center">
							<div class="grade-icon" id="yg-isknown-button"></div>
							<div class="grade-label"><span class="underline">K</span>nown pulsar</div>
						</div>
					</label>
				</div>
				
			</div>

			<div class="flex column" id="knownpulsar">
				<div class="column">
					<label for="known">Known pulsar name</label>
				        <textarea id="known" name="known" rows="1" cols="40"></textarea>
				</div>
				<div id="atnf-link"><a href="http://www.atnf.csiro.au/research/pulsar/psrcat/" target="_blank">List of Known Pulsars: ATNF Pulsar Catalog</a></div>
			</div>

			<div class="flex column" id="comments">
				<label for="comment">Comments</label>
				<textarea id="comment" name="comment" rows="2" cols="40"></textarea>
			</div>

			<div class="flex column" id="buttons">
				<button id="submitit" name="action" value="submit"><span class="underline">F</span>inish</button>
				<button id="skip" name="action" value="skip"><span class="underline">S</span>kip</button>
				<button id="previous" name="action" value="previous" hidden></button>
			</div>

			<input id="plot_id" type="hidden" name="plot_id" value="">
		</section>

		</form>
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
