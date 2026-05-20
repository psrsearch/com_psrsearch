<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('admin.js');

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="content-header">
		  <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('schools') ?>
	</div>


	<div class="contentpaneopen">

		<section class="flex light column last">
			<div class="row space-between">
				    <h3>Schools</h3>
			</div>

			<div class="divider"></div>

			<table id='school_list' class="admin">
				<thead>
					<tr>
						<th>ID</th>
						<th class="name">Name</th>
						<th>Member Count</th>
						<th>Team Count</th>
						<th>Team IDs</th>
						<th>Address</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($this->schools as $item): ?>
					<tr>
						<td><?= $item['school_id'] ?></td>
						<td><a href="/psrsearch/schools/<?= $item['school_id']?>"><?= $item['schoolname'] ?></a></td>
						<td><?= $item['member_count'] ?> </td>
						<td><?= $item['team_count'] ?> </td>
						<td><?= $item['team_ids'] ?> </td>
						<td><?= $item['address'] ?></td>
						<td>
							<?php if ($item['team_count'] == 0 && $item['member_count'] == 0) :?>
								<form method="POST">
											<button name="action" value="delete">Delete</button>
											<input type="hidden" name="school_id" value="<?=$item['school_id']?>">
											<input type="hidden" name="return" value="<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>">
											<?php echo Html::input('token'); ?>
									</form>
							<?php endif; ?>
						</td>

					</tr>
					<?php endforeach ?>
				</tbody>
			</table>
		</section>

	</div>
</div>

