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

.d-row, .l-header {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    padding-top: 10px;
    padding-bottom: 10px;
    font-size: 0.65em;
    color: black;
    width: 100%;
}

label {
    display: block;
    padding-bottom: 5px;
}

.l-cell {
    width: 25%;
}

.l-cell a:link {
  text-decoration: underline;
  color: #0A99D8;
}

.l-header .l-cell {
    font-size: 1em;
    font-weight: bold;
}

.psr-section#teamlist {
    margin-bottom: 5%;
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
        	<div class="psr-info"><p><b>Teams</b></p></div>
	        <nav id="teams">
        	        <div id="nav-active"><a href="/psrsearch/teams">Your teams</a></div>
                	<div><a href="/psrsearch/teams/summary">Teams Summary</a></div>
	        </nav>
	</div>

	<div class="psr-section" id="create-team">
        	<div class="title-container">
                	<div class="d-title">Create a team</div>
	        </div>
        	<div class="psr-divider"></div>

	        <div class="d-activity">
        	        <div class="d-row" id="d-newteam">
				<div><label for="newteam">New team name</label><textarea id="newteam" rows="1" cols="50"></textarea></div>
				<div class="d-button">Add a team</div>
	                </div>
	        </div>
	</div>

	<div class="psr-section" id="teamlist">
        	<div class="title-container">
                	<div class="d-title">Your teams</div>
	        </div>
        	<div class="psr-divider"></div>
	        <div class="l-main">
        	        <div class="l-header">
                	        <div class="l-cell"><b>NAME</b></div>
                        	<div class="l-cell"><b>MEMBERS</b></div>
	                        <div class="l-cell"><b>PLOTS</b></div>
        	                <div class="l-cell"><b>ACTION</b></div>
	                </div>
        		<div class="psr-divider"></div>
        	        <div class="l-header">
                	        <div class="l-cell"><a href="/psrsearch/teams/oingoboingo">Oingo Boingo</a></div>
                        	<div class="l-cell"><b>4</b></div>
	                        <div class="l-cell"><b>54</b></div>
        	                <div class="l-cell"><a href="/teams/oingoboingo/manage">Manage</a></div>
	                </div>
        		<div class="psr-divider"></div>
        	        <div class="l-header">
                	        <div class="l-cell"><a href="/teams/testteam1">Test Team 1</a></div>
                        	<div class="l-cell"><b>4</b></div>
	                        <div class="l-cell"><b>55</b></div>
        	                <div class="l-cell"><a href="/teams/testteam1/manage">Manage</a></div>
	                </div>
        		<div class="psr-divider"></div>
        	        <div class="l-header">
                	        <div class="l-cell"><a href="/teams/testteam2">Test Team 2</a></div>
                        	<div class="l-cell"><b>4</b></div>
	                        <div class="l-cell"><b>55</b></div>
        	                <div class="l-cell"><a href="/teams/testteam1/manage">Manage</a></div>
	                </div>
        		<div class="psr-divider"></div>
        	        <div class="l-header">
                	        <div class="l-cell"><a href="/teams/testteam3">Test Team 3</a></div>
                        	<div class="l-cell"><b>4</b></div>
	                        <div class="l-cell"><b>55</b></div>
        	                <div class="l-cell"><a href="/teams/testteam3/manage">Manage</a></div>
	                </div>
        		<div class="psr-divider"></div>
        	        <div class="l-header">
                	        <div class="l-cell"><a href="/teams/testteam4">Test Team 4</a></div>
                        	<div class="l-cell"><b>4</b></div>
	                        <div class="l-cell"><b>55</b></div>
        	                <div class="l-cell"><a href="/teams/testteam4/manage">Manage</a></div>
	                </div>
        		<div class="psr-divider"></div>
        	        <div class="l-header">
                	        <div class="l-cell"><a href="/teams/testteam5">Test Team 5</a></div>
                        	<div class="l-cell"><b>4</b></div>
	                        <div class="l-cell"><b>55</b></div>
        	                <div class="l-cell"><a href="/teams/testteam5/manage">Manage</a></div>
	                </div>
        		<div class="psr-divider"></div>
        	        <div class="l-header">
                	        <div class="l-cell"><a href="/teams/testteam6">Test Team 6</a></div>
                        	<div class="l-cell"><b>4</b></div>
	                        <div class="l-cell"><b>55</b></div>
        	                <div class="l-cell"><a href="/teams/testteam6/manage">Manage</a></div>
	                </div>
        		<div class="psr-divider"></div>
        	        <div class="l-header">
                	        <div class="l-cell"><a href="/teams/testteam7">Test Team 7</a></div>
                        	<div class="l-cell"><b>4</b></div>
	                        <div class="l-cell"><b>55</b></div>
        	                <div class="l-cell"><a href="/teams/testteam7/manage">Manage</a></div>
	                </div>
        		<div class="psr-divider"></div>
        	        <div class="l-header">
                	        <div class="l-cell"><a href="/teams/testteam8">Test Team 8</a></div>
                        	<div class="l-cell"><b>4</b></div>
	                        <div class="l-cell"><b>55</b></div>
        	                <div class="l-cell"><a href="/teams/testteam8/manage">Manage</a></div>
	                </div>
        		<div class="psr-divider"></div>
		</div>
	</div>

</section>

