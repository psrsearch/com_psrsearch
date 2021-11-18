<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('faq'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Frequently Asked Questions</h2>
        </div>

        <div class="contentpaneopen">

	        <section class="flex light column">
        	        <div class="row space-between">
                	        <h2>Questions</h2>
	                </div>

        	        <div class="divider"></div>

        		<div class="row space-around">
                		<div class="column">
					<h4>Teachers</h4>
					<ol>
						<li><a href="#tea1">How do I register to use the pulsar search application?</a></li>
						<li><a href="#tea2">How do I add a team?</a></li>
						<li><a href="#tea3">How do I activate students?</a></li>
						<li><a href="#tea4">How can I monitor my students' activity and progress?</a></li>
						<li><a href="#tea5">Can I look at data?</a></li>
					</ol>
        		        </div>
                		<div class="column">
			        	<h4>Students</h4>
					<ol>
						<li><a href="#stu1">How do I register on the database?</a></li>
						<li><a href="#stu2">How do I take the tests? Can I change my answers?</a></li>
						<li><a href="#stu3">Can I go back and look at the plots I've reviewed?</a></li>
						<li><a href="#stu4">What should I do if I find an interesting plot?</a></li>
						<li><a href="#stu5">What if I forgot my username or password?</a></li>
					</ol>
        		        </div>
		        </div>
		</section>

	        <section class="flex light column">
        	        <div class="row space-between">
                	        <h2>Answers (Teachers)</h2>
	                </div>

			<div class="divider"></div>

	        	<div class="column">
				<h4><a name="tea1">Q1. How do I register to use the pulsar search application?</a></h4>
				<p>Go to https://pulsars.nanograv.org/psrsearch/register. Choose your own login information and select your school. Your account will have to be activated by an administrator before you will be able to use the application.</p>
	
				<h4><a name="tea2">Q2. How do I add a team?</a></h4>
				<p>First, log in to the database. The home screen has a blank field under "Add Teams." Type your team name and then click "Submit."</p>

				<h4><a name="tea3">Q3. How do I activate students?</a></h4>
				<p>Have your students register at http://psrsearch.wvu.edu/psc/stuRegister.php (or by clicking on the "students" button at http://psrsearch.wvu.edu). You will have to activate your students by logging in and choosing your team name from the drop-down list. You will then be taken to a page with three columns: "Activate Student," "Deactivate Student," and "Choose Team Leader." Every name in the "activate student" column has a button next to it. Click that button and then click "submit" to activate a student. The student can then log in using the information they provided.</p>

				<h4><a name="tea4">Q4. How can I monitor my students' activity and progress?</a></h4>
				<p>If you log in and choose your team from the drop-down menu, you will be taken to a page with the three columns mentioned above. Above those columns, however, is a link called "Team Summary." Upon clicking this, you will be taken to a listing of all PSC teams; yours will be the only active link. Click this! The next page is a table listing all of your students, their email addresses, the number of times they have taken each test, their current status, and the number of pointings they have viewed. This is the summary.</p>
				<p>At the top of the page are links to "Datasets," "Best Plots," "Known Pulsars," and "RFI." For detailed descriptions of what each means, see the Database Guide. These links contain information about pointings viewed by all members of the team.</p>
				<p>Each student's name is also a link. Clicking on a student's name leads to a page showing only information about their activity. You can see when and for how long they logged into the database, as well as how many datasets they have viewed and how many known pulsars and RFI plots they have found. You can click "Datasets," "Best Plots," "Known Pulsar," and "RFI" on an individual student's page to see only his/her analyses.</p>

				<h4><a name="tea5">Q5. Can I look at data?</a></h4>
				<p>If you take and pass test1, you can look at data that has been viewed by students 5 times. To do so, go to psrsearch.wvu.edu/teachers and log in using the same information as you would for pulsarsearchcollaboratory.com. If you find something interesting, please post it on your school's webpage!</p>
			</div>
		</section>

	        <section class="flex light column last">
        	        <div class="row space-between">
                	        <h2>Answers (Students)</h2>
	                </div>

		        <div class="divider"></div>

		        <div class="column">
				<h4><a name="stu1">Q1. How do I register on the database?</a></h4>
				<p>Go to psrsearch.wvu.edu. Click the "Students" button under "Registration." Choose your school, rank, and team from the drop-down menu. Enter your name, and choose a username, password, and email that you would like to have associated with this account.</p>
				<p>Email your teacher to let him or her know that you have registered. He or she will have to activate you. Once you're activated, you can go back to psrsearch.wvu.edu and enter your login information.</p>
		
				<h4><a name="stu2">Q2. How do I take the tests? Can I change my answers?</a></h4>
				<p>Once you are registered and have been activated, log in. The first page you'll see is called the Skymap, and it shows all the pointings available for viewing. None of these links will be clickable until you have passed both tests.</p>
				<p>Scroll down to the bottom of the page. There will be links to test1 and test2. Click test1 to begin. Rank all four subplots using 1, 2, and 3 (1 being the worst and 3 being the best). If you see a plot that looks like a pulsar, look it up in the ATNF catalog (found at www.pulsarsearchcollaboratory.com. If you see a pulsar listed that has a similar DM and period, it's probably a match! Provide its J-name in the "Comments" section and click the "Known Pulsar" button. If no pulsars show up in the catalog, write a note in the comments alerting us to your "new" pulsar. If you see a plot that contains interference, click the "RFI" button.</p>
				<p>Once you have ranked all plots, you'll be taken to a final screen listing all 26 plots. You can click on any of the numbers to edit your answers. Once you are satisfied, click "Submit."</p>
				<p>You will receive feedback, either telling you that you passed and can go on or providing hints to help you pass. Once you have received feedback, you can log back in to the database and edit your test by clicking on any given plot number.</p>
				<p>If you log back in and see the message "You have submitted Test1 (or Test2). You will be able to submit additional datasets after feedback from the administrator," your test has not been graded yet. Tests will be graded within 24 hours of submission, unless you submit on a weekend.</p>

				<h4><a name="stu3">Q3. Can I go back and look at the plots I've reviewed?</a></h4>
				<p>You can go back through data you have viewed, as well as data your team has viewed, using the links at the top of the page (once you are logged in). "My Basket," "My Summary," "Team Basket," and "Team Summary" are all described in detail in the Database Guide. Each provides a different way of looking at reviewed pointings.</p>
        
				<h4><a name="stu4">Q4. What should I do if I find an interesting plot?</a></h4>
				<p>Right-click on it and select "Save as" or "Save image as." Choose a place on your computer then click "save." </p>
				<p>Go to www.pulsarsearchcollaboratory.com. Click "Mail" and then provide your login information. Go to your school's homepage. Using the instructions listed there, create a new page and insert your saved plot. An astronomer will provide a comment back shortly!</p>

				<h4><a name="stu5">Q5. What if I forgot my username or password?</a></h4>
				<p>On psrsearch.wvu.edu, click the link "Forgot ID/password." </p>
				<p>If you have your username and the email address you used to register, but forgot your password, you can change your password.</p>
				<p>If you forgot your username, click the "Forgot username?" link. Enter your name and email you used to register. You'll be able to change or retrieve your username.</p>
			</div>

		</section>
	</div>
</div>

