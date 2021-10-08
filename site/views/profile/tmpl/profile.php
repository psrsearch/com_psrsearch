<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('profile'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Profile (<?= $this->first_name?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h2>
        </div>
        <div class="contentpaneopen">
		<section class="flex light column">
			<div class="row space-between">
				<h3>Account Information</h3>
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
				<h3>Change Password</h3>
			</div>
			<div class="divider"></div>
			<form class="flex column">
				<button>Go to ORCiD</button>
			</form>
		</section>
		<section class="flex light column last">
			<div class="row space-between">
				<h3>Change Username</h3>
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
	</div>
</div>

