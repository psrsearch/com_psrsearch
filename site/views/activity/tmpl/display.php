<?php

$this->js("d3.min.js");
$this->css();
?>

<style>

.psr-page {
    background-color: #f3f4f8;
    display: flex;
    flex-direction: column;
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

.psr-header {
    display: flex;
    flex-direction: column;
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

.psr-section {
    display: flex;
    flex-direction: column;
    background-color: white;
    margin-top:25px;
    margin-left:100px;
    margin-right:100px;
}

.psr-divider {
    border-width: 2px;
    border-top-style: solid;
    border-color: #f3f4f8;
}

.psr-flexrow {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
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

nav#activity {
    display: flex;
    background-color: white;
}

nav#activity div {
    cursor: pointer;
    justify-content: center;
    padding: .5em 0;
    margin-right: 1.5em;
}

nav#activity div#nav-active {
    border-width: 2px;
    border-bottom-style: solid;
    border-color: #FFCB00;
}

nav#activity div:hover {
    font-weight: bold;
}


</style>
<section class="psr-page">

<nav id='psr'>
<div><a href="/psrsearch/dashboard">Dashboard</a></div>
<div><a href="/psrsearch/plots">Plots</a></div>
<div id="nav-active"><a href="/psrsearch/activity">Activity</a></div>
<div><a href="/psrsearch/teams">Teams</a></div>
<div><a href="/psrsearch/search">Search</a></div>
<div><a href="/psrsearch/faq">FAQ</a></div>
</nav>


<div class="psr-header">
        <div class="psr-info"><p><b>Activity</b></p></div>
        <nav id="activity">
                <div id="nav-active"><a href="/psrsearch/activity/summary">Summary</a></div>
                <div><a href="/psrsearch/activity/datasets">Datasets</a></div>
                <div><a href="/psrsearch/activity/bestplots">Best Plots</a></div>
                <div><a href="/psrsearch/activity/knownpulsars">Known Pulsars</a></div>
                <div><a href="/psrsearch/activity/rfi">RFI</a></div>
        </nav>
</div>


<div class="psr-section">
	<div class="psr-flexrow">
		<div class="psr-title"><b>Activity snapshot</b></div>
		<div class="psr-text">Last activity: August 10, 2020</div>
	</div>
	<div class="psr-divider"></div>
	<div class="sma-main">
		<div class="sma-status"><b>Datasets Reviewed</b></div>
                <div class="sma-nextds"><b>Known Pulsars Found</b></div>
                <div class="sma-selectds"><b>RFI Discovered</b></div>
        </div>
</div>

<div class="psr-section">
	<div class="psr-flexrow">
		<div class="psr-title"><b>Latest activity</b></div>
	</div>
	<div class="psr-divider"></div>
	<div class="sma-main">
		<div class="sma-status"><b>Date</b></div>
                <div class="sma-nextds"><b>Login Time</b></div>
                <div class="sma-selectds"><b>Duration</b></div>
        </div>
</div>

</section>

