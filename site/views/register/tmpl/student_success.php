<?php

$this->css();

?>

<article>
        <div class="flex row light nomargin">
                <h1>Registration Success</h1>
        </div>

	<section class="flex column light last">
               	<div class="row space-between">
			<h2>Student registration successful</h2>
               	</div>

		<div class="divider"></div>

		<div class="flex column">
			<p>Thank you <?= $this->name ?>.</p>
		        <p>Your account has been created.  Your teacher can activate your account and give you access to begin pulsar training.</p>

			<p><a href="/psrsearch/dashboard">Go to your pulsar search dashboard</a></p>
		</div>
	</section>
</article>

