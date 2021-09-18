<?php
use \Components\Psrsearch\Helpers;

$this->js("d3.min.js")->js("psrplots.js");
$this->css();
?>

<style>

.plots-container {
    display: flex;
    flex-wrap: wrap;
    flex-direction: row;
    justify-content: space-around;
    margin-top:50px;
    margin-left:50px;
    margin-right:50px;
    padding:5px;
}

.p-container {
    display: flex;
    flex-direction: column;
    padding: 5px;
    width: 356px;
}

.c-container {
    display: flex;
}

.g-container {
    display: flex;
    flex-direction: row;
    margin-left: 10%;
    margin-top: 5%;
}

.search-information {
    display: flex;
    flex-direction: column;
    background-color: white;
    margin-top:25px;
    margin-left:5%;
    margin-right:5%;
}

.si-title {
    display: flex;
    margin: 10px;
}
.si-divider {
    border-width: 2px;
    border-top-style: solid;
    border-color: #f3f4f8;
}
.si-main {
    display: flex;
    flex-direction: row;
}

.si-meta {
    display: flex;
    flex-direction: column;
    justify-content: start;
    margin-bottom: 25px;
    margin-top: 25px;
    margin-left: 10px;
    width: 33%;
}
.si-ai {
    display: flex;
    width: 33%;
    flex-direction: column;
    margin-top: 10px;
    margin-bottom: 10px;
}
.ai-index {
    font-size: 3em;
    line-height: 1em;
}
.ai-info {
    margin-top: 10px;
}
.si-kv {
    display: flex;
    flex-direction: row;
    margin-left: 10px;
    margin-right: 10px;
    height: fit-content;
}

.si-meta#meta-col-1 .si-key {
    margin-right: 30px;
}

.si-key {
    width: 150px;
    height: fit-content;
}
.si-value {
    width: 100px;
}

.psr-header {
    display: flex;
    flex-direction: row;
    background-color: white;
    padding-top: 10px;
    padding-left: 50px;
    padding-right: 50px;
    padding-bottom: 10px;
}

.psr-info {
   width: 50%;
}

.psr-info b {
   font-size: 200%;
}

.sm-buttons {
    display: flex;
    flex-direction: row;
    justify-content: space-around;
}

.b-forum {
    display: flex;
    border-width: 2px;
}

.b-catalog {
    display: flex;
    border-width: 2px;
}

section#plots {
    visibility: hidden;
}

</style>

<article>

        <?php Helpers\Html::psrsearch_navbar('plots'); ?>

	<section>
		<div><?= $this->error; ?></div>
	</section>

	<section id='plots'>

		<div class="search-information">
			<div class="si-main">
				<div class="si-meta" id="meta-col-1">
            				<div class='si-kv'><div class='si-key'>Telescope</div><div class='si-value' id="telescope"></div></div>
	            			<div class='si-kv'><div class='si-key'>Central frequency</div><div class='si-value' id="centralfreq"></div></div>
        	    			<div class='si-kv'><div class='si-key'>RA</div><div class='si-value' id="ra"></div></div>
            				<div class='si-kv'><div class='si-key'>DEC</div><div class='si-value' id="dec"></div></div>
            				<div class='si-kv'><div class='si-key'>Date of observation</div><div class='si-value' id="odate"></div></div>
            				<div class='si-kv'><div class='si-key'>Observation length</div><div class='si-value' id="olength"></div></div>
				</div>
				<div class="si-meta" id="meta-col-2">
            				<div class='si-kv'><div class='si-key'>MJD</div><div class='si-value' id="mjd"></div></div>
            				<div class='si-kv'><div class='si-key'>Period</div><div class='si-value' id="period"></div></div>
	            			<div class='si-kv'><div class='si-key'>DM</div><div class='si-value' id="dm"></div></div>
        	    			<div class='si-kv'><div class='si-key'>Pdot</div><div class='si-value' id="pdot"></div></div>
            				<div class='si-kv'><div class='si-key'>Chi-squared</div><div class='si-value' id="chi2"></div></div>
				</div>
				<div class="si-meta">
					<div class="ai-index" id="ai-index">AI score:</div>
					<div class="ai-info">This score provides the likelihood of this candidate being a pulsar</div>
					<div class="ai-info"><a href="https://pulsar.cgca-hub.org/compute">Galactic Dispersion Model</a></div>
					<div class="ai-info" id="gdm"></div>
					<div class="ai-info"><a href="https://pulsar.cgca-hub.org/search">Pulsar Survey Scraper</a></div>
					<div class="ai-info" id="pss"></div>
				</div>
			</div>
		</div>

	        <div class="sm-buttons">
			<div class="b-forum"><a href="/forum">Post question to a forum</a></div>
			<div class="b-catalog"><a href="https://www.atnf.csiro.au/research/pulsar/psrcat/">ATNF Pulsar Catalog</a></div>
		</div>

		<div class="plots-container">
			<div class="c-container" id='chart1'></div>
			<div class="c-container" id='chart2'></div>
			<div class="c-container" id='chart3'></div>
			<div class="c-container" id='chart4'></div>
		</div>

        </div>

	</section>

</article>

<script>

plot_id = <?= $this->plot_id ?>;
data = <?= $this->data ?>;

if (data != undefined)  {
     update_page(plot_id, data);
}
//fetch_plotdata(1292911);

function clear_page() {

    document.getElementById('plots').style.visibility = 'hidden';
    document.getElementById('telescope').innerHTML = '';
    document.getElementById('centralfreq').innerHTML = '';
    document.getElementById('ra').innerHTML = '';
    document.getElementById('dec').innerHTML = '';
    document.getElementById('odate').innerHTML = '';
    document.getElementById('olength').innerHTML = '';
    document.getElementById('mjd').innerHTML = '';
    document.getElementById('period').innerHTML = '';
    document.getElementById('dm').innerHTML = '';
    document.getElementById('pdot').innerHTML = '';
    document.getElementById('chi2').innerHTML = '';
    document.getElementById('chart1').innerHTML = '';
    document.getElementById('chart2').innerHTML = '';
    document.getElementById('chart3').innerHTML = '';
    document.getElementById('chart4').innerHTML = '';
}

function update_page(plot_id, data) {
	clear_page();
	psr_meta('meta', data['meta'])
	psr_profile_plot('#chart1', 256,256, data['profile'])
	psr_tvp_plot('#chart2', 256, 256, data['TvP'])
	psr_fvp_plot('#chart3', 256, 256, data['meta']['lowfreq'], data['meta']['highfreq'], data['FvP'])
	psr_dmcurve_plot('#chart4', 256,256, data['DMc'], data['meta']['lowdm'], data['meta']['highdm'])
        document.getElementById('plots').style.visibility = 'visible';
	console.log('plotid = ' + plot_id);
	history.pushState('data', 'My Dumb Data', '/psrsearch/plots/view/' + plot_id);
}

function mjd_to_datetime(mjd) {
    jd  = mjd + 2400000.5
    jdm = jd + 0.5 
    I   = Math.trunc(jdm);
    F   = jdm - I;
    A   = Math.trunc((I - 1867216.25)/36524.25)
    B   = (I > 2299160) ? I + 1 + A - Math.trunc(A / 4.0) : I
    C   = B + 1524
    D   = Math.trunc((C - 122.1) / 365.25)
    E   = Math.trunc(365.25 * D)
    G   = Math.trunc((C - E) / 30.6001)
    dayf = C - E + F - Math.trunc(30.6001 * G)

    month = (G < 13.5) ? G - 1 : G - 13
    year  = (month > 2.5) ? D - 4716 : D - 4715

    day = Math.trunc(dayf)

    hourf =  (dayf - day) * 24.0

    hour = Math.trunc(hourf)

    minutef = (hourf - hour) * 60.0

    minute = Math.trunc(minutef)

    secondsf = (minutef - minute) * 60.0

    return [year, month, day, hour, minute, secondsf]
}


function padLeadingZeros(num, size) {
    var s = num+"";
    while (s.length < size) s = "0" + s;
    return s;
}

function psr_meta(element, meta)
{
    [year, month, day, hour, minute, secondsf] = mjd_to_datetime(meta['MJD']);

    document.getElementById('telescope').innerHTML = meta['telescope'];
    document.getElementById('centralfreq').innerHTML = ((meta['lowfreq'] + meta['highfreq']) / 2.0).toPrecision(6);
    document.getElementById('ra').innerHTML = meta['ra_hms'];
    document.getElementById('dec').innerHTML = meta['dec_dms'];
    document.getElementById('odate').innerHTML = year + "-" + padLeadingZeros(month, 2) + "-" + padLeadingZeros(day, 2)
    document.getElementById('olength').innerHTML = meta['observation_length'].toPrecision(4);

    document.getElementById('mjd').innerHTML = meta['MJD'];
    document.getElementById('period').innerHTML = meta['period'].toPrecision(4);
    document.getElementById('dm').innerHTML = meta['bestdm'].toPrecision(4);
    document.getElementById('pdot').innerHTML = meta['pdot'].toPrecision(4);
    document.getElementById('chi2').innerHTML = meta['chisqr'].toPrecision(4);

    document.getElementById('ai-index').innerHTML = "AI Score: " + meta['peace_score'];

    fetch_gdm(meta['ra_d'], meta['dec_d'], meta['bestdm'], 'ymw16');
    fetch_pss(meta['ra_d'], meta['dec_d'], "5.0", meta['bestdm'], '10.0');
}

</script>
