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
    margin-bottom: 1%;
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

.d-activity {
    display: flex;
    flex-direction: column;
    padding-left: 1%;
    padding-right: 1%;
}
    
.psr-section#composite {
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
    margin-top: 10px;
    margin-bottom: 10px;
    font-size: 0.65rem;
    font-weight: normal;
    font-family: 'Montserrat', sans-serif;
    height: 26px;
}

.s-main {
    display: flex;
    flex-direction: column;
}

.s-row {
    display: flex;
    flex-direction: row;
    padding-top: 5px;
    padding-bottom: 5px;
    font-size: 1em;
    color: black;
    padding-left: 1%;
    padding-right: 1%;
}

.s-row#searchb{ 
    justify-content: flex-start;
    padding-left: 0%;
    padding-right: 0%;
}
.s-row#csearchb  { 
    justify-content: flex-start;
    padding-left: 4%;
}

.s-cell {
    display: flex;
    flex-direction: row;
    align-items: center;
    width: 33%;
}

textarea {
    vertical-align: middle;
    background-color: white;
    resize: none;
}


label, .label-spacer {
    text-align: right;
    font-weight: bold;
    font-size: 0.8em;
    width: 20%;
    margin-right: 3%;
}

.l-checkbox {
    text-align: left;
    margin-top: 3%;
    margin-bottom: 3%;
    margin-left: 2%;
    width: fit-content;
}

</style>
<section class="psr-page">

<nav id='psr'>
	<div><a href="/psrsearch/dashboard">Dashboard</a></div>
	<div><a href="/psrsearch/plots">Plots</a></div>
	<div><a href="/psrsearch/activity">Activity</a></div>
	<div><a href="/psrsearch/teams">Teams</a></div>
	<div id="nav-active"><a href="/psrsearch/search">Search</a></div>
	<div><a href="/psrsearch/faq">FAQ</a></div>
</nav>

<div class="psr-header">
        <div class="psr-info"><p><b>Search</b></p></div>
</div>


<div class="psr-section" id="search">
        <div class="title-container">
                <div class="d-title">Search Plots</div>
        </div>
        <div class="psr-divider"></div>

        <div class="d-activity">
		<form id="plotSearch" method="POST" action="/psrsearch/plots/view">
		<div class="s-main">
			<div class="s-row">
        		        <div class="s-cell">
                        		<label for="plotid">Plot ID:</label>
					<textarea id="plotid" name="id" rows="1" cols="30" placeholder="ex: 25"></textarea>
				</div>
	                </div>
			<div class="s-row">
				<div class="s-cell" id="searchb">
					<div class="label-spacer"></div>
	               			<input type="submit" value="Search Plots">
				</div>
			</div>
		</div>
		</form>
        </div> 
</div>

<div class="psr-section" id="composite">
	<div class="title-container">
		<div class="d-title">Composite Search</div>
	</div>
	<div class="psr-divider"></div>

        <div class="d-activity">
		<form id="compositeSearch" method="post" action="/psrsearch/search/composite">
		<div class="s-main">
			<div class="s-row">
				<div class="s-cell">
					<label for="ra-hr">RA:</label>
					<textarea name="ra-hr" id="ra-hr" rows="1" cols="10" placeholder="hr"></textarea>
					<textarea name="ra-min" id="ra-min" rows="1" cols="10" placeholder="min"></textarea>
      			  	</div>
				<div class="s-cell">
					<label for="ra-range">RA Range:</label>
					<textarea name="ra-range" id="ra-range" rows="1" cols="30" placeholder="RA Range (in min)"></textarea>
		        	</div>
			</div>

			<div class="s-row">
				<div class="s-cell">
					<label for="dec-deg">Dec:</label>
					<textarea name="dec-deg" id="dec-deg" rows="1" cols="10" placeholder="deg"></textarea>
					<textarea name="dec-min" id="dec-min" rows="1" cols="10" placeholder="min"></textarea>
        			</div>
				<div class="s-cell">
					<label for="dec-range">Dec Range:</label>
					<textarea name="dec-range" id="dec-range" rows="1" cols="30" placeholder="Dec Range (in min)"></textarea>
			        </div>
			</div>
			<div class="s-row">
				<div class="s-cell">
					<label for="mjd-min">Min MJD:</label>
					<textarea name="mjd-min" id="mjd-min" rows="1" cols="30" placeholder="Min MJD (in days)"></textarea>
		        	</div>
				<div class="s-cell">
					<label for="mjd-max">Max MJD:</label>
					<textarea name="mjd-max" id="mjd-max" rows="1" cols="30" placeholder="Max MJD (in days)"></textarea>
			        </div>
			</div>
			<div class="s-row">
				<div class="s-cell">
					<label for="period-min">Min Period:</label>
					<textarea name="period-min" id="period-min" rows="1" cols="30" placeholder="Min Period (in ms)"></textarea>
		        	</div>
				<div class="s-cell">
					<label for="period-max">Max Period:</label>
					<textarea name="period-max" id="period-max" rows="1" cols="30" placeholder="Max Period (in ms)"></textarea>
		        	</div>
			</div>
			<div class="s-row">
				<div class="s-cell">
					<label for="dm-min">Min DM:</label>
					<textarea name="dm-min" id="dm-min" rows="1" cols="30" placeholder="Min DM (in pc/cc)"></textarea>
    			    	</div>
				<div class="s-cell">
					<label for="dm-max">Max DM:</label>
					<textarea name="dm-max" id="dm-max" rows="1" cols="30" placeholder="Max DM (in pc/cc)"></textarea>
		        	</div>
			</div>
			<div class="s-row">
				<div class="s-cell">
					<label for="chi2-min">Min Chi Square:</label>
					<textarea name="chi2-min" id="chi2-min" rows="1" cols="30" placeholder="Min Chi Square (in pc/cc)"></textarea>
	        		</div>
				<div class="s-cell">
					<label for="chi2-max">Max Chi Square:</label>
					<textarea name="chi2-max" id="chi2-max" rows="1" cols="30" placeholder="Max Chi Square (in pc/cc)"></textarea>
			        </div>
			</div>
			<div class="s-row">
				<div class="s-cell">
					<label for="start-date">Start Date:</label>
					<textarea name="start-date" id="start-date" rows="1" cols="30" placeholder=""></textarea>
     			   	</div>
				<div class="s-cell">
					<label for="end-date">End Date:</label>
					<textarea name="end-date" id="end-date" rows="1" cols="30" placeholder=""></textarea>
			        </div>
			</div>
			<div class="s-row">
				<div class="s-cell">
					<label for="min-score">Min Score:</label>
					<textarea name="min-score" id="min-score" rows="1" cols="30" placeholder=""></textarea>
	        		</div>
				<div class="s-cell">
		        	</div>
			</div>
			<div class="s-row">
				<div class="s-cell">
					<div class="label-spacer"></div>
					<input name="exclude-pulsars" type="checkbox" id="exclude-pulsars" unchecked>
					<label class='l-checkbox' for="exclude-pulsars">Exclude Known Pulsars</label>
        			</div>
				<div class="s-cell">
					<div class="label-spacer"></div>
					<input name="exclude-rfi" type="checkbox" id="exclude-rfi" unchecked>
					<label class='l-checkbox' fo="exclude-rfi">Exclude RFI</label>
			        </div>
			</div>
			<div class="s-row">
				<div class="s-cell" id="searchb">
					<div class="label-spacer"></div>
	               			<div class="d-button">Search</div>
				</div>
				<div class="s-cell">
				</div>
			</div>
		</div>
		</form>
	</div>
</div>

</section>

