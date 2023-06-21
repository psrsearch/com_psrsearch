<?php
$this->css();
$this->js('register.js');
?>

<div class="contentpane">

    <div class="contentpaneopen">

		<section class="flex row light">

			<div class="flex column  space-between" id="form">

				<fieldset>
					<legend>Register for what role?</legend>
					<ul class="register">
						<li class="register-member" onClick="registerAs()">
							<input type="radio" name="type" value="student" id="student" />
							<label for="student">
								<b>Team Member</b>
								<p>Researchers, students or other participants who join a PSRsearch team to access the Pulsar Search Database and candidate viewer.</p>
							</label>
						</li>
						<li class="register-member" onClick="registerAs()">
							<input type="radio" name="type" value="teacher" id="teacher">
							<label for="teacher">
								<b>Team Leader</b>
								<p>Researchers, students or other participants who wish to create and lead PSRsearch teams</p>
							</label>
						</li>
					</ul>
				</fieldset>
				
				<form method="POST" id="student-form" hidden>
					<div class="flex column space-between">
						<div>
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
									<option value="5">Middle School</option>
									<option value="1">High School Freshman</option>
									<option value="2">High School Sophomore</option>
									<option value="3">High School Junior</option>
									<option value="4">High School Senior</option>
									<option value="0">Not Applicable</option>
								</select>
							</div>

							<div class="flex row nomargin">
								<label for="school-team">Team</label>
								<select required disabled name="team_id" id="school-team" oninput="student_input(event)">
									<option value="" disabled selected>--Please choose an option--</option>
								</select>
							</div>
						</div>

						<div class="flex row space-between">
							<div class="flex row">
								<input required type="checkbox" name="birthdate" oninput="student_input(event)" oninvalid="this.setCustomValidity('You must be at least 13 years old to register')">
								<label id="birthday" for="age">I am 13 years of age or older</label>
							</div>
							<div>
								<button id="submit-teacher" name="action" value="register-student">Register</button>
								<button id="cancel-teacher" name="action" value="cancel" formnovalidate>Cancel</button>
							</div>
						</div>
					</div>
					<input type="hidden" name="member_type" value="student" />

					<?php echo Html::input('token'); ?>
				</form>

				<form method="POST" id="teacher-form" hidden>
					<div class="flex column space-between">
						<div>
							<div>
								<label for="school-select">Organization Name</label>
								<select required name="sch_id" id="school-select" onChange="selectschool(event)">
									<option value="" disabled selected>--Please choose an option--</option>
									<option value="other">-OTHER-</option>
									<?php foreach ($this->schools as $item): ?>
										<option value="<?= $item['school_id'] ?>"><?= $item['schoolname'] ?></option>
									<?php endforeach; ?>
								</select>
							</div>

							<p>Can't find your organization in the list? <a href="#schoolinfo" onClick="return newschool(event)">Add a new organization.</a></p>

							<div id="schoolinfo" hidden>
								<label for="school-name">Your organization name</label>
								<textarea name="newschool_name" id="school-name" rows="1" cols="40"></textarea>
								<label for="school-address">Your Organization Address</label>
								<textarea name="newschool_address" id="school-address" rows="3" cols="40""></textarea>
							</div>
					
						</div>

						<div class="flex row space-between">
							<div class="flex row">
								<input required type="checkbox" name="over13" oninput="student_input(event)" oninvalid="this.setCustomValidity('You must be at least 13 years old to register')">
								<label id="birthday" for="age">I am 13 years of age or older</label>
							</div>

							<div>
								<button id="submit-teacher" name="action" value="register-teacher">Register</button>
								<button id="cancel-teacher" name="action" value="cancel" formnovalidate>Cancel</button>
							</div>
						</div>

					</div>
					<input type="hidden" name="member_type" value="teacher" />

					<?php echo Html::input('token'); ?>
				</form>
			</div>
			
			<div class="flex column pulsarbg">
				<?= $this->message ?>

				<div class="flex panel2" id="help-none">
					<div class="flex column">
						<p>Thank you for your interest in the Pulsar Science Collaboratory's pulsar search database and candidate viewer! 
						</p>

						<p>If you are not already working with a PSRsearch team and aren't sure what you need to do,
						please contact Maura McLaughlin for more information at <a href="mailto:maura.mclaughlin@mail.wvu.edu">maura.mclaughlin@mail.wvu.edu</a>.
						</p>
					</div>
				</div>

				<div class="flex panel2" id="help-student" hidden>
					<div class="flex column">
						<p><strong>Team Members</strong> can search for and analyze pulsar candidate data from available pulsar search surveys. 
							Before you can begin, a team leader will have to approve your request to join the team. 
							At which time you may join a pulsar search survey and begin to work. Depending on your team and the surveys 
							you use, you may be required to complete an online course and/or certification process to ensure you
							are properly trained.</p>
						<p>If you will be working independently please choose <strong>Green Bank Observatory</strong> as your organization with <strong>GBScience</strong> as your team.
						Or contact Maura McLaughlin at <a href="mailto:maura.mclaughlin@mail.wvu.edu">maura.mclaughlin@mail.wvu.edu</a> for more information about accessing PSRsearch.</p>
					</div>
				</div>

				<div class="flex panel2" id="help-teacher" hidden>
					<div class="flex column">
					<p><strong>Team Leaders</strong> can create PSRsearch teams and approve new Team Members and monitor their activity and progress.
							Before you can create a team a PSRsearch administrator will have to approve your request for this role.
							At which time you may go to the teams section of PSRsearch and create a new team.</p>
						<p>If you do not see your organization in the list please enter the requested information about your organization.</p>
						<p>Please contact Maura McLaughlin at <a href="mailto:maura.mclaughlin@mail.wvu.edu">maura.mclaughlin@mail.wvu.edu</a> for more information about 
						creating and running a team on PSRsearch.</p>
					</div>
				</div>
			</div>
		</section>
	</div>
</div>

