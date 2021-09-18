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

.l-date, .l-login, .l-duration {
    width: 33%;
}


.l-header {
    font-size: 0.65em;
    font-weight: bold;
    padding-top: 1%;
    padding-bottom: 1%;
}

.psr-section#leaderboard {
    margin-bottom: 5%;
}



</style>
<section class="psr-page">

<nav id='psr'>
<div><a href="/psrsearch/dashboard">Dashboard</a></div>
<div><a href="/psrsearch/plots">Plots</a></div>
<div><a href="/psrsearch/activity">Activity</a></div>
<div id='nav-active'><a href="/psrsearch/teams">Teams</a></div>
<div><a href="/psrsearch/search">Search</a></div>
<div><a href="/psrsearch/faq">FAQ</a></div>
</nav>


<div class="psr-header">
        <div class="psr-info"><p><b>Teams Summary</b></p></div>
	<?php Helpers\Html::team_navbar('summary','') ?>
</div>


<div class="psr-section" id="leaderboard">
        <div class="title-container">
                <div class="d-title">Leaderboard</div>
        </div>
        <div class="psr-divider"></div>
        <div class="l-main">
                <div class="l-header">
                        <div class="l-date"><b>Team</b></div>
                        <div class="l-login"><b><?= $this->week_name ?></b></div>
                        <div class="l-duration"><b><?= $this->month_name ?></b></div>
                        <div class="l-duration"><b>Total</b></div>
                </div>
		<?php foreach($this->teamdata as $item): ?>
                <div class="psr-divider"></div>
                <div class="l-row">
                        <div class="l-date"><?= $item[0] ?></div>
                        <div class="l-login"><?= $item[1] ?></div>
                        <div class="l-duration"><?= $item[2] ?></div>
                        <div class="l-duration"><?= $item[3] ?></div>
                </div>
		<?php endforeach ?>
                <div class="psr-divider"></div>
		<div>This data is currently too slow to generate on the fly. (15+ seconds)</div>
		<div>Will implement rollup tables and asynchronous updates.</div>
                <div class="psr-divider"></div>
	</div>
</div>

</section>

