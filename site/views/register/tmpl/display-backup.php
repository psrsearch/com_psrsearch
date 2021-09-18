<?php

$this->css("http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css");

?>

<style>

body > div.wrap > div.page {
    display: flex;
    flex-direction: column;
}

body > div.wrap > div.page > div.inner {
    display: flex;
    flex-grow: 1;
}

.psr-register {
    background-color: #f3f4f8;
    display: flex;
    flex-direction: row;
    flex-grow: 1;
}

.psr-form { 
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding-top: 2%;
    padding-bottom: 10%;
    padding-left: 4%;
    padding-right: 4%;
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
    margin-left: 100px;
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
}

nav#register div:hover {
    font-weight: bold;
}
</style>

<section class="psr-register">

	<div class="psr-form" id="psr-form">
		<div>Register to access the Pulsar Search Application as a:</div>
	        <nav id="register">
			<div class="register-member" onClick="registerAs(event,'student')">Student</div>
			<div class="register-member" onClick="registerAs(event,'teacher')">Teacher</div>
			<div class="register-member" onClick="registerAs(event,'astronomer')">Astronomer</div>
			<div class="register-member" onClick="registerAs(event,'mentor')">Mentor</div>
		</nav>

        	<div id="psr-form-student" hidden>
                	<div>If you do not see your school in the list please contact your teacher sponsor. They will need to register first to create a school entry as well as a team.
If you have been unable to secure a teacher sponsor and will be working independently please choose "Green Bank Observatry" as your school with "GBScience" as your team.</div>
	                <div>All fields are required</div>
        	        <div>School information</div>
                	<div>School</div>
	                <div><textarea></textarea></div>
        	        <div>Rank</div>
                	<div><textarea></textarea></div>
	                <div>Team</div>
        	        <div><textarea></textarea></div>
                	<div>Your information</div>
			<div>First Name: <?php echo $this->firstName; ?></div>
			<div>Last Name: <?php echo $this->lastName; ?></div>
			<div>Username: <?php echo $this->username; ?></div>
	                <div><p>Birthday: <input type="text" id="datepicker"></p></div>
	        </div>

	        <div id="psr-form-teacher" hidden>
        	        <div>All fields are required unless noted otherwise</div>
	                <div>School information</div>
        	        <div>School</div>
	                <div><textarea></textarea></div>
	                <div>Can't find your school in the list? Add a new school</div>
			<div>Your school name</div>
	                <div><textarea></textarea></div>
        	        <div>School Address</div>
                	<div><textarea></textarea></div>
                	<div>Your information</div>
			<div>First Name: <?php echo $this->firstName; ?></div>
			<div>Last Name: <?php echo $this->lastName; ?></div>
			<div>Username: <?php echo $this->username; ?></div>
	        </div>

        	<div id="psr-form-astronomer" hidden>
			<div>I would like to register as an astronomer for the Pulsar Search Application:</div>
                	<div>Your information</div>
			<div>First Name: <?php echo $this->firstName; ?></div>
			<div>Last Name: <?php echo $this->lastName; ?></div>
			<div>Username: <?php echo $this->username; ?></div>
       		</div>

	        <div id="psr-form-mentor" hidden>
			<div>I would like to register as a mentor for the Pulsar Search Application:</div>
                	<div>Your information</div>
			<div>First Name: <?php echo $this->firstName; ?></div>
			<div>Last Name: <?php echo $this->lastName; ?></div>
			<div>Username: <?php echo $this->username; ?></div>
	        </div>
		<div class="psr-form-submit" id="psr-form-submit" hidden >Register</div>
	</div>

	<div class="psr-pulsar">
		<div><img></img></div>
	</div>

</section>

<script>

$( function() {
    $( "#datepicker" ).datepicker({changeMonth: true, changeYear: true, yearRange: "-100:+0"});
  } );


function registerAs(evt, memberType) {

    selected = document.getElementById("psr-form").dataset.selected;

    if (selected != null) {
    	document.getElementById('psr-form-' + selected).hidden = true;
    }

    document.getElementById('psr-form-' + memberType).hidden = false;
    document.getElementById('psr-form-submit').hidden = false;

    document.getElementById("psr-form").dataset.selected = memberType;

    tablinks = document.getElementsByClassName("register-member");

    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" register-active", ""); 
    }

    evt.currentTarget.className =  "register-member register-active";
}
</script>
