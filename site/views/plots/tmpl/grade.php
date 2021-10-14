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
				<div class="row bottom-border">
					<div class="grade-option" id="b-notapulsar1">
						<div class="grade-icon" id="notapulsar1"></div>
						<div>Not a pulsar</div>
					</div>
					<div class="grade-option" id="b-maybeapulsar1">
						<div class="grade-icon" id="maybeapulsar1"></div>
						<div>Maybe</div>
					</div>
					<div class="grade-option" id="b-isapulsar1">
						<div class="grade-icon" id="isapulsar1"></div>
						<div>Pulsar</div>
					</div>
				</div>	
			</div>	
			<div class="column">
				<div id='chart2'></div>
				<div class="row bottom-border">
					<div class="grade-option" id='b-notapulsar2'>
						<div class="grade-icon" id="notapulsar2"></div>
						<div>Not a pulsar</div>
					</div>
					<div class="grade-option" id='b-maybeapulsar2'>
						<div class="grade-icon" id="maybeapulsar2"></div>
						<div>Maybe</div>
					</div>
					<div class="grade-option" id='b-isapulsar2'>
						<div class="grade-icon" id="isapulsar2"></div>
						<div>Pulsar</div>
					</div>
				</div>
			</div>
			<div class="column">
				<div id='chart3'></div>
				<div class="row bottom-border">
					<div class="grade-option" id="b-notapulsar3">
						<div class="grade-icon" id="notapulsar3"></div>
						<div>Not a pulsar</div>
					</div>
					<div class="grade-option" id="b-maybeapulsar3">
						<div class="grade-icon" id="maybeapulsar3"></div>
						<div>Maybe</div>
					</div>
					<div class="grade-option" id="b-isapulsar3">
						<div class="grade-icon" id="isapulsar3"></div>
						<div>Pulsar</div>
					</div>
				</div>
			</div>
			<div class="column">
				<div id='chart4'></div>
				<div class="row bottom-border">
					<div class="grade-option" id="b-notapulsar4">
						<div class="grade-icon" id="notapulsar4"></div>
						<div>Not a pulsar</div>
					</div>
					<div class="grade-option" id="b-maybeapulsar4">
						<div class="grade-icon" id="maybeapulsar4"></div>
						<div>Maybe</div>
					</div>
					<div class="grade-option" id="b-isapulsar4">
						<div class="grade-icon" id="isapulsar4"></div>
						<div>Pulsar</div>
					</div>
				</div>
			</div>
		</section>

		<section class="flex light column" id="your-grade">
			<div class="flex row space-between">
			<h3>Your grade</h3>
			<div class="button" id="skip"><b>Skip</b></div>
			</div>
			<div class="divider"></div>
			<div class="row bottom-border" id='plot-grades'>
				 <div class="grade-option" id="b-noise">
					<div class="grade-icon" id="yg-noise-button"></div>
					<div>Noise</div>
				</div>
				<div class="grade-option" id="b-rfi">
					<div class="grade-icon" id="yg-rfi-button"></div>
					<div>RFI</div>
				</div>
				<div class="grade-option" id="b-maybea">
					<div class="grade-icon" id="yg-maybea-button"></div>
					<div>Maybe</div>
				</div>
				<div class="grade-option" id="b-isa">
					<div class="grade-icon" id="yg-pulsar-button"></div>
					<div>Pulsar</div>
				</div>
			</div>
			<div class="dark column hidden" id="ispulsar">
				<div class="row center">
					<div class="grade-option" id="yg-p-b-isknown">
						<div class="grade-icon" id="yg-isknown-button"></div>
						<div>Known pulsar</div>
					</div>
					<div class="grade-option" id="yg-p-b-newpulsar">
						<div class="grade-icon" id="yg-newpulsar-button"></div>
						<div>New pulsar</div>
					</div>
				</div>
				<div class="divider"></div>
				<div class="column" id="yg-ispulsar-known-container">
					<div class="column">
						<label for="known">Known pulsar name</label>
					        <textarea id="known" name="known" rows="1" cols="50"></textarea>
					</div>
					<div id="atnf-link"><a href="http://www.atnf.csiro.au/research/pulsar/psrcat/" target="_blank">List of Known Pulsars: ATNF Pulsar Catalog</a></div>
				</div>
			</div>
			<div class="column" id="comment-area">
				<label for="comment">Comments</label>
				<textarea id="comment" name="comment" rows="4"></textarea>
			</div>
		</section>

		<section class="flex dark last">
			<div class="button" onclick="fetch_plotdata(1292910)"><b>Submit grading</b></div>
		</section>

	</div>
</div>


<script>

data = <?php echo $this->data; ?>

console.log(data['id']);

update_page(data);

</script>
