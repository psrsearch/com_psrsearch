<?php

$this->css();

?>

<div class="contentpane">
        <div class="content-header">
                <h2>Registration Failure</h2>
        </div>
        <div class="contentpaneopen">
		<section class="flex column light last">
                	<div class="row space-between">
                        	<h3>Team leader registration failed</h3>
	                </div>
			<div class="divider"></div>
			<div class="flex column">
				<p>Due to a processing error we have been unable to register you for the Psrsearch application</p>
			        <p>The reported error was: <strong><?= $this->message ?></strong></p>
			</div>
		</section>
	</div>
</div>
