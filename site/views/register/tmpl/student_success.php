<?php

$this->css();

?>

<div class="contentpane">
	<div class="content-header">
		<h2>Registration Success</h2>
	</div>
	<div class="contentpaneopen">
		<section class="flex column light last">
        	       	<div class="row space-between">
				<h3>Team member registration successful</h3>
	               	</div>
			<div class="divider"></div>
			<div class="flex column">
				<p>Thank you <?= $this->name ?>.</p>
			        <p>Your account has been created.  Your team leader can activate your account and give you access to begin pulsar training.</p>
				<p><a href="/psrsearch/dashboard">Go to your pulsar search dashboard</a></p>
			</div>
		</section>
	</div>
</div>

