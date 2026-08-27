<?php
use \Components\Psrsearch\Helpers;

$this->js("jquery.magnific-popup.min.js")->js("d3.v7.min.js")->js("d3fc.js")->js("mousetrap.min.js")->js("psrplots.js")->js("plots_view.js")->js('json_parseMore.js');
$this->css('magnific-popup.css')->css();

?>
<meta name="hz-form-token" content="<?php echo Session::getFormToken(); ?>">
<meta name="hz-form-token-value" content="1">


<?php Helpers\Html::psrsearch_navbar('plots'); ?>

<div class="contentpane" id="prepfold-view">
    <div class="content-header sr-only">
        <h2 class="sr-only">Plots</h2>
    </div>

    <div class="contentpaneopen">
	<?php if ($this->message): ?>
		<section>
			<div class="warning"><?= $this->message ?></div>
		</section>
	<?php endif; ?>
		<section id="meta" class="flex light first wrap space-around">
			<div>
				<table class="t-meta">
					<tr title="Survey">
						<td>Survey</td>
						<td id="survey"><?= $this->survey['alias']?></td>
					</tr>
					<tr title="The telescope is the instrument used to to record data during an observation.">
						<td>Telescope</td>
						<td id="telescope"></td>
					</tr>
					<tr title="Right Acension (RA) is one of two coordinates which indicate where an object in space is located on the celestial sphere. RA represents the longitude of the celestial sphere, ranges from 0 to 360 degrees, and is usually written in hours, minutes and seconds.">
						<td >RA</td>
						<td id="ra"></td>
					</tr>
					<tr title="Declination (Dec) .indicates where an object in space is located on the celestial sphere. Dec represents the latitude of the celestial sphere, ranges from -90 to +90 degrees, and is usually written in degrees, minutes and seconds.">
						<td>DEC</td>
						<td id="dec"></td>
					</tr>	
					<tr>
					<tr title="Post a discussion topic in the survey forum about this candidate plot">
						<td>Discuss</td>
						<td id='discuss'><form method="POST" action="/psrsearch/plots/post/<?= $this->plot_id ?>" target="psrpost" style="display:inline" onClick="event.stopPropagation();" onSubmit="window.open('','psrpost','popup');"><?php echo Html::input('token'); ?><button type="submit">Post</button></form></td>
					</tr>
				</table>
			</div>

			<div>
				<table class="t-meta">
					<tr title="Modified Julian Day (MJD) is the day on which the data were observed, using a date convention commonly used by astronomers. The MJD is the number of days that have passed since midnight on November 17, 1858.">
						<td>MJD</td>
						<td id="mjd"></td>
					</tr>
					<td>Date</td>
						<td id="odate"></td>
					</tr>
					<tr title="The Dispersion Measure (or DM) represents the integrated column density of free electrons between an object in space and the telescope. It is measured from the time delay between the lowest and highest frequency channels.">
						<td>DM</td>
						<td id="dm"></td>
					</tr>
					<tr title="The period is the inverse of the candidate frequency detected in the spectral analysis. For a pulsar, it should correspond to the amount of time it takes for one full rotation.">
						<td>Period</td>
						<td id="period"></td>
					</tr>
					<?php if ($this->json): ?>
					<tr>
						<td>Data</td>
						<td id='json'><a href="/psrsearch/plots/json/<?= $this->plot_id ?>" onClick="event.preventDefault(); event.stopPropagation(); window.open('/psrsearch/plots/json/<?= $this->plot_id ?>','top','popup');">JSON</a> | 
						<a href="https://hub.pulsars.nanograv.org/services/nbtemplate/?filename=viewplot_prep-<?= $this->plot_id ?>.ipynb&p.plot_id=<?= $this->plot_id ?>&template=view_prep.ipynb" target="_blank">Plot</a> | <a href="https://hub.pulsars.nanograv.org/services/nbtemplate/?filename=viewplot_prep-<?= $this->plot_id ?>.ipynb&p.plot_id=<?= $this->plot_id ?>&template=Pulsar_Data_Sonification.ipynb" target="_blank">Listen</a>
					</tr>
					<?php endif ?>
				</table>
			</div>

			<div>
				<table class="t-meta">
					<tr title="Pdot is the period derivative which is the rate of change of the period over time.">
						<td>Pdot</td>
						<td id="pdot"></td>
					</tr>
					<tr title="Chi-squared is a statistic denoting the significance of the pulse profile. Higher chi-squared values indicate that the profile is less consistent with noise and more likely to be a real signal.">
						<td>χ<sup>2</sup><sub>red</sub></td>
						<td id="chi2"></td>
					</tr>
					<tr title="Sigma represents the significance of the profile's chi-squared values. Higher values of sigma correspond to profiles that are less consistent with noise.">
						<td>P(Noise)</td>
						<td id="sigma"></td>
					</tr>
					<tr>
						<td>PEACE Score</td>
						<td id="score"></td>
					</tr>
					<?php if ($this->prepfold): ?>
					<tr>
						<td>PRESTO</td>
							<td id='prepfold'><a class='prepfold-popup' href="/psrsearch/plots/presto/<?= $this->plot_id ?>">Prepfold</a></td>
					</tr>
					<?php endif ?>
				</table>
			</div>

			<div>
				<table>
					<tr>
						<td><a target="_blank" href="https://pulsar.cgca-hub.org/compute">Galactic Dispersion Model</td>
					</tr>
					<tr>
						<td id="gdm"></td>
					</tr>
				</table>
			</div>

			<div>
				<table>
					<tr>
						<td><a target="_blank" href="https://pulsar.cgca-hub.org/search">Pulsar Survey Scraper</a></td>
					</tr>
					<tr>
						<td id="pss"></td>
					</tr>
				</table>
			</div>

		</section>

		<form id="f-<?=$this->mode?>" method="POST">

			<?php if ($this->data->data == null): ?>

			<section id="nodata" class="flex light space-around"?>
				<p>The data for this plot is missing</p>
			</section>

			<?php else: ?>

			<div class="row space-between">

				<?php if ($this->mode != 'view' && $this->isexpert): ?>
				<div class="row">
					<input type="checkbox" name="switch" value="1" id="switch" class="switch" <?php if ($this->expertmode):?> checked <?php endif ?>/>
					<label for="switch" class="l-switch">Toggle</label>
					<div class="row" id="grading-normal-mode">Normal</div>
					<div class="row" id="grading-expert-mode">Expert</div>
				</div>
				<?php endif; ?>
				<?php if ($this->mode == 'view'): ?>
				<div class="row">
					<a href='/psrsearch/plots/grade/plot/<?= $this->plot_id?><?= empty($this->return) ? "" : "?return=" . $this->return?>  '>Grade</a>
				</div>
				<?php endif; ?>

					<div id='input-file' class="flex row center"></div>
			</div>

			<section id="plots" class="flex light space-around" data-expert="<?= empty($this->expertmode) ? "" : $this->expertmode ?>">

				<div class="chart column" id="plot1-plot">
					<div id='chart1'></div>

					<?php if ($this->mode == 'grade'): ?>
					<div class="flex grades row center" id="grade1">

						<div class="grade-option" id="b-notapulsar1">
							<input type="checkbox" name="plot1" value="1" id="r-notapulsar1" class="input-hidden mousetrap" tabindex="0" <?= $this->plot1 == 1 ? 'checked' : '' ?>/>
							<label for="r-notapulsar1">
								<div class="column align-center">
									<div class="grade-icon" id="notapulsar1"></div>
									<div class="grade-label"><span class="underline">N</span>ot</div>
								</div>
							</label>
						</div>

						<div class="grade-option" id="b-maybeapulsar1">
							<input type="checkbox" name="plot1" value="2" id="r-maybeapulsar1" class="input-hidden mousetrap" tabindex="0" <?= $this->plot1 == 2 ? 'checked' : '' ?> />
							<label for="r-maybeapulsar1">
								<div class="column align-center">
									<div class="grade-icon" id="maybeapulsar1"></div>
									<div class="grade-label"><span class="underline">M</span>aybe</div>
								</div>
							</label>
						</div>

						<div class="grade-option" id="b-isapulsar1">
							<input type="checkbox" name="plot1" value="3" id="r-isapulsar1" class="input-hidden mousetrap" tabindex="0" <?= $this->plot1 == 3 ? 'checked' : '' ?> />
							<label for="r-isapulsar1">
								<div class="column align-center">
									<div class="grade-icon" id="isapulsar1"></div>
									<div class="grade-label"><span class="underline">P</span>ulsar</div>
								</div>
							</label>
						</div>
					</div>
					<?php endif ?>

				</div>
			
				<div class="chart column" id="plot2-plot">
					<div id='chart2'></div>

					<?php if ($this->mode == 'grade'): ?>
					<div class="flex grades row center" id="grade2">

						<div class="grade-option" id="b-notapulsar2">
							<input type="checkbox" name="plot2" value="1" id="r-notapulsar2" class="input-hidden mousetrap" <?= $this->plot2 == 1 ? 'checked' : '' ?> />
							<label for="r-notapulsar2">
								<div class="column align-center">
									<div class="grade-icon" id="notapulsar2"></div>
									<div class="grade-label"><span class="underline">N</span>ot</div>
								</div>
							</label>
						</div>

						<div class="grade-option" id="b-maybeapulsar2">
							<input type="checkbox" name="plot2" value="2" id="r-maybeapulsar2" class="input-hidden mousetrap" <?= $this->plot2 == 2 ? 'checked' : '' ?> />
							<label for="r-maybeapulsar2">
							<div class="column align-center">
									<div class="grade-icon" id="maybeapulsar2"></div>
									<div class="grade-label"><span class="underline">M</span>aybe</div>
								</div>
							</label>
						</div>

						<div class="grade-option" id="b-isapulsar2">
							<input type="checkbox" name="plot2" value="3" id="r-isapulsar2" class="input-hidden mousetrap" <?= $this->plot2 == 3 ? 'checked' : '' ?> />
							<label for="r-isapulsar2">
								<div class="column align-center">
									<div class="grade-icon" id="isapulsar2"></div>
									<div class="grade-label"><span class="underline">P</span>ulsar</div>
								</div>
							</label>
						</div>

					</div>
					<?php endif ?>
				</div>

				<div class="chart column" id="plot3-plot">
					<div id='chart3'></div>

					<?php if ($this->mode == 'grade'): ?>
					<div class="flex grades row center" id="grade3">

						<div class="grade-option" id="b-notapulsar3">
							<input type="checkbox" name="plot3" value="1" id="r-notapulsar3" class="input-hidden mousetrap" <?= $this->plot3 == 1 ? 'checked' : '' ?> />
							<label for="r-notapulsar3">
								<div class="column align-center">
									<div class="grade-icon" id="notapulsar3"></div>
									<div class="grade-label"><span class="underline">N</span>ot</div>
								</div>
							</label>
						</div>

						<div class="grade-option" id="b-maybeapulsar3">
							<input type="checkbox" name="plot3" value="2" id="r-maybeapulsar3" class="input-hidden mousetrap" <?= $this->plot3 == 2 ? 'checked' : '' ?> />
							<label for="r-maybeapulsar3">
							<div class="column align-center">
									<div class="grade-icon" id="maybeapulsar3"></div>
									<div class="grade-label"><span class="underline">M</span>aybe</div>
								</div>
							</label>
						</div>

						<div class="grade-option" id="b-isapulsar3">
							<input type="checkbox" name="plot3" value="3" id="r-isapulsar3" class="input-hidden mousetrap" <?= $this->plot3 == 3 ? 'checked' : '' ?> />
							<label for="r-isapulsar3">
								<div class="column align-center">
									<div class="grade-icon" id="isapulsar3"></div>
									<div class="grade-label"><span class="underline">P</span>ulsar</div>
								</div>
							</label>
						</div>

					</div>	
					<?php endif ?>
				</div>

				<div class="chart column" id="plot4-plot">
					<div id='chart4'></div>

					<?php if ($this->mode == 'grade'): ?>
					<div class="flex grades row center" id="grade4">

						<div class="grade-option" id="b-notapulsar4">
							<input type="checkbox" name="plot4" value="1" id="r-notapulsar4" class="input-hidden mousetrap" <?= $this->plot4 == 1 ? 'checked' : '' ?> />
							<label for="r-notapulsar4">
								<div class="column align-center">
									<div class="grade-icon" id="notapulsar4"></div>
									<div class="grade-label"><span class="underline">N</span>ot</div>
								</div>
							</label>
						</div>

						<div class="grade-option" id="b-maybeapulsar4">
							<input type="checkbox" name="plot4" value="2" id="r-maybeapulsar4" class="input-hidden mousetrap" <?= $this->plot4 == 2 ? 'checked' : '' ?> />
							<label for="r-maybeapulsar4">
							<div class="column align-center">
									<div class="grade-icon" id="maybeapulsar4"></div>
									<div class="grade-label"><span class="underline">M</span>aybe</div>
								</div>
							</label>
						</div>

						<div class="grade-option" id="b-isapulsar4">
							<input type="checkbox" name="plot4" value="3"  id="r-isapulsar4" class="input-hidden mousetrap" <?= $this->plot4 == 3 ? 'checked' : '' ?> />
							<label for="r-isapulsar4">
								<div class="column align-center">
									<div class="grade-icon" id="isapulsar4"></div>
									<div class="grade-label"><span class="underline">P</span>ulsar</div>
								</div>
							</label>
						</div>

					</div>	
					<?php endif ?>
				</div>
			</section>
			<?php endif ?>

			<?php if ($this->mode == 'grade'): ?>
			<?php if ($this->data->data !== null): ?>
			<section class="flex light row nowrap space-between" id="your-grade">

				<div class="flex grades row center" id='plot-type'>

					<div class="grade-option" id="b-noise">
						<input type="checkbox" name="plotType" value="1" id="r-noise" class="input-hidden mousetrap" <?= $this->plotType == 1 ? 'checked' : '' ?> />
                    	<label for="r-noise">
							<div class="column align-center">
								<div class="grade-icon" id="yg-noise-button"></div>
								<div class="grade-label">Noise (<span class="underline">z</span>)</div>
							</div>
						</label>
					</div>

					<div class="grade-option" id="b-rfi">
						<input type="checkbox" name="plotType" value="2" id="r-rfi" class="input-hidden mousetrap" <?= $this->plotType == 2 ? 'checked' : '' ?> />
						<label for="r-rfi">
							<div class="column align-center">
								<div class="grade-icon" id="yg-rfi-button"></div>
								<div class="grade-label"><span class="underline">R</span>FI</div>
							</div>
						</label>
					</div>

					<div class="grade-option" id="b-maybe">
						<input type="checkbox" name="plotType" value="5" id="r-maybe" class="input-hidden mousetrap" <?= $this->plotType == 5 ? 'checked' : '' ?> />
						<label for="r-maybe">
							<div class="column align-center">
								<div class="grade-icon" id="yg-maybe-button"></div>
								<div class="grade-label"><span class="underline">M</span>aybe</div>
							</div>
						</label>
					</div>

					<div class="grade-option" id="b-newpulsar">
						<input type="checkbox" name="plotType" value="3" id="r-newpulsar" class="input-hidden mousetrap" <?= $this->plotType == 3 ? 'checked' : '' ?> />
						<label for="r-newpulsar">
							<div class="column align-center">
								<div class="grade-icon" id="yg-newpulsar-button"></div>
								<div class="grade-label">Ne<span class="underline">w</span></div>
							</div>
						</label>
					</div>

					<div class="grade-option" id="b-knownpulsar">
						<input type="checkbox" name="plotType" value="4" id="r-knownpulsar" class="input-hidden mousetrap" <?= $this->plotType == 4 ? 'checked' : '' ?> />
						<label for="r-knownpulsar">
							<div class="column align-center">
								<div class="grade-icon" id="yg-isknown-button"></div>
								<div class="grade-label"><span class="underline">K</span>nown</div>
							</div>
						</label>
					</div>
				
				</div>

				<div class="flex column" id="knownpulsar">
					<div class="column">
						<label for="known">Known pulsar name</label>
							<textarea id="known" name="known" rows="1" cols="40"><?= $this->known ?></textarea>
					</div>
					<div id="atnf-link"><a href="http://www.atnf.csiro.au/research/pulsar/psrcat/" target="_blank">List of Known Pulsars: ATNF Pulsar Catalog</a></div>
				</div>

				<div class="flex column" id="comments">
					<label for="comment">Comments</label>
					<textarea id="comment" name="comment" rows="2" cols="40"><?= $this->comment ?></textarea>
				</div>

				<div class="flex column" id="buttons">
					<div class="flex row" id="buttons2">
						<?php if ($this->showGradeBtn): ?>
						<button id="grade" name="action" value="grade" disabled><span class="underline">F</span>inish</button>
						<?php endif ?>
						<?php if ($this->showUngradeBtn): ?>
						<button id="ungrade" name="action" value="ungrade">Ungrade</button>
						<?php endif ?>
					</div>

					<div class="flex row" id="buttons3">
						<?php if ($this->showPreviousBtn): ?>
						<button id="previous" name="action" value="previous">Prev</button>
						<?php endif ?>
						<?php if ($this->showSkipBtn): ?>
						<button id="skip" name="action" value="skip"><span class="underline">S</span>kip</button>
						<?php endif ?>
						<?php if ($this->showCancelBtn): ?>
						<button id="cancel" name="action" value="cancel"><span class="underline">C</span>ancel</button>
						<?php endif ?>
					</div>
				</div>

				<input id="plot_id" type="hidden" name="plot_id" value="<?=$this->plot_id?>">
			</section>
			<?php endif ?>
			<?php endif ?>
	
			<?php if (($this->mode == 'view' || $this->data->data == null)): ?>
			<section class="flex dark row center" id="view-buttons">
				<button id="previous" name="action" value="previous">Previous [<span class="underline">a</span>]</button>
				<button id="skip" name="action" value="skip">Skip [<span class="underline">d</span>]</button>
			</section>
			<?php endif ?>

			<input type="hidden" name="plot_id" value="<?=$this->plot_id?>">
			<input type="hidden" name="return" value="<?=empty($this->return) ? "" : $this->return?>">

			<?php echo Html::input('token'); ?>
		</form>

		<?php if (0 || (!empty($this->showAggregate) && $this->showAggregate)): ?>
		<section id="aggregate" class="flex light wrap space-around">
			<table>
				<caption>Aggregate Grade</caption>
				<tr>
					<th>Modified</th>
					<th>Avg. Profile</th>
					<th>Avg. Subint</th>
					<th>Avg. Subband</th>
					<th>Avg. DM</th>
					<th>Score</th>
					<th>Consensus Grade</th>
					<th>Count</th>
					<th>Weighted Count</th>
				</tr>
			<?php if (!empty($this->aggregate)) foreach($this->aggregate as $v): ?>
				<tr>
					<td><?=$v->sub_date?></td>
					<td><?=$v->profile?></td>
					<td><?=$v->subints?></td>
					<td><?=$v->subbands?></td>
					<td><?=$v->dmcurve?></td>
					<td><?=$v->score ?></td>
					<td>
						<?=$v->noise ? "Noise" : ""?>
						<?=$v->rfi ? "RFI" : ""?>
						<?=$v->maybe ? "Maybe" : ""?>
						<?=$v->new_pulsar ? "New" : ""?>
						<?=$v->known ? "Known" : ""?>
					</td>
					<td><?=$v->count ?></td>
					<td><?=$v->wcount ?></td>
				</tr>
			<?php endforeach ?>
			</table>
		</section>
		<?php endif; ?>

		<?php if (0 || (!empty($this->showViews) && $this->showViews)): ?>
		<section id="views" class="flex light last wrap space-around">
			<table>
				<caption>Individual Grades</caption>
				<tr>
					<th>Created</th>
					<th>Modified</th>
					<th>Name</th>
					<th>Team</th>
					<th>Profile</th>
					<th>Subband</th>
					<th>Subint</th>
					<th>DM</th>
					<th>Score</th>
					<th>Grade</th>
					<th>Comment</th>
				</tr>

			<?php if (!empty($this->views)) foreach($this->views as $v): ?>
				<tr>
					<td><?=$v->created?></td>
					<td><?=$v->modified?></td>
					<td><a href='/psrsearch/teams/<?=$v->team_id?>/<?=$v->member_id?>'><?=$v->firstname?> <?=$v->lastname?></a></td>
					<td><a href='/psrsearch/teams/<?=$v->team_id?>'><?=$v->team_name?></a></td>
					<td><?=$v->profile?></td>
					<td><?=$v->subbands?></td>
					<td><?=$v->subints?></td>
					<td><?=$v->DM?></td>
					<td><?=$v->profile + $v->subbands + $v->subints + $v->DM ?></td>
					<td>
						<?=$v->noise ? "Noise" : ""?>
						<?=$v->rfi ? "RFI" : ""?>
						<?=$v->maybe ? "Maybe" : ""?>
						<?=$v->new_pulsar ? "New" : ""?>
						<?=$v->known ? "Known<br>" : ""?>
						<?=$v->known ? "(" . $v->known . ")" : ""?>
					</td>
					<td><?=$v->comment?></td>
				</tr>
			<?php endforeach ?>
			</table>
		</section>
		<?php endif ?>

	</div>

</div>

<script type="application/json" id="plot-data"><?= json_encode($this->data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>

<script>


$('.prepfold-popup').magnificPopup({
  type: 'image'
  // other options
});
$('.json-popup').magnificPopup({
  type: 'ajax'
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


$(document).ready(function () {
	console.log("GETTING DATA FROM ELEMENT");
	data = getDataFromElementById('plot-data', extract = true, json = true);
console.log(data);
ele = document.getElementById('switch');

if (ele) {
		ele.addEventListener('click', update_form_elements);
}

if (data.data['meta']) {
	console.log('HAVE DATA INLINE');
	update_page(data.data);

}

async function fetchData() {

	let data = await fetch("/api/psrsearch/plots/<?= $this->plot_id ?>/json");

	// let data = await fetch("/psrsearch/plots/json/<?= $this->plot_id ?>");
	data= await data.json();
	return await data;
}

async function fetchFilteredData() {
	let data = await fetch("/api/psrsearch/plots/<?= $this->plot_id ?>/json");
	data= await data.text();
	return await data;
}

if (!data.data['meta']) {
	fetchFilteredData().then( 
		function(data) {
			data = JSON.parseMore(data);
			update_page(data);
		}
	);
}
});

</script>
