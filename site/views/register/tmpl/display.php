<?php
$this->css("http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css");
?>

<style>

.psr-page {
    background-color: #f3f4f8;
    display: flex;
    flex-direction: column;
    width: 100%;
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
   width: 70%;
}

.psr-info b {
   font-size: 200%;
}


body > div.wrap > div.page {
    display: flex;
    flex-direction: column;
}

body > div.wrap > div.page > div.inner {
    display: flex;
    flex-grow: 1;
}


.psr-section#register {
    display: flex;
    flex-direction: row;
    background-color: white;
    margin-top:25px;
    margin-left:100px;
    margin-right:100px;
    margin-bottom: 25px;
}       

.psr-form { 
    display: flex;
    flex-direction: column;
    justify-content: start;
    padding-top: 10px;
    padding-bottom: 40px;
    padding-left: 20px;
    padding-right: 20px;
    width:500px; 
    flex-grow: 0;
    flex-shrink: 0;
    min-height: 500px;
}


.psr-pulsar {
        background-size: cover;
        background-position: center center;
        background-image: url('/app/components/com_psrsearch/site/assets/img/pulsar1.jpg');
        width: 59%;
}

.psr-form b {
    font-size: 1.5rem;
}

.psr-form .title {
    margin-bottom: 10%;
}

.psr-form-submit {
    border-radius: 5px;
    color: white;
    background-color: #0A99D8;
    margin-top: 25px;
    margin-bottom: 25px;
    padding-left: 20px;
    padding-right: 20px;
    padding-top: 10px;
    padding-bottom: 10px;
    width: fit-content;
}


nav#register {
    display: flex;
    background-color: white;
}

nav#register div {
    cursor: pointer;
    justify-content: center;
    padding: .5em 0;
    margin-right: 1.5em;
}

nav#register div.register-active {
    border-width: 2px;
    border-bottom-style: solid;
    border-color: #FFCB00;
    margin-bottom: 5%;
}

nav#register div:hover {
    font-weight: bold;
}

    select:invalid{
        color: gray;
    }
    option{
        color: black;
    }

a:link, a:visited {
  text-decoration: underline;
  color: #0A99D8;
}


textarea {
    resize: none;
}

textarea:required, select:required, input:required {
  border: 1px dashed red;
}

.s-main {
    display: flex;
    flex-direction: column;
}

.s-row {
    display: flex;
    flex-direction: row;
    margin-top: 2%;
    text-align: right;
}

.s-row label {
    width: 100px;
    margin-right: 2%;
}

.your-info {
    margin-left: 1%;
    margin-top: 5%;
    overflow: auto;
    width: 200px;
}

label#d-label {
}

</style>


<section class="psr-page">

        <div class="psr-header">
                <div class="psr-info"><p><b>Pulsar Search Application Registration</b></p></div>
        </div>

        <div class="psr-section" id="register">

	<div class="psr-form" id="psr-form">
                <div><b><u><?php echo($this->firstName . " " . $this->lastName);?></u></b></div>
                <div><b><u><?php echo($this->email);?></u></b></div>
		<div><p>What role would you like to register for?</p></div>
	        <nav id="register">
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

        	<div id="psr-form-student" hidden>
                	<div>
				<p>If you do not see your school in the list please contact your teacher sponsor. They will need to register first to create a school entry as well as a team.</p>
				<p>If you have been unable to secure a teacher sponsor and will be working independently please choose "Green Bank Observatry" as your school with "GBScience" as your team.</p>
			</div>
			<div class="s-main">
				<div class="s-row">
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

				<div class="s-row">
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

				<div class="s-row">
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

			<div class="your-info">
				<label id="d-label" for="datepicker">Your Birthday (mm/dd/yyyy)</label>
		                <input required type="text" size="40" id="datepicker" oninput="student_input()">
			</div>

			<div class="psr-form-submit" id="submit-student" hidden>Register as a Student</div>
	        </div>

	        <div id="psr-form-teacher" hidden>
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


	                <div><p>Can't find your school in the list? Add a <a href="#psr-form-schoolinfo" onClick="return newschool(event)">new</a> school</p></div>

			<div id="psr-form-schoolinfo" hidden>
				<label for="school-name">Your school name</label>
		                <div><textarea required id="school-name" rows="1" cols="40" oninput="newschool_input()" ></textarea></div>
        		        <label for="school-address">Your School Address</label>
                		<div><textarea required id="school-address" rows="4" cols="40" oninput="newschool_input()"></textarea></div>
			</div>

			<div class="psr-form-submit" id="submit-teacher" hidden>Register as a Teacher</div>
	        </div>

        	<div id="psr-form-astronomer" hidden>
			<div class="psr-form-submit" id="submit-astronomer">Register as an Astronomer</div>
       		</div>

	        <div id="psr-form-mentor" hidden>
			<div class="psr-form-submit" id="submit-mentor">Registeras as a Mentor</div>
	        </div>
	</div>

	<div class="psr-pulsar">
		<div><img></img></div>
	</div>
	</div>

</section>

<script>

$( function() {
    $( "#datepicker" ).datepicker({changeMonth: true, changeYear: true, yearRange: "-100:+0"}).change(function() { student_input() });
  } );


function newschool_input() {

    s_name = document.getElementById('school-name');
    s_address =  document.getElementById('school-address');

    if ((s_name.value.length > 0) && (s_address.value.length > 0)) {
         document.getElementById('submit-teacher').hidden = false;
    }
    else {
         console.log("newschool_input() has not input");
         document.getElementById('submit-teacher').hidden = true;
    }
}

function student_input() {
    s_school = document.getElementById('school-select-student');
    s_rank =  document.getElementById('school-rank');
    s_team =  document.getElementById('school-team');
    s_birthday =  document.getElementById('datepicker');

    if ((s_school.value != "") && (s_rank.value != "") && (s_team.value != "") && (s_birthday.value != "")) {
         document.getElementById('submit-student').hidden = false;
    }
    else {
         document.getElementById('submit-student').hidden = true;
    }
}


function newschool(evt) {

    document.getElementById('school-select').value = "other";
    document.getElementById('psr-form-schoolinfo').hidden = false;
    //document.getElementById('submit-teacher').hidden = true;


    return false;
}
function selectschool(evt) {
    school = document.getElementById('school-select').value;

    if (school == 'other') {
    	document.getElementById('psr-form-schoolinfo').hidden = false;
    }
    else {
        document.getElementById('psr-form-schoolinfo').hidden = true;
        document.getElementById('submit-teacher').hidden = false;
    }
    return false;
}

function registerAs(evt, memberType) {

    selected = document.getElementById("psr-form").dataset.selected;

    if (selected != null) {
    	document.getElementById('psr-form-' + selected).hidden = true;
    }

    document.getElementById('psr-form-' + memberType).hidden = false;
    //document.getElementById('psr-form-submit').hidden = false;

    document.getElementById("psr-form").dataset.selected = memberType;

    tablinks = document.getElementsByClassName("register-member");

    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" register-active", ""); 
    }

    evt.currentTarget.className =  "register-member register-active";
}
</script>
