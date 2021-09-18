<?php

$this->js("d3.min.js");
$this->css();
?>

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
    justify-content: space-evenly;
    padding-left: 1%;
    padding-right: 1%;
    padding-bottom: 1%;
}

.d-activity {
    display: flex;
    flex-direction: column;
    padding-left: 3%;
    padding-right: 3%;
    padding-top: 1%;
}

.d-main-1, .d-main-2, .d-main-3 {
    display: flex;
    flex-direction: column;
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

.l-row, .l-header {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    padding-top: 5px;
    padding-bottom: 5px;
    font-size: 0.65em;
    color: black;
}

.l-date, .l-login, .l-duration {
    width: 33%;
}


.l-header {
    font-size: 0.65em;
    font-weight: bold;
    padding-top: 1%;
    padding-bottom: 1%;
}
.psr-section#answers-students {
    margin-bottom: 5%;
}

.q-cell a:link {
  text-decoration: underline;
  color: #0A99D8;
}
.a-cell a {
  color: #0A99D8;
}

</style>
<section class="psr-page">

<nav id='psr'>
<div><a href="/psrsearch/dashboard">Dashboard</a></div>
<div><a href="/psrsearch/plots">Plots</a></div>
<div><a href="/psrsearch/activity">Activity</a></div>
<div><a href="/psrsearch/teams">Teams</a></div>
<div><a href="/psrsearch/search">Search</a></div>
<div id='nav-active'><a href="/psrsearch/faq">FAQ</a></div>
</nav>

<div class="psr-header">
        <div class="psr-info"><p><b>Frequently Asked Questions</b></p></div>
</div>


<div class="psr-section" id="questions">
        <div class="title-container">
                <div class="d-title">Questions</div>
        </div>
        <div class="psr-divider"></div>

        <div class="d-main">
                <div class="d-main-1">
			<div class="q-cell"><p>Teachers</p></div>
			<div class="q-cell"><b>1.</b> <a href="#tea1">How do I register on the database?</a></div>
			<div class="q-cell"><b>2.</b> <a href="#tea2">How do I add a team?</a></div>
			<div class="q-cell"><b>3.</b> <a href="#tea3">How do I activate students?</a></div>
			<div class="q-cell"><b>4.</b> <a href="#tea4">How can I monitor my students' activity and progress?</a></div>
			<div class="q-cell"><b>5.</b> <a href="#tea5">Can I look at data?</a></div>
                </div>
                <div class="d-main-2">
		        <div class="q-cell"><p>Students</p></div>
			<div class="q-cell"><b>1.</b> <a href="#stu1">How do I register on the database?</a></div>
			<div class="q-cell"><b>2.</b> <a href="#stu2">How do I take the tests? Can I change my answers?</a></div>
			<div class="q-cell"><b>3.</b> <a href="#stu3">Can I go back and look at the plots I've reviewed?</a></div>
			<div class="q-cell"><b>4.</b> <a href="#stu4">What should I do if I find an interesting plot?</a></div>
			<div class="q-cell"><b>5.</b> <a href="#stu5">What if I forgot my username or password?</a></div>
                </div>
        </div>
</div>

<div class="psr-section" id="answers-teachers">
        <div class="title-container">
                <div class="d-title">Answers (Teachers)</div>
        </div>
        <div class="psr-divider"></div>

        <div class="d-activity">
		<div class='a-cell'><b><a name="tea1">Q1. How do I register on the database?</a></b></div>
		<div class='a-cell'><p>Go to http://psrsearch.wvu.edu/psc/teachRegister.php. Choose your own login information and select your school. Email pulsar.astronomer to say that you have registered, as your account will have to be activated before you can log in.</p>
		</div>

	
		<div class='a-cell'><b><a name="tea2">Q2. How do I add a team?</a></b></div>
		<div class='a-cell'><p>First, log in to the database. The home screen has a blank field under "Add Teams." Type your team name and then click "Submit."</p>
		</div>

		<div class='a-cell'><b><a name="tea3">Q3. How do I activate students?</a></b></div>
		<div class='a-cell'><p>Have your students register at http://psrsearch.wvu.edu/psc/stuRegister.php (or by clicking on the "students" button at http://psrsearch.wvu.edu). You will have to activate your students by logging in and choosing your team name from the drop-down list. You will then be taken to a page with three columns: "Activate Student," "Deactivate Student," and "Choose Team Leader." Every name in the "activate student" column has a button next to it. Click that button and then click "submit" to activate a student. The student can then log in using the information they provided.</p>
		</div>

		<div class='a-cell'><b><a name="tea4">Q4. How can I monitor my students' activity and progress?</a></b></div>
		<div class='a-cell'><p>If you log in and choose your team from the drop-down menu, you will be taken to a page with the three columns mentioned above. Above those columns, however, is a link called "Team Summary." Upon clicking this, you will be taken to a listing of all PSC teams; yours will be the only active link. Click this! The next page is a table listing all of your students, their email addresses, the number of times they have taken each test, their current status, and the number of pointings they have viewed. This is the summary.</p>

		<p>At the top of the page are links to "Datasets," "Best Plots," "Known Pulsars," and "RFI." For detailed descriptions of what each means, see the Database Guide. These links contain information about pointings viewed by all members of the team.</p>

		<p>Each student's name is also a link. Clicking on a student's name leads to a page showing only information about their activity. You can see when and for how long they logged into the database, as well as how many datasets they have viewed and how many known pulsars and RFI plots they have found. You can click "Datasets," "Best Plots," "Known Pulsar," and "RFI" on an individual student's page to see only his/her analyses.</p>
		</div>

		<div class='a-cell'><b><a name="tea5">Q5. Can I look at data?</a></b></div>
		<div class='a-cell'><p>If you take and pass test1, you can look at data that has been viewed by students 5 times. To do so, go to psrsearch.wvu.edu/teachers and log in using the same information as you would for pulsarsearchcollaboratory.com. If you find something interesting, please post it on your school's webpage!</p>
		</div>
	</div>
</div>

<div class="psr-section" id="answers-students">
        <div class="title-container">
                <div class="d-title">Answers (Students)</div>
        </div>
        <div class="psr-divider"></div>

        <div class="d-activity">
		<div class='a-cell'><b><a name="stu1">Q1. How do I register on the database?</a></b></div>
		<div class='a-cell'><p>Go to psrsearch.wvu.edu. Click the "Students" button under "Registration." Choose your school, rank, and team from the drop-down menu. Enter your name, and choose a username, password, and email that you would like to have associated with this account.</p>
		<p>Email your teacher to let him or her know that you have registered. He or she will have to activate you. Once you're activated, you can go back to psrsearch.wvu.edu and enter your login information.</p>
		</div>
		
		<div class='a-cell'><b><a name="stu2">Q2. How do I take the tests? Can I change my answers?</a></b></div>
		<div class='a-cell'><p>Once you are registered and have been activated, log in. The first page you'll see is called the Skymap, and it shows all the pointings available for viewing. None of these links will be clickable until you have passed both tests.</p>
		<p>Scroll down to the bottom of the page. There will be links to test1 and test2. Click test1 to begin. Rank all four subplots using 1, 2, and 3 (1 being the worst and 3 being the best). If you see a plot that looks like a pulsar, look it up in the ATNF catalog (found at www.pulsarsearchcollaboratory.com. If you see a pulsar listed that has a similar DM and period, it's probably a match! Provide its J-name in the "Comments" section and click the "Known Pulsar" button. If no pulsars show up in the catalog, write a note in the comments alerting us to your "new" pulsar. If you see a plot that contains interference, click the "RFI" button.</p>
		<p>Once you have ranked all plots, you'll be taken to a final screen listing all 26 plots. You can click on any of the numbers to edit your answers. Once you are satisfied, click "Submit."</p> 
		<p>You will receive feedback, either telling you that you passed and can go on or providing hints to help you pass. Once you have received feedback, you can log back in to the database and edit your test by clicking on any given plot number.</p>
		<p>If you log back in and see the message "You have submitted Test1 (or Test2). You will be able to submit additional datasets after feedback from the administrator," your test has not been graded yet. Tests will be graded within 24 hours of submission, unless you submit on a weekend.</p>
        	</div>

		<div class='a-cell'><b><a name="stu3">Q3. Can I go back and look at the plots I've reviewed?</a></b></div>
		<div class='a-cell'><p>You can go back through data you have viewed, as well as data your team has viewed, using the links at the top of the page (once you are logged in). "My Basket," "My Summary," "Team Basket," and "Team Summary" are all described in detail in the Database Guide. Each provides a different way of looking at reviewed pointings.</p>
		</div>
        
		<div class='a-cell'><b><a name="stu4">Q4. What should I do if I find an interesting plot?</a></b></div>
		<div class='a-cell'><p>Right-click on it and select "Save as" or "Save image as." Choose a place on your computer then click "save." </p>
		<p>Go to www.pulsarsearchcollaboratory.com. Click "Mail" and then provide your login information. Go to your school's homepage. Using the instructions listed there, create a new page and insert your saved plot. An astronomer will provide a comment back shortly!</p>
        	</div>

		<div class='a-cell'><b><a name="stu5">Q5. What if I forgot my username or password?</a></b></div>
		<div class='a-cell'><p>On psrsearch.wvu.edu, click the link "Forgot ID/password." 
		<p>If you have your username and the email address you used to register, but forgot your password, you can change your password.</p>
		<p>If you forgot your username, click the "Forgot username?" link. Enter your name and email you used to register. You'll be able to change or retrieve your username.</p>
        	</div>
	</div>
</div>
</section>

