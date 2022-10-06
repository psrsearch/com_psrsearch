<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('admin.js');

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('members') ?>
        </div>

        <div class="contentpaneopen">

		<section class="flex light column">
			<div class="row space-between">
				<h3>Members</h3>
			</div>

			<div class="divider"></div>

			<div class="flex column">
				<form action="POST">
					<div>
						Role filter
						<select>
							<option>All</option>
							<option>Member</option>
							<option>Survey Creator</option>
							<option>Team Creator</option>
							<option>PSC Certified</option>
							<option>Admin</option>
							<option>Team Member</option>
						</select>
					</div>

					<table id="member_list" class="admin">
						<thead>
							<tr>
								<th>Name</th>
								<th>Last Name</th>
								<th>First Name</th>
								<th>E-mail</th>
								<th>Roles</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach($this->members as $item): ?>
							<tr>
								<td><a href="/psrsearch/admin/members/<?= $item['member_id']?>"><?= $item['firstname'] ?> <?= $item['lastname'] ?></a></td>
								<td><?= $item['lastname'] ?></td>
								<td><?= $item['firstname'] ?> </td>
								<td><?= $item['email'] ?></td>
								<td><?= $item['roles'] ?></td>
								<td><a href="/psrsearch/admin/members/impersonate/<?= $item['member_id']?>">Impersonate</a></td>
							</tr>
							<?php endforeach ?>
							</tbody>
					</table>

					<?php echo Html::input('token'); ?>
				</form>
			</div>
		</section>
	</div>
</div>

