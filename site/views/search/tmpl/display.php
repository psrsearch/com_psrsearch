<?php
use \Components\Psrsearch\Helpers;

$this->css()->css('chosen.min.css');
$this->js()->js('chosen.jquery.min.js')->js('search.js');
?>

<?php Helpers\Html::psrsearch_navbar('search'); ?>

	<div class="contentpane">               
        <div class="content-header">    
                <h2 class="light">Pulsar Candidate Search</h2>
        </div>                          

        <div class="contentpaneopen">   

			<section class="flex light column">

    		    <div class="row">
					<h3>Simple Search</h3>
				</div>
        		
				<div class="divider"></div>
			
				<form id="plotSearch" method="POST" autocomplete="on">
			
					<div class="row">
	       		       	<div class="column">
       			       		<div class="row align-center" title="Plot ID to lookup">
               	   				<label for="plotid">Plot ID:</label>
								<input class="req" type="text" inputmode="numeric" id="plotid" name="plotid" rows="1" cols="30" placeholder="ex: 25"></input>
							</div>
						</div>
					</div>

					<div class="row">
	       		       	<div class="column">
       			       		<div class="row align-center">
								<button id="simplesearch" name="submit" value="plotid">Search</button>
							</div>
						</div>
					</div>

					<?php echo Html::input('token'); ?>

				</form>

			</section>

			<section class="flex light column last">

               	<div class="row">
					<h3>Advanced Search</h3>
				</div>
			
				<div class="divider"></div>
			
				<form id="advancedSearch" method="POST" autocomplete="on" >

					<div class="row" id="surveys">
						<div class="column" id="column-1">
							<div class="form-group" title="Surveys to restrict search to">
								<div class="row align-center">
									<label for="survey_ids">Choose survey(s):</label>
									<select name="survey_ids[]" id="survey_ids" size=4 autocomplete="on" multiple>
									<?php foreach($this->surveys as $survey): ?>
	  									<option value="<?= $survey['survey_id']; ?>"> <?= $survey['title'];?> </option>
									<?php endforeach ?>
									</select>
								</div>
							</div>
						</div>
					</div>
				
					<div class="row">
						<div class="column" id="column-1">
							<div class="form-group" title="Right Acension (RA) is one of two coordinates which indicate where an object in space is located on the
celestial sphere. RA represents the longitude of the celestial sphere, ranges from 0 to 360 degrees, and is usually written in hours, minutes and seconds.">
								<div class="row align-center">
									<label for="ra-hr">RA:</label>
									<textarea class="AON" name="ra_hr" id="ra-hr" rows="1" cols="10" placeholder="hr"></textarea>
									<textarea class="AON" name="ra_min" id="ra-min" rows="1" cols="10" placeholder="min"></textarea>
      						  	</div>
							</div>
							<div class="form-group">
								<div class="row align-center" title="Declination (Dec) indicates where an object in space is located on the celestial sphere. 
Dec represents the latitude of the celestial sphere, ranges from -90 to +90 degrees, and is usually written in degrees, minutes and seconds.">
									<label for="dec-deg">Dec:</label>
									<textarea class="AON" name="dec_deg" id="dec-deg" rows="1" cols="10" placeholder="deg"></textarea>
									<textarea class="AON" name="dec_min" id="dec-min" rows="1" cols="10" placeholder="min"></textarea>
	       							</div>
							</div>
							<div class="form-group row align-center" title="Modified Julian Day (MJD) is the day on which the data were observed, using a date convention commonly used by astronomers. The MJD is the number of days that have passed since midnight on November 17, 1858.">
								<label for="mjd-min">Min MJD:</label>
								<textarea name="low_mjd" id="mjd-min" rows="1" cols="30" placeholder="Min MJD (in days)"></textarea>
			        		</div>
							<div class="form-group row align-center" title="The period is the inverse of the candidate frequency detected in the spectral analysis. For a pulsar, it should correspond to the amount of time it takes for one full rotation.">
								<label for="period-min">Min Period:</label>
								<textarea name="low_period" id="period-min" rows="1" cols="30" placeholder="Min Period (in ms)"></textarea>
				        	</div>
							<div class="form-group row align-center" title="The Dispersion Measure (or DM) represents the integrated column density of free electrons between an object in space and the telescope. It is measured from the time delay between the lowest and highest frequency channels.">
								<label for="dm-min">Min DM:</label>
								<textarea name="low_dm" id="dm-min" rows="1" cols="30" placeholder="Min DM (in pc/cc)"></textarea>
	    				   	</div>
							<div class="form-group row align-center" title="Chi-squared is a statistic denoting the significance of the pulse profile. Higher chi-squared values indicate that the profile is less consistent with noise and more likely to be a real signal.">
								<label for="chi2-min">Min Chi-Squared:</label>
								<textarea name="low_chi" id="chi2-min" rows="1" cols="30" placeholder="Min Chi Squared"></textarea>
		        			</div>
							<?php /* Adding UI element for DM0_ChiSqr_Comparison min */ ?>
							<div class="form-group row align-center">
								<label for="low_dm0_chisqr_comparison">dm0_chisqr_comparison:</label>
								<input type="text" id="low_dm0_chisqr_comparison" name="low_dm0_chisqr_comparison" placeholder="Min Value">
						    </div>
							<?php /* End UI element for DM0_ChiSqr_Comparison min */ ?>
							<?php /* Adding UI element for Known_RFI_freq_diff min */ ?>
							<div class="form-group row align-center">
								<label for="low_known_rfi_freq_diff">known_rfi_freq_diff:</label>
								<input type="text" id="low_known_rfi_freq_diff" name="low_known_rfi_freq_diff" placeholder="Min Value">
						    </div>
							<?php /* End UI element for Known_RFI_freq_diff min */ ?> 
							<?php /* Adding UI element for phase_wiggle_time min */ ?>
							<div class="form-group row align-center">
								<label for="low_phase_wiggle_time">phase_wiggle_time:</label>
								<input type="text" id="low_phase_wiggle_time" name="low_phase_wiggle_time" placeholder="Min Value">
					    	</div>
							<?php /* End UI element for phase_wiggle_time min */ ?> 
							<?php /* Adding UI element for phase_wiggle_freq min */ ?>
							<div class="form-group row align-center">
								<label for="low_phase_wiggle_freq">phase_wiggle_freq:</label>
								<input type="text" id="low_phase_wiggle_freq" name="low_phase_wiggle_freq" placeholder="Min Value">
						    </div>
							<?php /* End UI element for phase_wiggle_time min */ ?> 
							<?php /* Adding UI element for UBC_AI min */ ?>
							<div class="form-group row align-center">
								<label for="low_ubc_ai">ubc_ai:</label>
								<input type="text" id="low_ubc_ai" name="low_ubc_ai" placeholder="Min Value">
						    </div>
							<?php /* End UI element for UBC_AI min */ ?> 
							<?php /* Adding UI element for UBC_AI_V2 min */ ?>
							<div class="form-group row align-center">
								<label for="low_ubc_ai_v2">ubc_ai_v2:</label>
								<input type="text" id="low_ubc_ai_v2" name="low_ubc_ai_v2" placeholder="Min Value">
						    </div>
							<?php /* End UI element for UBC_AI_V2 min */ ?> 
							<?php /* Adding UI element for PEACE min */ ?>
							<div class="form-group row align-center">
								<label for="low_peace">PEACE Score:</label>
								<input type="text" id="low_peace" name="low_peace" placeholder="Min Value">
						    </div>
							<?php /* End UI element for PEACE min */ ?> 
						</div>

						<div class="column start" id="column-2a">
							<div class="form-group" title="Right Acension (RA) is one of two coordinates which indicate where an object in space is located on the
celestial sphere. RA represents the longitude of the celestial sphere, ranges from 0 to 360 degrees, and is usually written in hours, minutes and seconds.">
								<div class="row align-center">
									<label for="ra-range">RA Range:</label>
									<textarea class="AON" name="RArange" id="ra-range" rows="1" cols="30" placeholder="RA Range (in min) [Default: 60]"></textarea>
		        				</div>
							</div>
							<div class="form-group" title="Declination (Dec) indicates where an object in space is located on the celestial sphere. 
Dec represents the latitude of the celestial sphere, ranges from -90 to +90 degrees, and is usually written in degrees, minutes and seconds.">
								<div class="row align-center">
									<label for="dec-range">Dec Range:</label>
									<textarea class="AON" name="Decrange" id="dec-range" rows="1" cols="30" placeholder="Dec Range (in min) [Default: 60]"></textarea>
						        </div>
							</div>
							<div class="form-group row align-center" title="Modified Julian Day (MJD) is the day on which the data were observed, using a date convention commonly used by astronomers. The MJD is the number of days that have passed since midnight on November 17, 1858.">
								<label for="mjd-max">Max MJD:</label>
								<textarea name="upp_mjd" id="mjd-max" rows="1" cols="30" placeholder="Max MJD (in days)"></textarea>
			        		</div>
							<div class="form-group row align-center" title="The period is the inverse of the candidate frequency detected in the spectral analysis. For a pulsar, it should correspond to the amount of time it takes for one full rotation.">
								<label for="period-max">Max Period:</label>
								<textarea name="upp_period" id="period-max" rows="1" cols="30" placeholder="Max Period (in ms)"></textarea>
				        	</div>
							<div class="form-group row align-center" title="The Dispersion Measure (or DM) represents the integrated column density of free electrons between an object in space and the telescope. It is measured from the time delay between the lowest and highest frequency channels.">
								<label for="dm-max">Max DM:</label>
								<textarea name="upp_dm" id="dm-max" rows="1" cols="30" placeholder="Max DM (in pc/cc)"></textarea>
		        			</div>
							<div class="form-group row align-center" title="Chi-squared is a statistic denoting the significance of the pulse profile. Higher chi-squared values indicate that the profile is less consistent with noise and more likely to be a real signal.">
								<label for="chi2-max">Max Chi-Squared:</label>
								<textarea name="upp_chi" id="chi2-max" rows="1" cols="30" placeholder="Max Chi Squared"></textarea>
					        </div>
							<?php /* Adding UI element for DM0_ChiSqr_Comparison max */ ?>
							<div class="form-group row align-center">
								<label for="upp_dm0_chisqr_comparison">dm0_chisqr_comparison:</label>
								<input type="text" id="upp_dm0_chisqr_comparison" name="upp_dm0_chisqr_comparison" placeholder="Max Value">
						    </div>
							<?php /* End UI element for DM0_ChiSqr_Comparison max */ ?>
							<?php /* Adding UI element for Known_RFI_freq_diff max */ ?>
							<div class="form-group row align-center">
								<label for="upp_known_rfi_freq_diff">known_rfi_freq diff:</label>
								<input type="text" id="upp_known_rfi_freq_diff" name="upp_known_rfi_freq_diff" placeholder="Max Value">
					    	</div>
							<?php /* End UI element for Known_RFI_freq_diff max */ ?> 
							<?php /* Adding UI element for phase_wiggle_time min */ ?>
							<div class="form-group row align-center">
								<label for="upp_phase_wiggle_time">phase_wiggle_time:</label>
								<input type="text" id="upp_phase_wiggle_time" name="upp_phase_wiggle_time" placeholder="Max Value">
						    </div>
							<?php /* End UI element for phase_wiggle_time max */ ?> 
							<?php /* Adding UI element for phase_wiggle_freq max */ ?>
							<div class="form-group row align-center">
								<label for="upp_phase_wiggle_freq">phase_wiggle_freq:</label>
								<input type="text" id="upp_phase_wiggle_freq" name="upp_phase_wiggle_freq" placeholder="Max Value">
					    	</div>
							<?php /* End UI element for phase_wiggle_freq max */ ?> 
							<?php /* Adding UI element for UBC_AI max */ ?>
							<div class="form-group row align-center">
								<label for="upp_ubc_ai">ubc_ai:</label>
								<input type="text" id="upp_ubc_ai" name="upp_ubc_ai" placeholder="Max Value">
						    </div>
							<?php /* End UI element for UBC_AI max */ ?> 
							<?php /* Adding UI element for UBC_AI_V2 max */ ?>
							<div class="form-group row align-center">
								<label for="upp_ubc_ai_v2">ubc_ai_v2:</label>
								<input type="text" id="upp_ubc_ai_v2" name="upp_ubc_ai_v2" placeholder="Max Value">
						    </div>
							<?php /* End UI element UBC_AI_V2 max */ ?> 
							<?php /* Adding UI element for PEACE max */ ?>
							<div class="form-group row align-center">
								<label for="upp_peace">PEACE Score:</label>
								<input type="text" id="upp_peace" name="upp_peace" placeholder="Max Value">
						    </div>
							<?php /* End UI element for PEACE max */ ?> 
						</div>
					</div>

					<div class="column">
						<div class="row">
							<div class="form-group row">
								<label for="exclude_prepfold">Exclude Prepfold Plots:</label>
								<input name="exclude_prepfold" type="checkbox" id="exclude_prepfold" unchecked>
							</div>
						</div>
					</div>

					<div class="column">
						<div class="row">
							<div class="form-group row">
								<label for="exclude_singlepulse">Exclude Single Pulse Plots:</label>
								<input name="exclude_singlepulse" type="checkbox" id="exclude_singlepulse" unchecked>
							</div>
						</div>
					</div>

					<div class="column">
						<div class="row">
							<div class="row">
								<fieldset id="restrict">
									<legend>Restrict Search To</legend>
									<div class="row" title="Plots that have received the required number of grades">
										<input type="checkbox" id="finished_filter" name="include_finished" value="1">
										<label for="finished_filter">Graded Plots (Finished)</label>
									</div>
									<div class="row" title="Plots that have received grades, but less than the required number">
										<input type="checkbox" id="unfinished_filter" name="include_unfinished" value="1">
										<label for="unfinished_filter">Graded Plots (Unfinished)</label>
									</div>
									<div class="row" title="Plots that have received no grades">
										<input type="checkbox" id="ungraded_filter" name="include_ungraded" value="1">
										<label for="ungraded_filter">Ungraded Plots</label>
									</div>
								</fieldset>
							</div>
						</div>
					</div>

					<div class="column">
						<div class="row">
							<div class="row">

								<fieldset>
									<legend>Search Graded Plots</legend>
									<div class="row">
										<div class="form-group row align-center">
											<label for="search_scores">Plot-type</label>
											<select>
												<option>Select Plot-Type</option>
												<option>Periodicity/Prepfold Plots</option>
												<option>Singlepulse Plots</option>
											</select>
										</div>
									</div>

									<div class="row">
										<div class="form-group row align-center">
											<label for="low_score">Min Score:</label>
											<textarea name="low_score" id="low_score" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
										</div>

										<div class="form-group row align-center">
											<label for="upp_score">Max Score:</label>
											<textarea name="upp_score" id="upp_score" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
										</div>
									</div>

									<div class="row">
										<div class="form-group row align-center" title="Limit search to plots graded on or after this date">
											<label for="start_date">Start Date:</label>
											<textarea id="start_date" name="start_date" cols="30"></textarea>
			     					   	</div>
										<div class="form-group row align-center" title="Limit search to plots graded on or before this date">
											<label for="end_date">End Date:</label>
											<textarea id="end_date" name="end_date" cols="30"></textarea>
						    			</div>
									</div>

									<fieldset id="search_prepfold">
										<legend>Periodicty/Prepfold Plot Scores</legend>

										<div class="row">
											<div class="form-group row align-center">
												<label for="low_profile">Min Profile:</label>
												<textarea name="low_profile" id="low_profile" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>

											<div class="form-group  row align-center">
												<label for="upp_profile">Max Profile:</label>
												<textarea name="upp_profile" id="upp_profile" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>
										</div>

										<div class="row">
											<div class="form-group row align-center">
												<label for="low_subints">Min Subints:</label>
												<textarea name="low_subints" id="low_subints" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>

											<div class="form-group row align-center">
												<label for="upp_subints">Max Subints:</label>
												<textarea name="upp_subints" id="upp_subints" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>
										</div>

										<div class="row">
											<div class="form-group row align-center">
												<label for="low_subbands">Min Subbands:</label>
												<textarea name="low_subbands" id="low_subints" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>

											<div class="form-group row align-center">
												<label for="upp_subbands">Max Subbands:</label>
												<textarea name="upp_subbands" id="upp_subbands" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>
										</div>

										<div class="row">
											<div class="form-group row align-center">
												<label for="low_dmcurve">Min DMcurve:</label>
												<textarea name="low_dmcurve" id="low_dmcurve" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>

											<div class="form-group row align-center">
												<label for="upp_dmcurve">Max DMcurve:</label>
												<textarea name="upp_dmcurve" id="upp_dmcurve" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>
										</div>
									</fieldset>

									<fieldset id="search_singlepulse">
										<legend>Single Pulse Plot Scores</legend>

										<div class="row">
											<div class="form-group row align-center">
												<label for="low_snrhisto">Min SNRhisto:</label>
												<textarea name="low_snrhisto" id="low_snrhisto" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>

											<div class="form-group row align-center">
												<label for="upp_snrhisto">Max SNRhisto:</label>
												<textarea name="upp_snrhisto" id="upp_snrhisto" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>
										</div>

										<div class="row">
											<div class="form-group row align-center">
												<label for="low_dmhisto">Min DMhisto:</label>
												<textarea name="low_dmhisto" id="low_dmhisto" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>

											<div class="form-group row align-center">
												<label for="upp_dmhisto">Max DMhisto:</label>
												<textarea name="upp_dmhisto" id="upp_dmhisto" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>
										</div>

										<div class="row">
											<div class="form-group row align-center">
												<label for="low_sigmadm">Min SigmaDM:</label>
												<textarea name="low_sigmadm" id="low_sigmadm" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>

											<div class="form-group row align-center">
												<label for="upp_sigmadm">Max SigmaDM:</label>
												<textarea name="upp_sigmadm" id="upp_sigmadm" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>
										</div>

										<div class="row">
											<div class="form-group row align-center">
												<label for="low_dmtime">Min DMtime:</label>
												<textarea name="low_dmtime" id="low_dmtime" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>

											<div class="form-group row align-center">
												<label for="upp_dmtime">Max DMtime:</label>
												<textarea name="upp_dmtime" id="upp_dmtime" rows="1" cols="30" placeholder="score (between 4 and 12)"></textarea>
											</div>
										</div>
									</fieldset>

									<div class="column">
										<div class="row">
											<div class="form-group row">
												<label class="left" for="exclude_rfi">Exclude RFI</label>
												<input name="exclude_rfi" type="checkbox" id="exclude_rfi" unchecked>
											</div>
										</div>
									</div>

									<div class="column">
										<div class="row">
											<div class="form-group row">
												<label class="left" for="exclude_noise">Exclude Noise</label>
												<input name="exclude_noise" type="checkbox" id="exclude_noise" unchecked>
											</div>
										</div>
									</div>

									<div class="column">
										<div class="row">
											<div class="form-group row">
												<label class="left" for="exclude_maybe">Exclude Maybe Pulsars</label>
												<input name="exclude_maybe" type="checkbox" id="exclude_maybe" unchecked>
											</div>
										</div>
									</div>

									<div class="column">
										<div class="row">
											<div class="form-group row">
												<label class="left" for="exclude_known">Exclude Known Pulsars</label>
												<input name="exclude_known" type="checkbox" id="exclude_known" unchecked>
											</div>
										</div>
									</div>

									<div class="column">
										<div class="row">
											<div class="form-group row">
												<label class="left" for="exclude_new">Exclude New Pulsars</label>
												<input name="exclude_new" type="checkbox" id="exclude_new" unchecked>
											</div>
										</div>
									</div>

									<div class="column">
										<div class="row">
											<div class="form-group row">
												<label for="known">Known Pulsar:</label>
												<textarea name="known" id="known" rows="1" cols="30" placeholder="pulsar name JXXXXXX"></textarea>
											</div>
										</div>
									</div>
	
									<?php if (0): ?>
									<div class="column">
										<div class="row">
											<div class="form-group row">
												<label class="left" for="expert_grade">Expert Graded</label>
												<input name="expert_grade" type="checkbox" id="expert_grade" unchecked>
											</div>
										</div>
									</div>
									<?php endif; ?>

	
									<div class="column">
										<div class="row">
											<div class="form-group row align-center">
												<label for="team">Team Graded:</label>
												<textarea name="team" id="team" rows="1" cols="30" placeholder="name/id of team graded"></textarea>
												<label for="myteam"> or My Team:</label>
												<input name="myteam" id="myteam"  type="checkbox" unchecked>
											</div>
										</div>
									</div>

									<div class="column">
										<div class="row">
											<div class="form-group row align-center">
												<label for="member">Member Graded:</label>
												<textarea name="member" id="member" rows="1" cols="30" placeholder="name/id of member graded"></textarea>
												<label for="me"> or Me:</label>
												<input name="me" id="me"  type="checkbox" unchecked>
											</div>
										</div>
									</div>

									<fieldset>
										<legend>Search what type of scores</legend>

										<div class="column" title="Averaged/Consensus grades">
											<div class="row">
												<div class="form-group row align-center">
													<label for="search_aggregate_scores">Aggregated Grades</label>
													<input type="radio" id="search_aggregate_scores" name="search_scores" value="aggregate">
												</div>
											</div>
										</div>

										<div class="column">
											<div class="row">
												<div class="form-group row align-center">
													<label for="search_individual_scores">Individual Grades</label>
													<input type="radio" id="search_individual_scores" name="search_scores" value="individual">
												</div>
											</div>
										</div>
									</fieldset>

								</fieldset>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="column">
							<div class="row align-center">
								<button id="complexsearch" name="submit" value="plotsearch">Search Plots</button>
							</div>
						</div>
					</div>

				<?php echo Html::input('token'); ?>
				</form>
			</section>

		</div>

	</div>
