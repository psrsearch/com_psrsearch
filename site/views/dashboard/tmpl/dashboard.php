<?php

use \Components\Psrsearch\Helpers;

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

.psr-section#snapshot {
    margin-bottom:100px;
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

.title-container {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
}

.d-title, .d-check, .d-label {
    padding-top: 1%;
    padding-bottom: 1%;
    padding-left: 1%;
    padding-right: 1%;
    font-size: 0.7rem;
    font-weight: bold;
    font-family: 'Montserrat', sans-serif;
}

.d-title#date {
    font-weight: normal;
}

.d-status {
    display: flex;
    flex-direction: column;
    font-size: 0.9rem;
    font-weight: bold;
    font-family: 'Montserrat', sans-serif;
    justify-content: center;
    width: fit-content;
}

.d-status#status-label {
    font-family: 'Montserrat', sans-serif;
    font-weight: bold;
    font-size: 1rem;
}
.d-status#status-desc {
    font-family: 'Montserrat', sans-serif;
    font-weight: normal;
    font-size: 0.7rem;
    width: 500px;
}

.d-status#progress {
    font-family: 'Montserrat', sans-serif;
    font-size: 2.5rem;
    margin-right: 5%;
}

.d-status p {
    margin: 0 0;
}

.d-main {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    padding-left: 1%;
    padding-right: 1%;
}

.d-activity {
    display: flex;
    flex-direction: row;
    padding-left: 1%;
    padding-right: 1%;
}

.d-main-1, .d-main-2, .d-main-3 {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    align-items: center;
}

.d-main-1 {
    border-width: 2px;
    border-right-style: solid;
    border-color: #f3f4f8;
}
.d-main-2 {
    border-width: 2px;
    border-right-style: solid;
    border-color: #f3f4f8;
}

.d-buttons {
    display: flex;
    flex-direction: row;
    justify-content: flex-end;
    padding-top: 1%;
    padding-bottom: 1%;
    padding-left: 1%;
    padding-right: 1%;
}


.d-button {
    border-radius: 5px;
    color: white;
    background-color: #0A99D8;
    padding-left: 10px;
    padding-right: 10px;
    padding-top: 5px;
    padding-bottom: 5px;
    margin: 10px;
    font-size: 0.65rem;
    font-weight: normal;
    font-family: 'Montserrat', sans-serif;
    height: 26px;
}

.d-check a {
    color: #0A99D8;
    font-weight: normal;
}

.d-label {
    margin-top: 8%;
    font-weight: normal;
}
.d-data {
    font-size: 2.5em;
    color: #FFCB00;
    font-weight: bold;
    margin-bottom: 8%;
}

.d-data a:link, .d-data a:visited {
  text-decoration: none;
  color: #FFCB00;
}

.d-button a:link, .d-button a:visited {
  color: white;
}

#d-select {
    opacity: 0.3;
}



.row-left {
    display: flex;
    flex-direction: row;
    justify-content: flex-start;
}


</style>

<section class="psr-page">

	<?php Helpers\Html::psrsearch_navbar('dashboard') ?>

        <div class="psr-header">
                <div class="psr-info"><p><b>Dashboard (<?=$this->first_name?> <?=$this->last_name?>)</b></p></div>
        </div>


	<div class="psr-section">
		<div class="d-title">Data (available to grade)</div>
		<div class="psr-divider"></div>
		<div class="d-main">
			<div class="d-status"><p>You are ready to grade your next plot.</p></div>
	                <div class="d-buttons">
        	        	<div class="d-button" id="d-next"><a href='/psrsearch/plots/grade'>Grade next available plot</a></div>
                		<div class="d-button" id="d-select">Select plot from list</div>
			</div>
        	</div>
	</div>

	<div class="psr-section" id="snapshot">
        	<div class="title-container">
			<div class="d-title">Activity snapshot</div>
			<div class="d-title" id="date">Last activity: <?= $this->last_activity_date ?></div>
		</div>
		<div class="psr-divider"></div>
		<div class="d-activity">
			<div class="d-main-1">
				<div class="d-label">Datasets Reviewed</div>
				<div class="d-data"><a href='/psrsearch/activity/plots'><?= $this->num_plots_reviewed ?></a></div>
			</div>
			<div class="d-main-2">
				<div class="d-label">Known Pulsars Found</div>
				<div class="d-data"><a href='/psrsearch/activity/knownpulsars'><?= $this->num_known ?></a></div>
			</div>
			<div class="d-main-3">
				<div class="d-label">RFI Discovered</div>
				<div class="d-data"><a href='/psrsearch/activity/rfi'><?= $this->num_rfi ?></a></div>
			</div>
	        </div>
		<div class="psr-divider"></div>
		<div class="d-title"><a href='/psrsearch/activity'>See activity details</a></div>
	</div>

</section>

