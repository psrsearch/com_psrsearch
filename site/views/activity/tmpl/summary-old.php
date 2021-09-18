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

.psr-divider {
    border-width: 2px;
    border-top-style: solid;
    border-color: #f3f4f8;
}

.title-container {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
}

.d-title, .d-label {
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

.l-main {
    display: flex;
    flex-direction: column;
    padding-left: 1%;
    padding-right: 1%;
}

.l-row, .l-header {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    padding-top: 5px;
    padding-bottom: 5px;
    font-size: 0.65em;
    color: black;
}

.l-date, .l-login, .l-duration {
    width: 33%;
}


.l-header {
    font-size: 0.65em;
    font-weight: bold;
    padding-top: 1%;
    padding-bottom: 1%;
}

.psr-section#latest {
    margin-bottom: 10%;
}

</style>

<section class="psr-page">

        <?php Helpers\Html::psrsearch_navbar('activity') ?>

        <?php Helpers\Html::activity_navbar('summary', $this->member_type, $this->member_type_id) ?>

	<div class="psr-section" id="snapshot">
		<div class="title-container">
                	<div class="d-title">Activity snapshot</div>
	                <div class="d-title" id="date">Last activity: <?= $this->last_activity_date ?></div>
        	</div>

	        <div class="psr-divider"></div>

        	<div class="d-activity">
			<div class="d-main-1">
                        	<div class="d-label">Plots Reviewed</div>
	                        <div class="d-data"><?= $this->num_plots_reviewed ?></div>
        	        </div>
                	<div class="d-main-2">
	                        <div class="d-label">Known Pulsars Found</div>
        	                <div class="d-data"><?= $this->num_known ?></div>
                	</div>
	                <div class="d-main-3">
        	                <div class="d-label">RFI Found</div>
                	        <div class="d-data"><?= $this->num_rfi ?></div>
	                </div>
	        </div>
	</div>

	<div class="psr-section" id="latest">
        	<div class="title-container">
                	<div class="d-title">Latest activity</div>
	        </div>

		<div class="psr-divider"></div>

		<div class="l-main">
			<div class="l-header">
				<div class="l-date"><b>DATE</b></div>
        		        <div class="l-login"><b>LOGIN TIME</b></div>
                		<div class="l-duration"><b>DURATION</b></div>
			</div>

		<?php foreach($this->activitydata as $item): ?>

			<div class="psr-divider"></div>

			<div class="l-row">
				<div class="l-date"><?= $item[0] ?></div>
	                	<div class="l-login"><?= $item[1] ?></div>
	        	        <div class="l-duration"><?= $item[2] ?></div>
			</div>

		<?php endforeach ?>

	        </div>
	</div>

</section>

