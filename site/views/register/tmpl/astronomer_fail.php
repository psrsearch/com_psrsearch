<?php

$this->css();

?>

<article>
        <div class="flex row light nomargin">
                <h1>Registration Failure</h1>
        </div>

	<section class="flex column light last">
                <div class="row space-between">
                        <h2>Astronomer registration failed</h2>
                </div>

		<div class="divider"></div>

		<div class="flex column">
			<p>Due to a processing error we have been unable to register you for the Psrsearch application</p>
		        <p>The reported error was: <strong><?= $this->message ?></strong></p>
		</div>
	</section>
</article>
