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

.l-data {
    width: 25%;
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

        <?php Helpers\Html::activity_navbar('plots', $this->member_type, $this->member_type_id) ?>

	<div class="psr-section" id="snapshot">
	        <div class="title-container">
        	        <div class="d-title">Plot grading</div>
	                <div class="d-title" id="date">Latest activity: <?= $this->last_activity_date ?></div>
        	</div>

	        <div class="psr-divider"></div>

	        <div class="d-activity">
        	        <div class="d-main-1">
                	        <div class="d-label">Completed Plot Reviews</div>
                        	<div class="d-data"><?= $this->num_plots_reviewed ?></div>
	                </div>
        	        <div class="d-main-2">
                	        <div class="d-label">Pending Plot Reviews</div>
                        	<div class="d-data"><?= $this->num_plots_pending ?></div>
	                </div>
	        </div>
	</div>

	<div class="psr-section" id="latest">
        	<div class="title-container">
              		<div class="d-title">FFT Plots</div>
	        </div>

		<div class="psr-divider"></div>

		<div class="l-main">
			<div class="l-header">
				<div class="l-data"><b>ID</b></div>
        	        	<div class="l-data"><b>Reviewed</b></div>
        	        	<div class="l-data"><b>MJD</b></div>
	                	<div class="l-data"><b>RA</b></div>
        	        	<div class="l-data"><b>DEC</b></div>
                		<div class="l-data"><b>Period (ms)</b></div>
                		<div class="l-data"><b>DM (pc cm3)</b></div>
	                	<div class="l-data"><b>X2</b></div>
			</div>

			<?php $i = 0; foreach($this->plotdata as $item): $i = $i + 1;?>

			<div class="psr-divider"></div>

			<div class="l-row">
				<div class="l-data"><a href='/psrsearch/plots/view/<?= $item[0] ?>'><?= $i ?></a></div>
				<div class="l-data"><?= $item[1] ?></div>
				<div class="l-data"><?= $item[2] ?></div>
				<div class="l-data"><?= $item[3] ?>h<?= $item[4] ?>m<?= $item[5] ?>s</div>
				<div class="l-data"><?= $item[6] ?>d<?= $item[7] ?>m<?= $item[8] ?>s</div>
				<div class="l-data"><?= $item[9] ?></div>
				<div class="l-data"><?= $item[10] ?></div>
				<div class="l-data"><?= $item[11] ?></div>
			</div>

			<?php endforeach ?>
	        </div>
	</div>

</section>

