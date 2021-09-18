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

.psr-flexrow {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
}

nav#teams {
    display: flex;
    background-color: white;
}

nav#teams div {
    cursor: pointer;
    justify-content: center;
    padding: .5em 0;
    margin-right: 1.5em;
}

nav#teams div#nav-active {
    border-width: 2px;
    border-bottom-style: solid;
    border-color: #FFCB00;
}

nav#teams div:hover {
    font-weight: bold;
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

d-title#date {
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

.psr-section#latest {
    margin-bottom: 5%;
}

</style>

<section class="psr-page">

	<?php Helpers\Html::psrsearch_navbar('teams') ?>

	<div class="psr-header">
        	<div class="psr-info"><p><b><?= $this->team_name ?></b></p></div>

		<?php Helpers\Html::team_navbar('overview','') ?>
	</div>

	<div class="psr-section" id="snapshot">

		<div class="title-container">
			<div class="d-title">Activity snapshot</div>
			<div class="d-title" id="date">Last activity: Today</div>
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
                        <div class="d-title">Members</div>
                </div>

                <div class="psr-divider"></div>
    
                <div class="l-main">
                        <div class="l-header">
                                <div class="l-date"><b>Name</b></div>
                                <div class="l-login"><b>Total</b></div>
                                <div class="l-duration"><b>Known</b></div>
                                <div class="l-duration"><b>RFI</b></div>
                        </div>

                <?php foreach($this->team_summary as $item): ?>

                        <div class="psr-divider"></div>

                        <div class="l-row">
                                <div class="l-date"><?= $item['firstname'] ?> <?= $item['lastname'] ?></div>
                                <div class="l-login"><?= $item['total'] ?></div>
                                <div class="l-duration"><?= $item['known'] ?></div>
                                <div class="l-duration"><?= $item['rfi'] ?></div>
                        </div>
    
                <?php endforeach ?>

                </div>
        </div>


</section>

