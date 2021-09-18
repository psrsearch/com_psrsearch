<?php

$this->js("d3.min.js");
$this->css();
?>

<style>

.psr-section {
    background-color: #f3f4f8;
}

.psr-gp {
    display: flex;
    flex-direction: column;
}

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
    justify-content: space-around;
}

.b-container {
    display: flex;
    flex-direction: column;
    width: 50px;
}

.nota, .maybea, .isa {
    justify-content: center;
    width: 50px;
}

.notal, .maybeal, .isal {
    display: flex;
    justify-content: center;
    text-align: center;
}

.search-information {
    display: flex;
    flex-direction: column;
    background-color: white;
    margin-top:25px;
    margin-left:100px;
    margin-right:100px;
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
    width: 70%;
    flex-wrap: wrap;
    margin-top: 10px;
    margin-bottom: 10px;
}
.si-ai {
    display: flex;
    width: 30%;
    flex-direction: column;
}
.ai-index {
    margin: 10px;
    font-size: 300%;
}
.si-kv {
    display: flex;
    flex-direction: row;
    margin-left: 10px;
    margin-right: 10px;
}
.si-key {
    width: 150px;
}
.si-value {
    width: 100px;
}

.psr-header {
    display: flex;
    flex-direction: row;
    background-color: white;
    padding-top: 20px;
    padding-left: 50px;
    padding-right: 50px;
    padding-bottom: 20px;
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
.skymap-menu {
    display: flex;
    flext-direction: row;
    justify-content: space-around;
}

nav#psr {
    display: flex;
    background-color: #f1f1f1;
}

nav#psr div {
    cursor: pointer;
    flex: auto;
    justify-content: center;
    text-align: center;
    padding: .5em 0;
    font-size: 1.2rem;
    width: 150px;
}

nav#psr div#nav-active {
    background-color: white;
}

nav#psr div:hover {
    font-weight: bold;
}

</style>
<section class="psr-section">
<div class='psr-gp'>

<nav id='psr'>
<div><a href="/psrsearch/dashboard">Dashboard</a></div>
<div id='nav-active'><a href="/psrsearch/skymap">Skymap</a></div>
<div><a href="/psrsearch/activity">Activity</a></div>
<div><a href="/psrsearch/teams">Teams</a></div>
<div><a href="/psrsearch/search">Search</a></div>
<div><a href="/psrsearch/faq">FAQ</a></div>
</nav>


<div class="psr-header">
	<div class="psr-info"><p><b>Skymap. Grading in progress.</b></p><p>You have 29 FFT plots remaining (out of 30) in the dataset you are currently grading.</p></div>
        <div class="sm-buttons">
		<div class="b-forum">Post question to a forum</div>
		<div class="b-catalog">ATNF Pulsar Catalog</div>
	</div>
</div>

<div class="search-information">
	<div class="si-title"><b>Search Information (static-sample)</b></div>
	<div class="si-divider"></div>
	<div class="si-main">
		<div class="si-meta">
			<div class="si-kv">
				<div class="si-key">Telescope</div>
				<div class="si-value">GBT</div>
			</div>
			<div class="si-kv">
				<div class="si-key">Central frequency</div>
				<div class="si-value">10 GHz</div>
			</div>
			<div class="si-kv">
				<div class="si-key">RA</div>
				<div class="si-value">15:09:45.4229</div>
			</div>
			<div class="si-kv">
				<div class="si-key">DEC</div>
				<div class="si-value">26:18:21.9899</div>
			</div>
			<div class="si-kv">
				<div class="si-key">Date of observation</div>
				<div class="si-value">02-22-2020</div>
			</div>
			<div class="si-kv">
				<div class="si-key">Observaton length</div>
				<div class="si-value">23:40:12</div>
			</div>
			<div class="si-kv">
				<div class="si-key">MJD</div>
				<div class="si-value">15:09:45.4229</div>
			</div>
			<div class="si-kv">
				<div class="si-key">Period</div>
				<div class="si-value">30.55</div>
			</div>
			<div class="si-kv">
				<div class="si-key">DM</div>
				<div class="si-value">26:18:21.9899</div>
			</div>
			<div class="si-kv">
				<div class="si-key">Pdot</div>
				<div class="si-value">02-22-2020</div>
			</div>
			<div class="si-kv">
				<div class="si-key">Chi-squared</div>
				<div class="si-value">45.5566</div>
			</div>
		</div>
		<div class="si-ai">
			<div class="ai-index">AI index: 0.05</div>
			<div class="ai-info"><p>AI index is an index of the object being a pulsar based on data fed into online pulsar services:</p>Pulsar Survey Scraper<br/>Galactic Dispersion Model</div>
		</div>
	</div>
</div>


<div class="plots-container">
	<div class="p-container">
		<div class="c-container" id='chart1'></div>
		<div class="g-container">
			<div class="b-container">
				<div class="nota" id="notapulsar1"></div>
				<div class="notal" >Not a pulsar</div>
			</div>
			<div class="b-container">
				<div class="maybea" id="maybeapulsar1"></div>
				<div class="maybeal">Maybe a pulsar</div>
			</div>
			<div class="b-container">
				<div class="isa" id="isapulsar1"></div>
				<div class="isal">Pulsar</div>
			</div>
		</div>
	</div>
	<div class="p-container">
		<div class="c-container" id='chart2'></div>
		<div class="g-container">
			<div class="b-container">
				<div class="nota" id="notapulsar2"></div>
				<div class="notal">Not a pulsar</div>
			</div>
			<div class="b-container">
				<div class="maybea" id="maybeapulsar2"></div>
				<div class="maybeal">Maybe a pulsar</div>
			</div>
			<div class="b-container">
				<div class="isa" id="isapulsar2"></div>
				<div class="isal">Pulsar</div>
			</div>
		</div>
	</div>
	<div class="p-container">
		<div class="c-container" id='chart3'></div>
		<div class="g-container">
			<div class="b-container">
				<div class="nota" id="notapulsar3"></div>
				<div class="notal">Not a pulsar</div>
			</div>
			<div class="b-container">
				<div class="maybea" id="maybeapulsar3"></div>
				<div class="maybeal">Maybe a pulsar</div>
			</div>
			<div class="b-container">
				<div class="isa" id="isapulsar3"></div>
				<div class="isal">Pulsar</div>
			</div>
		</div>
	</div>
	<div class="p-container">
		<div class="c-container" id='chart4'></div>
		<div class="g-container">
			<div class="b-container">
				<div class="nota" id="notapulsar4"></div>
				<div class="notal">Not a pulsar</div>
			</div>
			<div class="b-container">
				<div class="maybea" id="maybeapulsar4"></div>
				<div class="maybel">Maybe a pulsar</div>
			</div>
			<div class="b-container">
				<div class="isa" id="isapulsar4"></div>
				<div class="isal">Pulsar</div>
			</div>
		</div>
	</div>
</div>


<style>
.your-grade {
    display: flex;
    flex-direction: column;
    background: white;
    margin-bottom:25px;
    margin-top:50px;
    margin-left:100px;
    margin-right:100px;
}

.yg-title-container {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    margin-left: 25px;
    margin-right: 25px;
    margin-top: 15px;
    margin-bottom: 15px;
    font-size: 150%;
}

.yg-divider {
    border-width: 2px;
    border-top-style: solid;
    border-color: #f3f4f8;
}

.yg-grade-container {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    margin-left: 100px;
    margin-right: 100px;
}

.yg-ispulsar-container {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    margin-left: 100px;
    margin-right: 100px;
}

.yg-ispulsar-button-container {
    display: flex;
    flex-direction: row;
}
.yg-comment-container {
    display: flex;
    flex-direction: column;
    margin-left: 25px;
    margin-right: 25px;
    margin-bottom: 10px;
}

.sm-submit {
    color: white;
    background-color: #0A99D8;
    margin-left: 100px;
    margin-bottom: 25px;
    padding: 10px;
}

</style>

<div class="your-grade">
	<div class="yg-title-container">
		<div class="yg-title-text"><b>Your grade</b></div>
		<div class="yg-skip"><b>Not sure/skip this plot &gt;&gt;</b></div>
	</div>
	<div class="yg-divider"></div>
	<div class="yg-grade-container">
		<div class="yg-noise-container">
			<div id="yg-noise-button"></div>
			<div class="yg-noise-label">Noise</div>
		</div>
		<div class="yg-rfi-container">
			<div id="yg-rfi-button"></div>
			<div class="yg-rfi-label">RFI</div>
		</div>
		<div class="yg-maybea-container">
			<div id="yg-maybea-button"></div>
			<div class="yg-maybea-label">Maybe a pulsar</div>
		</div>
		<div class="yg-pulsar-container">
			<div id="yg-pulsar-button"></div>
			<div class="yg-pulsar-label">Pulsar</div>
		</div>
	</div>
	<div class="yg-ispulsar-container">
		<div class="yg-ispulsar-button-container">
			<div class="yg-isknown-container">
				<div id="yg-isknown-button"></div>
				<div class="yg-isknown-label">Known pulsar</div>
			</div>
			<div class="yg-newpulsar-container">
				<div id="yg-newpulsar-button"></div>
				<div class="yg-newpulsar-label">New pulsar</div>
			</div>
		</div>
		<div class="yg-ispulsar-name-label">Known pulsar name</div>
		<div class="yg-ispulsar-name-text"><textarea id="yg-known" name="yg-known" rows="1" cols="50"></textarea></div>
		<div class="yg-ispulsar-list-link">List of Known Pulsars: ATNF Pulsar Catalog</div>
	</div>
	<div class="yg-comment-container">
		<div class="yg-comment-label">Comments</div>
		<div class="yg-comment-text"><textarea id="yg-comment" name="yg-comment" rows="4" cols="50"></textarea></div>
	</div>
</div>

<div class="sm-submit"><b>Submit grading</b></div>

</div>
</section>

<script>

psr_profile_plot('#chart1', 256,256,'/api/psrsearch/survey/ao327/57865/J164000+223/1/profile')
psr_tvp_plot('#chart2', 256, 256, '/api/psrsearch/survey/ao327/57865/J164000+223/1/TvP')
psr_fvp_plot('#chart3', 256, 256, '/api/psrsearch/survey/ao327/57865/J164000+223/1/FvP')
psr_dmcurve_plot('#chart4', 256,256, '/api/psrsearch/survey/ao327/57865/J164000+223/1/DMcurve')
psr_notapulsar_svg('notapulsar1')
psr_isapulsar_svg('isapulsar1')
psr_maybeapulsar_svg('maybeapulsar1')
psr_notapulsar_svg('notapulsar2')
psr_isapulsar_svg('isapulsar2')
psr_maybeapulsar_svg('maybeapulsar2')
psr_notapulsar_svg('notapulsar3')
psr_isapulsar_svg('isapulsar3')
psr_maybeapulsar_svg('maybeapulsar3')
psr_notapulsar_svg('notapulsar4')
psr_isapulsar_svg('isapulsar4')
psr_maybeapulsar_svg('maybeapulsar4')

psr_maybeapulsar_svg('yg-maybea-button')
psr_isapulsar_svg('yg-pulsar-button')
psr_rfi_svg('yg-rfi-button')
psr_noise_svg('yg-noise-button')
psr_notapulsar_svg('yg-isknown-button')
psr_isapulsar_svg('yg-newpulsar-button')

function psr_noise_svg(element)
{
	document.getElementById(element).innerHTML = '<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 40 40" xml:space="preserve"><style>.st0{fill:#4a505a}</style><circle id="Ellipse_1" class="st0" cx="8" cy="9" r="3"/><circle id="Ellipse_2" class="st0" cx="3" cy="19" r="3"/><circle id="Ellipse_3" class="st0" cx="16" cy="17" r="3"/><circle id="Ellipse_4" class="st0" cx="13" cy="27" r="3"/><circle id="Ellipse_5" class="st0" cx="24" cy="8" r="3"/><circle id="Ellipse_6" class="st0" cx="30" cy="15" r="3"/><circle id="Ellipse_7" class="st0" cx="24" cy="22" r="3"/><circle id="Ellipse_8" class="st0" cx="4" cy="31" r="3"/><circle id="Ellipse_9" class="st0" cx="24" cy="33" r="3"/><circle id="Ellipse_10" class="st0" cx="37" cy="26" r="3"/><circle id="Ellipse_11" class="st0" cx="13" cy="37" r="3"/><circle id="Ellipse_12" class="st0" cx="33" cy="3" r="3"/><circle id="Ellipse_13" class="st0" cx="16" cy="3" r="3"/><circle id="Ellipse_14" class="st0" cx="33" cy="37" r="3"/></svg>'
}

function psr_rfi_svg(element)
{
  document.getElementById(element).innerHTML = '<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 45 53" xml:space="preserve"><style>.st0{fill:none;stroke:#707071;stroke-width:2;stroke-linecap:round}</style><path id="Line_19" class="st0" d="M1 1v51"/><path id="Line_20" class="st0" d="M18 16v21"/><path id="Line_21" class="st0" d="M10 1v46"/><path id="Line_22" class="st0" d="M27 8v41"/><path id="Line_23" class="st0" d="M44 1v46"/><path id="Line_24" class="st0" d="M35 21v12"/></svg>'
}

function psr_notapulsar_svg(element)
{
  document.getElementById(element).innerHTML = '<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" viewBox="0 0 22 22" xml:space="preserve"><style>.st0{fill:none;stroke:#4a505a;stroke-width:2;stroke-linecap:round}</style><g id="Group_12" transform="translate(-615.086 -1010.086)"><path id="Line_15" class="st0" d="M616.1 1031.1l20-20"/><path id="Line_16" class="st0" d="M616.1 1011.1l20 20"/></g></svg>'
}

function psr_maybeapulsar_svg(element)
{
  document.getElementById(element).innerHTML ='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 29.6 29.6"><path d="M29.6 28.8c-.1-.3-.2-.5-.4-.7L22 20.9c-.3-.3-.6-.5-.8-.7.4-.6.7-1 .9-1.5.1-.1.2-.2.3-.2.1-.4.2-.7.4-1.1l-.1.1c0-.1.1-.1.1-.2s0-.1.1-.2c0-.5.1-1 .1-1.5.2-2.4-.7-4.8-2.4-6.6-1.7-1.7-4.1-2.6-6.5-2.4-.9.3-1.8.5-2.7.7-.1.1-.3.2-.5.3l-1.5.9c0-.2-.1-.3-.2-.4L1.5.4 1.2.1C.9-.1.4 0 .1.3c0 .1-.1.2-.1.3 0 .4.1.7.4.9l4.8 4.8 3.2 3.2c-.4.5-.7.9-.9 1.4l-.3.3c-.2.5-.4 1-.5 1.5-.1.3-.1.6-.2.9v.7c0 .1 0 .1 0 0v.4c-.1 4.6 3.6 8.4 8.2 8.4h.8c.3-.1.5-.1.8-.1.2-.1.5-.2.8-.2.1-.1.3-.1.4-.2.1 0 .3 0 .4-.1.2-.1.3-.1.5-.2 0-.1 0-.1.1-.2.5-.3 1-.7 1.6-1 .1.1.2.1.2.2L28 29l.3.3c.2.2.6.2.8.1.3 0 .5-.3.5-.6zm-14.9-7.5c-3.6.1-6.6-2.8-6.6-6.4s2.8-6.6 6.4-6.6c3.6-.1 6.6 2.8 6.6 6.4v.1c0 3.6-2.9 6.5-6.4 6.5z" opacity=".501" fill="#4a505a"/></svg>'
}

function psr_isapulsar_svg(element)
{
  document.getElementById(element).innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 86.2 87"><path d="M29 31.5l-7.3-7.3-10.8-10.8c-.6-.4-.9-1.2-.8-1.9.2-.9 1.1-1.6 2-1.4.2 0 .5.1.7.3.3.2.5.4.7.6l17.3 17.3c.2.2.4.5.5.7 1.4-.8 2.5-1.5 3.7-2.3.2-.2.3-.6.3-.9 0-5.3 1.6-10.5 4.7-14.8C45.8 3 53.8-.7 63.6.1c8.8.8 15.5 5.3 20 12.9.6.8.5 2-.3 2.6-.1 0-.1.1-.2.1-1 .6-2 .2-2.7-1C74.4 4 60.8.2 50.1 6.3c-4.4 2.5-7.8 6.4-9.7 11.1-.1.3-.1.7.1 1 .4.4.7-.1 1-.4 5.3-5.9 12-8.1 19.6-6 7.6 2 12.3 7.2 13.8 14.9 1.4 7.1-.9 13.3-6.3 18.2-.3.2-.6.7-.5 1 .1.6.6.4 1.1.3 2.3-.9 4.4-2.2 6.3-3.8 3.3-2.8 5.7-6.6 6.9-10.8.1-1 1.1-1.7 2.1-1.6h.2c1 .3 1.5 1.3 1.2 2.3 0 .1 0 .1-.1.2C83 42.5 76.5 48.6 66.6 51c-1.8.3-3.7.5-5.5.6-.5 0-.9.2-1.1.6-.6 1.1-1.3 2.1-2.1 3.4.5.5 1.2 1 1.8 1.6C65.1 62.6 70.6 68 76 73.5c.4.4.7 1 .8 1.5.1.7-.3 1.4-.9 1.6-.6.3-1.3.3-1.9-.1l-.6-.6L56 58.5l-.5-.5c-1.2.7-2.4 1.4-3.5 2.2-.2.1-.3.6-.3 1 .1 5.6-1.7 11-5.1 15.4-5.3 7.1-13.8 11-22.6 10.3C9.8 85.9-.9 73.5.1 59.3.9 48 9.1 38.5 20.2 36c1.9-.3 3.8-.5 5.7-.6.5 0 .9-.3 1.1-.7.6-1.1 1.3-2.1 2-3.2zm-.1 11.9c.1 8 6.7 14.3 14.7 14.2s14.3-6.7 14.2-14.7c-.1-7.8-6.5-14.1-14.3-14.2-8.2.1-14.6 6.6-14.6 14.7zm-3.1 40c.9-.1 1.7-.1 2.6-.2 7.5-.8 14-5.4 17.3-12.1.3-.6.6-1.2.8-1.8.1-.3-.1-.6-.2-.9-.3.1-.6.2-.8.3l-.3.3c-5 5.5-11.2 7.7-18.4 6.2-7.7-1.6-12.7-6.4-14.7-14s.3-14.1 6.1-19.4c.1-.1.3-.2.4-.4.1-.2.2-.5.1-.6-.1-.2-.4-.3-.6-.3-.3 0-.6.1-.8.3-11.5 4.6-16.8 17.7-12 29 3.5 8.3 11.5 13.6 20.5 13.6zm-1-41.6c-6.4 2.2-10.6 9.5-9.7 16.5 1 7.2 6.7 12.8 13.8 13.6 7 .8 13.6-3.2 16.2-9.8-10.3.9-19.4-6.8-20.3-17.2-.1-1-.1-2 0-3.1zm17.1-17c10.4-.8 19.5 7 20.3 17.4.1 1 .1 1.9 0 2.9 6.5-2.5 10.4-9 9.7-15.9-.7-7.5-6.7-13.5-14.2-14.2-7-.5-14.5 4.1-15.8 9.8z" fill="#ffcc05"/>'
}

function psr_profile_plot(element, width, height, url)
{
  d3.json(url).then(rawdata=> {

    var chart = { width: width, height: height }
    var margin = { top: 30, right: 30, bottom: 60, left: 60 };
    var div  = { width: chart.width + margin.left + margin.right, height: chart.height + margin.top + margin.bottom }
    var data = { width: rawdata.length, height: 1, content: [] }

    data.content = rawdata.concat(rawdata);

    data.width = data.width * 2

    // append the svg object to the body of the page
    var svg = d3.select(element)
      .append("svg")
        .attr("width", div.width)
        .attr("height", div.height)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

    // Build X scales and axis
    var x = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain(d3.range(0,data.width))

    const xScale = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain( [0,.25,.50,.75,1.0,1.25,1.5,1.75,2.0] )

    const xAxis = d3.axisBottom(x).scale(xScale)

    svg.append("g")
      .attr("transform", "translate(0," + (chart.height +2) + ")")
      .call(xAxis);

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("x", chart.width/2 + 20)
      .attr("y", chart.height + 40)
      .text("Phase");

    // Build Y scales and axis
    var y = d3.scaleLinear()
      .domain( d3.extent(rawdata) )
      .range([ chart.height, 0 ]);

    // Add the line
    svg.append("path")
      .datum(data.content)
      .attr("fill", "none")
      .attr("stroke", "steelblue")
      .attr("stroke-width", 1.5)
      .attr("d", d3.line()
        .x(function(d,i) { return x(i); })
        .y(function(d) { return y(d); })
        )
  })
}

function psr_tvp_plot(element, width, height, url)
{
  d3.json(url).then(rawdata=> {

    var chart = { width: width, height: height }
    var margin = { top: 30, right: 30, bottom: 60, left: 60 };
    var div  = { width: chart.width + margin.left + margin.right, height: chart.height + margin.top + margin.bottom }
    var px = { width:4, height: 8 }
    var data = { width: 64, height: 64, content: [] }

    // incoming data needs to include width and height, we have hard coded 64x64 here

    for(y = 0; y < data.height; y++)
    {
        data.content = data.content.concat(rawdata.slice( y*data.width, (y*data.width)+data.width));
	data.content = data.content.concat(rawdata.slice( y*data.width, (y*data.width)+data.width));
    }

    data.width = data.width * 2

    px.width = chart.width / data.width;
    px.height = chart.height / data.height;

    // append the svg object to the body of the page
    var svg = d3.select(element)
      .append("svg")
        .attr("width", div.width)
        .attr("height", div.height)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")")
        .style("shape-rendering","crispEdges")

    // Build X scales and axis:
    var x = d3.scalePoint()
      .range([ 0, chart.width-px.width ])
      .domain( d3.range(data.width) )

    const xScale = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain( [0,.25,.50,.75,1.0,1.25,1.5,1.75,2.0] )

    const xAxis = d3.axisBottom().scale(xScale);

    svg.append('g')
      .attr('transform', 'translate(0,' + (chart.height + 2) + ')')
      .call(xAxis)

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("x", chart.width/2 + 20)
      .attr("y", chart.height + 40)
      .text("Phase");

    // Build Y scales and axis:
    var y = d3.scalePoint()
      .range([ chart.height-px.height, 0])
      .domain( d3.range(data.height) )

    const yScale = d3.scalePoint()
      .range([ 0, chart.height-1 ])
      .domain( [data.height, 0] );

    const yAxis = d3.axisLeft().scale(yScale).ticks(5);

    svg.append('g')
      .attr('transform', 'translate(-2,0)')
      .call(yAxis)

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("transform", "rotate(-90)")
      .attr("y", -margin.left+20)
      .attr("x", -margin.top-chart.height/2+50)
      .text("Time (s)");

    // Build colormap
    var colormap  = d3.scaleLinear()
      .domain(d3.extent(rawdata))
      .range(["black","white"]);

    // Build plot
    svg.selectAll()
      .data(data.content)
      .enter()
      .append("rect")
      .attr("x", function(d,i) { return x(i%128); })
      .attr("y", function(d,i) { return y(Math.floor(i/128)) })
      .attr("width", px.width)
      .attr("height", px.height)
      .style("fill", function(d) { return colormap(d)} )
  })
}

function psr_fvp_plot(element, width, height, url)
{
  d3.json(url).then(rawdata=> {

    var chart = { width: width, height: height }
    var margin = { top: 30, right: 30, bottom: 60, left: 60 };
    var div  = { width: chart.width + margin.left + margin.right, height: chart.height + margin.top + margin.bottom }
    var px = { width:4, height: 8 }
    var data = { width: 64, height: 64, content: [] }
    var freq = { min: 3292.62, max: 361.375 }

    // incoming data needs to include width and height, we have hard coded 64x64 here
    // incoming data needs to include min and max frequency for axis labels, hardcoded a sample here

    for(y = 0; y < data.height; y++)
    {
        data.content = data.content.concat(rawdata.slice( y*data.width, (y*data.width)+data.width));
	data.content = data.content.concat(rawdata.slice( y*data.width, (y*data.width)+data.width));
    }

    data.width = data.width * 2

    px.width = chart.width / data.width;
    px.height = chart.height / data.height;

    // append the svg object to the body of the page
    var svg = d3.select(element)
      .append("svg")
        .attr("width", div.width)
        .attr("height", div.height)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")")
        .style("shape-rendering","crispEdges")

    // Build X scales and axis:
    var x = d3.scalePoint()
      .range([ 0, chart.width-px.width ])
      .domain( d3.range(data.width) )

    const xScale = d3.scalePoint()
      .range([ 0, chart.width-1 ])
      .domain( [0,.25,50,.75,1.0,1.25,1.5,1.75,2.0] )

    const xAxis = d3.axisBottom().scale(xScale);

    svg.append('g')
      .attr('transform', 'translate(0,' + (chart.height + 2) + ')')
      .call(xAxis)

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("x", chart.width/2 + 20)
      .attr("y", chart.height + 40)
      .text("Phase");


    // Build Y scales and axis
    var y = d3.scalePoint()
      .range([ chart.height-px.height, 0])
      .domain( d3.range(data.height) )

    const yScale = d3.scalePoint()
      .range([ 0, chart.height-1 ])
      .domain( [freq.min, freq.max] )

    const yAxis = d3.axisLeft().scale(yScale).ticks(5);

    svg.append('g')
      .attr('transform', 'translate(-2,0)')
      .call(yAxis)

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("transform", "rotate(-90)")
      .attr("y", -margin.left+20)
      .attr("x", -margin.top-chart.height/2+50)
      .text("Frequency (Mhz)");

    // Build colormap
    var colormap  = d3.scaleLinear()
      .range(["black","white"])
      .domain(d3.extent(rawdata))

    // Build plot
    svg.selectAll()
      .data(data.content)
      .enter()
      .append("rect")
      .attr("x", function(d,i) { return x(i%data.width); })
      .attr("y", function(d,i) { return y(Math.floor(i/data.width)) })
      .attr("width", px.width)
      .attr("height", px.height)
      .style("fill", function(d) { return colormap(d)} )
  })
}

function psr_dmcurve_plot(element, width, height, url)
{
  d3.json(url).then(rawdata=> {

    var chart = { width: width, height: height }
    var margin = { top: 30, right: 30, bottom: 60, left: 60 };
    var div  = { width: chart.width + margin.left + margin.right, height: chart.height + margin.top + margin.bottom }
    var data = { width: rawdata.length, height: 1, content: [] }

    i = 0;

    while(i < data.width)
    {
        data.content.push({x: rawdata[i++], y: rawdata[i++]});
    }

    data.width = data.width / 2

    console.log(data)

    // append the svg object to the body of the page
    var svg = d3.select(element)
      .append("svg")
        .attr("width", div.width)
        .attr("height", div.height)
      .append("g")
        .attr("transform", "translate(" + margin.left + "," + margin.top + ")");

    // Build X scales and axis:
    function xValue(d) { return d.x; }

    var x = d3.scaleLinear()
      .range([ 0, chart.width ])
      .domain( d3.extent(data.content, xValue) )

    const xAxis = d3.axisBottom(x)

    svg.append("g")
      .attr("transform", "translate(0," + (chart.height + 2) + ")")
      .call(xAxis);

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("x", chart.width/2 + 20)
      .attr("y", chart.height + 40)
      .text("DM (pc/cm³)");

    // Build Y scales and axis:
    function yValue(d) { return d.y; }

    var y = d3.scaleLinear()
      .range([ chart.height, 0 ])
      .domain( d3.extent(data.content, yValue) )

    yAxis = d3.axisLeft(y)

    svg.append("g")
      .call(yAxis);

    svg.append("text")
      .attr("text-anchor", "end")
      .attr("transform", "rotate(-90)")
      .attr("y", -margin.left+20)
      .attr("x", -margin.top-chart.height/2+50)
      .text("Reduced  χ²");

    // Build plot
    svg.append("path")
      .datum(data.content)
      .attr("fill", "none")
      .attr("stroke", "steelblue")
      .attr("stroke-width", 1.5)
      .attr("d", d3.line()
        .x(function(d) { return x(d.x); })
        .y(function(d) { return y(d.y); })
        )
  })
}

</script>
