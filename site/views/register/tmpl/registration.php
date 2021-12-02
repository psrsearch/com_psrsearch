<?php

$this->css()->css("http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css");
$this->js('register.js');

?>

<div class="contentpane">
	<div class="content-header">
		<h2>Pulsar Search Registration</h2>
        </div>
        <div class="contentpaneopen">
		<?php if ($this->required): ?>
        	<section class="flex row light" id="register">
			<div class="flex row">
			<p><strong>In order to use the Pulsar Search Application you must register to use the application 
			to indicate what role you want to take and/or what school/team you are with.</strong></p>
			</div>
		</section>
		<?php endif; ?>
	        <section class="flex row light last" id="register">
			<div class="flex column" id="form">
        	        	<strong><u><?php echo($this->firstName . " " . $this->lastName);?></u></strong>
	                	<strong><u><?php echo($this->email);?></u></strong>
				<p>What role would you like to register for?</p>
		        	<nav class="register">
					<div class="register-member" onClick="registerAs()">
						<input type="radio" name="type" value="student" id="student">
						<label for="student">Team Member</label>
					</div>
					<div class="register-member" onClick="registerAs()">
						<input type="radio" name="type" value="teacher" id="teacher">
						<label for="teacher">Team Leader</label>
					</div>
					<!--
					<div class="register-member" onClick="registerAs()">
						<input type="radio" name="type" value="astronomer" id="astronomer">
						<label for="astronomer">Astronomer</label>
					</div>
					<div class="register-member" onClick="registerAs()">
						<input type="radio" name="type" value="mentor" id="mentor">
						<label for="mentor">Mentor</label>
					</div>
					-->
				</nav>
        			<div id="register-student" hidden>
                			<div>
						<p>If you do not see your school in the list please contact your team sponsor. They will need to register first to create a school entry as well as a team.</p>
						<p>If you have been unable to secure a team sponsor and will be working independently please choose "Green Bank Observatry" as your school with "GBScience" as your team.</p>
					</div>
					<form method="POST" id="student-form">
						<div class="flex row nomargin">
							<label for="school-select-student">School Name</label>
							<select required name="sch_id" id="school-select-student" oninput="student_input(event)">
								<option value="" selected>--Please choose an option--</option>
								<?php foreach ($this->schools as $item): ?>
								<option value="<?= $item['school_id'] ?>"><?= $item['schoolname'] ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="flex row nomargin">
							<label for="school-rank">Rank</label>
							<select required disabled name="rank" id="school-rank" oninput="student_input(event)">
								<option value="" disabled selected>--Please choose an option--</option>
								<option value="5">middle school</option>
								<option value="1">freshman</option>
								<option value="2">sophomore</option>
								<option value="3">junior</option>
								<option value="4">senior</option>
							</select>
						</div>
						<div class="flex row nomargin">
							<label for="school-team">Team</label>
							<select required disabled name="team_id" id="school-team" oninput="student_input(event)">
								<option value="" disabled selected>--Please choose an option--</option>
							</select>
						</div>
						<div class="column nomargin">
							<label id="birthday" for="datepicker">Your Birthday (mm/dd/yyyy)</label>
				        	        <input required type="text" name="birthdate" size="40" id="datepicker" oninput="student_input(event)">
						</div>
						<button id="submit-student" name="member_type" value="student" hidden>Register as a Team Member</button>
					</form>
			        </div>
		        	<div id="register-teacher" hidden>
					<form method="POST" id="teacher-form">
						<label for="school-select">School Name</label>
						<select required name="sch_id" id="school-select" onChange="selectschool(event)">
							<option value="" disabled selected>--Please choose an option--</option>
							<option value="other">-OTHER-</option>
							<?php foreach ($this->schools as $item): ?>
								<option value="<?= $item['school_id'] ?>"><?= $item['schoolname'] ?></option>
							<?php endforeach; ?>
						</select>
			                	<p>Can't find your school in the list? <a href="#schoolinfo" onClick="return newschool(event)">Add a new school.</a></p>
						<div id="schoolinfo" hidden>
							<label for="school-name">Your school name</label>
					                <textarea name="newschool_name" id="school-name" rows="1" cols="40" oninput="newschool_input()" ></textarea>
        					        <label for="school-address">Your School Address</label>
                					<textarea name="newschool_address" id="school-address" rows="4" cols="40" oninput="newschool_input()"></textarea>
						</div>
						<button id="submit-teacher" name="member_type" value="teacher" hidden>Register as a Team Leader</button>
					</form>
			        </div>
        			<div id="register-astronomer" hidden>
					<form method="POST" id="astronomer-form">
						<button id="submit-astronomer" name="member_type" value="astronomer">Register as an Astronomer</button>
					</form>
		       		</div>
		        	<div id="register-mentor" hidden>
					<form method="POST" id="mentor-form">
						<div class="flex column nomargin">
							<label for="hub-select-mentor">Hub Name</label>
							<select required name="hub" id="hub-select-mentor" oninput="hubselected()">
								<option value="" selected>--Please choose one--</option>
								<?php foreach ($this->hubs as $item): ?>
								<option value="<?= $item['hub_id'] ?>"><?= $item['hubname'] ?></option>
								<?php endforeach; ?>
							</select>
							<button id="submit-mentor" name="member_type" value="mentor" hidden>Register as a Mentor</button>
						</div>
					</form>
	   		     </div>
			</div>
			<div class="pulsarbg" id="help-none"></div>
			<div id="help-student" hidden>
				<div class="flex column">
					<p>Thank you for your interest in the Pulsar Search Collaboratory! Please complete this short application to participate in a 6 session online workshop to get you ready to analyze pulsar data. The course will consist of a weekly live webchat, followed by a "homework assignment" you can complete each week. Expect to spend two hours/week including the webchat. At the end of the workshop you will have two test sets of data to analyze. Once you master those tests, you will be a full member of the PSC, and gain access to raw data to analyze.</p>
					<p>If you have any questions about the application process, please contact Sue Ann at sheather@nrao.edu, NRAO, PO Box 2, Green Bank, WV 24944, phone 304-456-2209</p>
					<p>Thanks!</p>
					<p>Harsha Blumer - West Virginia University</p>
					<p>Sue Ann Heatherly - NRAO-Green Bank</p>
					<p>Maura McLaughlin - West Virginia University</p>
				</div>
			</div>
			<div class="pulsarbg" id="help-teacher" hidden></div>
			<div class="pulsarbg" id="help-mentor" hidden></div>
			<div class="pulsarbg" id="help-astronomer" hidden></div>
		</section>
	</div>
</div>

