<?php
use \Components\Psrsearch\Helpers;

$this->css();
$this->js('search_view');
?>


<style>
input:invalid {
  border: 2px dashed red;
}

input:invalid:required {
  background-image: linear-gradient(to right, pink, lightgreen);
}

input:valid {
  border: 2px solid black;
}
</style>


<?php Helpers\Html::psrsearch_navbar('plots'); ?>

<article>
        <h1 class="light">Search</h1>

	<section class="flex light column">
		<h2>Search Plots</h2>

        	<div class="divider"></div>

		<form id="plotSearch" method="GET" action="/psrsearch/plots/view" autocomplete="off">
			<div class="row">
	       		        <div class="column form-group">
       			        	<div class="row">
               		       			<label for="plotid">Plot ID:</label>
						<input class="req" type="text" inputmode="numeric" id="plotid" name="id" rows="1" cols="30" placeholder="ex: 25"></input>
					</div>
	       		        	<div class="row">
						<label></label>
						<div class="empty-err-msg"><small>Please enter Plot ID</small></div>
					</div>
				</div>
			</div>
			<input name="submit" class="button" id="simplesearch" type="submit" value="Search Plots">
		</form>
	</section>

	<section class="flex light column last" id="composite">
		<h2>Composite Search</h2>

		<div class="divider"></div>

		<form id="compositeSearch" method="post" action="/psrsearch/search/composite">
			<div class="row">
				<div class="column" id="column-1">
					<div class="row form-group">
						<label for="ra-hr">RA:</label>
						<textarea class="AON" name="ra-hr" id="ra-hr" rows="1" cols="10" placeholder="hr"></textarea>
						<textarea class="AON" name="ra-min" id="ra-min" rows="1" cols="10" placeholder="min"></textarea>
      				  	</div>
					<div class="empty-err-msg"><small>Please enter both a Right Ascension and range</small></div>
					<div class="row">
						<label for="dec-deg">Dec:</label>
						<textarea class="AON" name="dec-deg" id="dec-deg" rows="1" cols="10" placeholder="deg"></textarea>
						<textarea class="AON" name="dec-min" id="dec-min" rows="1" cols="10" placeholder="min"></textarea>
       					</div>
					<div class="row">
						<label for="mjd-min">Min MJD:</label>
						<textarea name="mjd-min" id="mjd-min" rows="1" cols="30" placeholder="Min MJD (in days)"></textarea>
			        	</div>
					<div class="row">
						<label for="period-min">Min Period:</label>
						<textarea name="period-min" id="period-min" rows="1" cols="30" placeholder="Min Period (in ms)"></textarea>
			        	</div>
					<div class="row">
						<label for="dm-min">Min DM:</label>
						<textarea name="dm-min" id="dm-min" rows="1" cols="30" placeholder="Min DM (in pc/cc)"></textarea>
    				    	</div>
					<div class="row">
						<label for="chi2-min">Min Chi Square:</label>
						<textarea name="chi2-min" id="chi2-min" rows="1" cols="30" placeholder="Min Chi Square (in pc/cc)"></textarea>
		        		</div>
					<div class="row">
						<label for="start-date">Start Date:</label>
						<textarea name="start-date" id="start-date" rows="1" cols="30" placeholder=""></textarea>
     			   		</div>
					<div class="row">
						<label for="min-score">Min Score:</label>
						<textarea name="min-score" id="min-score" rows="1" cols="30" placeholder=""></textarea>
	    		    		</div>
					<div class="row checkboxes">
						<input name="exclude-pulsars" type="checkbox" id="exclude-pulsars" unchecked>
						<label class="left" for="exclude-pulsars">Exclude Known Pulsars</label>
        				</div>
				</div>

				<div class="column" id="column-2">

					<div class="row form-group">
						<label for="ra-range">RA Range:</label>
						<textarea class="AON" name="ra-range" id="ra-range" rows="1" cols="30" placeholder="RA Range (in min)"></textarea>
		        		</div>
					<div class="empty-err-msg"><small>Please enter both a Right Ascension and range</small></div>
					<div class="row">
						<label for="dec-range">Dec Range:</label>
						<textarea class="AON" name="dec-range" id="dec-range" rows="1" cols="30" placeholder="Dec Range (in min)"></textarea>
				        </div>
					<div class="row">
						<label for="mjd-max">Max MJD:</label>
						<textarea name="mjd-max" id="mjd-max" rows="1" cols="30" placeholder="Max MJD (in days)"></textarea>
			        	</div>
					<div class="row">
						<label for="period-max">Max Period:</label>
						<textarea name="period-max" id="period-max" rows="1" cols="30" placeholder="Max Period (in ms)"></textarea>
			        	</div>
					<div class="row">
						<label for="dm-max">Max DM:</label>
						<textarea name="dm-max" id="dm-max" rows="1" cols="30" placeholder="Max DM (in pc/cc)"></textarea>
	        			</div>
					<div class="row">
						<label for="chi2-max">Max Chi Square:</label>
						<textarea name="chi2-max" id="chi2-max" rows="1" cols="30" placeholder="Max Chi Square (in pc/cc)"></textarea>
				        </div>
					<div class="row">
						<label for="end-date">End Date:</label>
						<textarea name="end-date" id="end-date" rows="1" cols="30" placeholder=""></textarea>
				        </div>
					<div class="row checkboxes">
						<input name="exclude-rfi" type="checkbox" id="exclude-rfi" unchecked>
						<label class="left" for="exclude-rfi">Exclude RFI</label>
					</div>
				</div>
			</div>
               		<input class="button" name="search" id="complexsearch" type="submit" value="Search Plots">
		</form>

	</section>

</article>

