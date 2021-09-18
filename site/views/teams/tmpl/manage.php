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

.flex-row {
    display: flex;
    flex-direction: row;
}

.flex-col {
    display: flex;
    flex-direction: column;
    margin: 1%;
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

textarea {
    vertical-align: middle;
    background-color: white;
    resize: none;
    border: 1px solid black;

}

.d-button {
    border-radius: 5px;
    color: white;
    background-color: #0A99D8;
    padding-left: 10px;
    padding-right: 10px;
    padding-top: 5px;
    padding-bottom: 5px;
    margin-top: 10px;
    margin-bottom: 10px;
    margin-left: 1%;
    font-size: 0.65rem;
    font-weight: normal;
    font-family: 'Montserrat', sans-serif;
    height: 26px;
}

.psr-section#latest {
    margin-bottom: 5%;
}

</style>

<section class="psr-page">

	<?php Helpers\Html::psrsearch_navbar('teams') ?>

	<div class="psr-header">
        	<div class="psr-info"><p><b>Oingo boingo team</b></p></div>

		<?php Helpers\Html::team_navbar('manage','oingoboingo') ?>
	</div>

	<div class="psr-section" id="snapshot">

		<div class="title-container">
			<div class="d-title">Rename team</div>
		</div>

		<div class="psr-divider"></div>

		<div class='d-rename'>
			<div class='flex-col' id='f-rename'>
				<label for="team-name">New Name</label>
                               	<div class="flex-row" id='f-renameteam'><textarea required id="team-name" rows="1" cols="60"></textarea><div class='d-button' id='b-rename'>Rename</div></div>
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
                                <div class="l-login"><b>Email</b></div>
                                <div class="l-duration"><b>Status</b></div>
                                <div class="l-duration"><b>Actions</b></div>
                        </div>

                <?php foreach(array() as $item): ?>

                        <div class="psr-divider"></div>

                        <div class="l-row">
                                <div class="l-date"><?= $item[0] ?></div>
                                <div class="l-login"><?= $item[1] ?></div>
                                <div class="l-duration"><?= $item[2] ?></div>
                                <div class="l-duration"><?= $item[3] ?></div>
                        </div>
    
                <?php endforeach ?>

                </div>
        </div>


</section>

