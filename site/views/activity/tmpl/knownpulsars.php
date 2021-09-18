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

.d-title {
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

        <?php Helpers\Html::activity_navbar('known', $this->member_type, $this->member_type_id) ?>

	<div class="psr-section" id="latest">

        	<div class="title-container">
                	<div class="d-title">Known Pulsars</div>
	        </div>

		<div class="psr-divider"></div>

		<div class="l-main">
			<div class="l-header">
				<div class="l-data"><b>ID</b></div>
        	        	<div class="l-data"><b>Reviewed</b></div>
  	        	      	<div class="l-data"><b>RA</b></div>
        	        	<div class="l-data"><b>DEC</b></div>
                		<div class="l-data"><b>MJD</b></div>
	                	<div class="l-data"><b>Period (ms)</b></div>
        	        	<div class="l-data"><b>DM (pc cm3)</b></div>
        	        	<div class="l-data"><b>X2</b></div>
        	        	<div class="l-data"><b>Profile</b></div>
        	        	<div class="l-data"><b>Subints</b></div>
        	        	<div class="l-data"><b>Subbands</b></div>
        	        	<div class="l-data"><b>DMcurve</b></div>
        	        	<div class="l-data"><b>RFI</b></div>
        	        	<div class="l-data"><b>Known</b></div>
        	        	<div class="l-data"><b>Comment</b></div>
			</div>

			<?php $i = 0; foreach($this->plotdata as $item): $i = $i + 1; ?>

			<div class="psr-divider"></div>
			<div class="l-row">
				<div class="l-data"><?= $i ?></div>
				<div class="l-data"><?= $item[1] ?></div>
                                <div class="l-data"><?= $item[2] ?>h<?= $item[3] ?>m<?= $item[4] ?>s</div>
                                <div class="l-data"><?= $item[5] ?>h<?= $item[6] ?>m<?= $item[7] ?>s</div>
				<div class="l-data"><?= $item[8] ?></div>
				<div class="l-data"><?= $item[9] ?></div>
				<div class="l-data"><?= $item[10] ?></div>
				<div class="l-data"><?= $item[11] ?></div>
				<div class="l-data"><?= $item[12] ?></div>
				<div class="l-data"><?= $item[13] ?></div>
				<div class="l-data"><?= $item[14] ?></div>
				<div class="l-data"><?= $item[15] ?></div>
				<div class="l-data"><?= $item[16] ?></div>
				<div class="l-data"><?= $item[17] ?></div>
				<div class="l-data"><?= $item[18] ?></div>
			</div>
			<?php endforeach ?>
        	</div>
	</div>

</section>

