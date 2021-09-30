<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('profile'); ?>

<article>
        <div class="flex row light nomargin">
                <h1>Profile (<?= $this->first_name?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h1>
        </div>

	<section class="flex light column">
		<div class="row space-between">
			<h2>Account Information</h2>
        	</div>

	        <div class="divider"></div>

		<form class="flex column">
			<div class="flex row">
				<label>First name:</label>
				<textarea></textarea>
			</div>
			<div class="flex row">
				<label>Last name:</label>
				<textarea></textarea>
			</div>
			<div class="flex row">
				<label>Email:</label>
				<textarea></textarea>
			</div>
			<button>Update Account</button>
		</form>

	</section>

	<section class="flex light column last">
		<div class="row space-between">
			<h2>Change Password</h2>
		</div>

		<div class="divider"></div>

		<form class="flex column">
			<button>Go to ORCiD</button>
		</form>
	</section>

	<section class="flex light column last">
		<div class="row space-between">
			<h2>Change Username</h2>
		</div>

		<div class="divider"></div>

		<form class="flex column">
			<div class="flex row">
				<label>Username</label>
				<textarea></textarea>
			</div>
			<button>Update Account</button>
		</form>
	</section>

</article>

