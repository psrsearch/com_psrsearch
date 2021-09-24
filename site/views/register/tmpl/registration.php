<?php

$this->css()->css("http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css");
$this->js('register.js');

?>

<article>

        <h1 class="light">Pulsar Search Registration</h1>

        <section class="flex row light last" id="register">

		<div class="flex column" id="form">
        	        <strong><u><?php echo($this->firstName . " " . $this->lastName);?></u></strong>
                	<strong><u><?php echo($this->email);?></u></strong>
			<p>What role would you like to register for?</p>

		        <nav class="register">
				<div class="register-member" onClick="registerAs(event,'student')">
					<input type="radio" name="type" id="student" checked>
					<label for="student">Student</label>
				</div>
				<div class="register-member" onClick="registerAs(event,'teacher')">
					<input type="radio" name="type" id="teacher" checked>
					<label for="teacher">Teacher</label>
				</div>
				<div class="register-member" onClick="registerAs(event,'astronomer')">
					<input type="radio" name="type" id="astronomer" checked>
					<label for="astronomer">Astronomer</label>
				</div>
				<div class="register-member" onClick="registerAs(event,'mentor')">
					<input type="radio" name="type" id="mentor" checked>
					<label for="mentor">Mentor</label>
				</div>
			</nav>

        		<div id="register-student" hidden>
                		<div>
					<p>If you do not see your school in the list please contact your teacher sponsor. They will need to register first to create a school entry as well as a team.</p>
					<p>If you have been unable to secure a teacher sponsor and will be working independently please choose "Green Bank Observatry" as your school with "GBScience" as your team.</p>
				</div>

				<div class="flex column">
					<div class="flex row">
						<label for="school-select">School Name</label>

						<select required name="school" id="school-select-student" oninput="student_input()">
							<option value="" disabled selected>--Please choose an option--</option>
							<option value="school1">School 1</option>
							<option value="school2">School 2</option>
							<option value="school3">School 3</option>
							<option value="school4">School 4</option>
							<option value="school5">School 5</option>
							<option value="school6">School 6</option>
						</select>
					</div>

					<div class="flex row">
						<label for="school-rank">Rank</label>

						<select required name="school-rank" id="school-rank" oninput="student_input()">
							<option value="" disabled selected>--Please choose an option--</option>
							<option value="middleschool">middle school</option>
							<option value="freshman">freshman</option>
							<option value="sophomore">sophomore</option>
							<option value="junior">junior</option>
							<option value="senior">senior</option>
						</select>
					</div>

					<div class="flex row">
						<label for="school-team">Team</label>

						<select required name="school-team" id="school-team" oninput="student_input()">
							<option value="" disabled selected>--Please choose an option--</option>
							<option value="team1">Team 1</option>
							<option value="team2">Team 2</option>
							<option value="team3">Team 3</option>
							<option value="team4">Team 4</option>
							<option value="team5">Team 5</option>
						</select>
					</div>

				</div>

				<div class="column">
					<label for="datepicker">Your Birthday (mm/dd/yyyy)</label>
		        	        <input required type="text" size="40" id="datepicker" oninput="student_input()">
				</div>

				<div class="button" id="submit-student" hidden>Register as a Student</div>
		        </div>

		        <div id="register-teacher" hidden>
				<label for="school-select">School Name</label>

				<select required name="school" id="school-select" onClick="selectschool(event)">
					<option value="" disabled selected>--Please choose an option--</option>
					<option value="other">-OTHER-</option>
					<option value="school1">School 1</option>
					<option value="school2">School 2</option>
					<option value="school3">School 3</option>
					<option value="school4">School 4</option>
					<option value="school5">School 5</option>
					<option value="school6">School 6</option>
				</select>


		                <p>Can't find your school in the list? Add a <a href="#schoolinfo" onClick="return newschool(event)">new</a> school</p>

				<div id="schoolinfo" hidden>
					<label for="school-name">Your school name</label>
			                <textarea required id="school-name" rows="1" cols="40" oninput="newschool_input()" ></textarea>
        			        <label for="school-address">Your School Address</label>
                			<textarea required id="school-address" rows="4" cols="40" oninput="newschool_input()"></textarea>
				</div>

				<div class="button" id="submit-teacher" hidden>Register as a Teacher</div>
		        </div>

        		<div id="register-astronomer" hidden>
				<div class="button" id="submit-astronomer">Register as an Astronomer</div>
	       		</div>

		        <div id="register-mentor" hidden>
				<div class="button" id="submit-mentor">Registeras as a Mentor</div>
	   	     </div>
		</div>

		<div class="pulsarbg"></div>
	</section>

</article>

