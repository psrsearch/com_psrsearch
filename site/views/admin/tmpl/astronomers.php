<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('astronomers') ?>
        </div>


        <div class="contentpaneopen">

		<section class="flex light column">
			<div class="row space-between">
				<h3>Inactive Astronomers</h3>
			</div>

			<div class="divider"></div>

			<form method="POST">
				<table class="admin">
					<tr>
						<th class="name">Name</th>
						<th></th>
					</tr>
					<?php foreach($this->inactivated as $item): ?>
					<tr>
						<td><?= $item['firstname'] ?> <?= $item['lastname'] ?></td>
						<td><button name="id" value="<?= $item['astro_id'] ?>">Activate</button></td>
					</tr>
					<?php endforeach ?>
				</table>
				<input type='hidden' name='state' value='active'></input>
			</form>

		</section>

		<section class="flex light column last">
			<div class="row space-between">
				<h3>Active Astronomers</h3>
			</div>

	                <div class="divider"></div>
    
			<form method="POST">
				<table class="admin">
					<tr>
						<th class="name">Name</th>
						<th></th>
					</tr>
					<?php foreach($this->activated as $item): ?>
					<tr>
						<td><?= $item['firstname'] ?> <?= $item['lastname'] ?></td>
						<td><button name="id" value="<?= $item['astro_id'] ?>">Deactivate</button></td>
					</tr>
					<?php endforeach ?>
				</table>
				<input type="hidden" name="state" value="inactive"></input>
			</form>
        	</section>
	</div>
</div>

