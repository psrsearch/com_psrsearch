<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<style>

</style>


<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('members') ?>
        </div>

        <div class="contentpaneopen">

		<section class="flex light column space-between">
                        <div class="row space-between">
                                <h3>Member Details</h3>
                        </div>

                        <div class="divider"></div>
			<form method="POST">
			<div class="flex column">
				<div class="flex row"><div class="key">Name</div><div class="value"><?= $this->member['firstname']?> <?= $this->member['lastname'] ?></div></div>
				<div class="flex row"><div class="key">First Name</div><div class="value"><?= $this->member['firstname'] ?></div></div>
				<div class="flex row"><div class="key">Last Name</div><div class="value"><?= $this->member['lastname'] ?></div></div>
				<div class="flex row"><div class="key">Email</div><div class="value"><?= $this->member['email'] ?></div></div>
				<div class="flex row">
					<label for="isadmin">Admin User</label>
					<input id="isadmin" type="checkbox" name="admin" <?= $this->member_type == 'admin' ? "checked" : ""?>>
				</div>
				<div class="flex row">
					<label for="isadmin">Acitvate User</label>
					<input id="isadmin" type="checkbox" name="activated" <?= $this->activated ? "checked" : ""?>>
				</div>
				<button>Submit</button>
			</div>
			<form>
		</section>

	</div>
</div>

