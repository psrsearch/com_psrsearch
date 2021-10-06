<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="content-header">
		  <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('schools') ?>
	</div>


	<div class="contentpaneopen">

		<section class="flex light column">
			<div class="row space-between">
				<h3>Add School</h3>
			</div>

			<div class="divider"></div>

			<div class="row">
				<form method="POST">
					<div id="schoolinfo">
						<label for="school-name">School name</label>
						 <textarea id="school-name" rows="1" cols="40"></textarea>
						<label for="school-address">School Address</label>
						<textarea id="school-address" rows="4" cols="40"></textarea>
					</div>

					<button>Add School</button>
				</form>
			</div>

		</section>

		<section class="flex light column last">
			<div class="row space-between">
				    <h3>Schools</h3>
			</div>

			<div class="divider"></div>

			<table class="admin">
				<tr>
					<th>ID</th>
					<th class="name">Name</th>
					<th>Address</th>
				</tr>
				<?php foreach($this->schools as $item): ?>
				<tr>
					<td><?= $item['school_id'] ?></td>
					<td><?= $item['schoolname'] ?></td>
					<td><?= $item['address'] ?></td>
				</tr>
				<?php endforeach ?>
			</table>
		</section>

	</div>
</div>

