<?php

$this->css();

?>

<article>
        <div class="flex row light nomargin">
                <h1 class="sr-only" >Not Logged In</h1>
        </div>

	<section class="flex column light last">
                <div class="row space-between">
                        <h2>Please login</h2>
                </div>

		<div class="divider"></div>

		<div class="flex column">
			<p>In order to use the Pulsar Search application you must <a href="<?= $this->link ?>">login</a></p>
		</div>
	</section>
</article>
