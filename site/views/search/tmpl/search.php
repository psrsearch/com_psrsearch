<?php
use \Components\Psrsearch\Helpers;

$this->css()->css("http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css");

$this->js('search_view');
?>

<?php Helpers\Html::psrsearch_navbar('search'); ?>

<div class="contentpane">               
        <div class="content-header">    
                <h2 class="light">Search</h2>
        </div>                          
        <div class="contentpaneopen">   
		<section class="flex light column">
        	        <div class="row space-between">
				<h3>Search Plots</h3>
			</div>
        		<div class="divider"></div>
			<form id="plotSearch" method="POST" autocomplete="off">
				<div class="row">
	       		        	<div class="column form-group">
       			        		<div class="row align-center">
               		       				<label for="plotid">Plot ID:</label>
							<input class="req" type="text" inputmode="numeric" id="plotid" name="id" rows="1" cols="30" placeholder="ex: 25"></input>
						</div>
						<div class="empty-err-msg"><small>Please enter Plot ID</small></div>
					</div>
				</div>
				<button id="simplesearch" name="submit" value="plotid">Search Plots</button>
			</form>
		</section>
		<section class="flex light column last">
                	<div class="row space-between">
				<h3>Composite Search</h3>
			</div>
			<div class="divider"></div>
			<form id="compositeSearch" method="POST" autocomplete="off" >
				<div class="row">
					<div class="column" id="column-1">
						<div class="form-group">
							<div class="row align-center">
								<label for="ra-hr">RA:</label>
								<textarea class="AON" name="ra_hr" id="ra-hr" rows="1" cols="10" placeholder="hr"></textarea>
								<textarea class="AON" name="ra_min" id="ra-min" rows="1" cols="10" placeholder="min"></textarea>
      						  	</div>
							<div class="empty-err-msg"><small>Please enter a valid Right Ascension</small></div>
						</div>
						<div class="form-group">
							<div class="row align-center">
								<label for="dec-deg">Dec:</label>
								<textarea class="AON" name="dec_deg" id="dec-deg" rows="1" cols="10" placeholder="deg"></textarea>
								<textarea class="AON" name="dec_min" id="dec-min" rows="1" cols="10" placeholder="min"></textarea>
	       						</div>
							<div class="empty-err-msg"><small>Please enter a valid Declination</small></div>
						</div>
						<div class="row align-center">
							<label for="mjd-min">Min MJD:</label>
							<textarea name="low_mjd" id="mjd-min" rows="1" cols="30" placeholder="Min MJD (in days)"></textarea>
			        		</div>
						<div class="row align-center">
							<label for="period-min">Min Period:</label>
							<textarea name="low_period" id="period-min" rows="1" cols="30" placeholder="Min Period (in ms)"></textarea>
				        	</div>
						<div class="row align-center">
							<label for="dm-min">Min DM:</label>
							<textarea name="low_dm" id="dm-min" rows="1" cols="30" placeholder="Min DM (in pc/cc)"></textarea>
	    				    	</div>
						<div class="row align-center">
							<label for="chi2-min">Min Chi Square:</label>
							<textarea name="low_chi" id="chi2-min" rows="1" cols="30" placeholder="Min Chi Square (in pc/cc)"></textarea>
		        			</div>
						<div class="row align-center">
							<label for="startDate">Start Date:</label>
							<input type="text" id="startDate" name="start_date">
     				   		</div>
						<div class="row align-center">
							<label for="min-score">Min Score:</label>
							<textarea name="min_score" id="score" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
	    		    			</div>
						<div class="row checkboxes align-center">
							<input name="exclude_pulsars" type="checkbox" id="exclude-pulsars" unchecked>
							<label class="left" for="exclude-pulsars">Exclude Known Pulsars</label>
        					</div>
					</div>
					<div class="column start" id="column-2">
						<div class="form-group">
							<div class="row align-center">
								<label for="ra-range">RA Range:</label>
								<textarea class="AON" name="RArange" id="ra-range" rows="1" cols="30" placeholder="RA Range (in min)"></textarea>
		        				</div>
							<div class="empty-err-msg"><small>Please enter a valid Right Ascension range</small></div>
						</div>
						<div class="form-group">
							<div class="row align-center">
								<label for="dec-range">Dec Range:</label>
								<textarea class="AON" name="Decrange" id="dec-range" rows="1" cols="30" placeholder="Dec Range (in min)"></textarea>
						        </div>
							<div class="empty-err-msg"><small>Please enter a valid Declination range</small></div>
						</div>
						<div class="row align-center">
							<label for="mjd-max">Max MJD:</label>
							<textarea name="upp_mjd" id="mjd-max" rows="1" cols="30" placeholder="Max MJD (in days)"></textarea>
			        		</div>
						<div class="row align-center">
							<label for="period-max">Max Period:</label>
							<textarea name="upp_period" id="period-max" rows="1" cols="30" placeholder="Max Period (in ms)"></textarea>
				        	</div>
						<div class="row align-center">
							<label for="dm-max">Max DM:</label>
							<textarea name="upp_dm" id="dm-max" rows="1" cols="30" placeholder="Max DM (in pc/cc)"></textarea>
		        			</div>
						<div class="row align-center">
							<label for="chi2-max">Max Chi Square:</label>
							<textarea name="upp_chi" id="chi2-max" rows="1" cols="30" placeholder="Max Chi Square (in pc/cc)"></textarea>
					        </div>
						<div class="row align-center">
							<label for="endDate">End Date:</label>
							<input type="text" id="endDate" name="start-date">
					        </div>
						<div class="row checkboxes align-center">
							<input name="exclude_rfi" type="checkbox" id="exclude-rfi" unchecked>
							<label class="left" for="exclude-rfi">Exclude RFI</label>
						</div>
					</div>
				</div>
				<input type="hidden" name="searchKind" value="simple" ?>
				<button id="complexsearch" name="submit" value="plotsearch">Search Plots</button>
			</form>
		</section>
	</div>
</div>

