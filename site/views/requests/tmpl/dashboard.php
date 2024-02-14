<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('requests'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Requests Dashboard</h2>
        </div>


        <div class="contentpaneopen">


		<div class="row">
			<div>All | </div>
			<div>Roles | </div>
			<div>Team | </div>
			<div>Survey</div>
		</div>

		
		<section class="flex light column">
			<div class="row space-between">
				<h3>Team Role Requests</h3>
			</div>

			<form method="POST">
				<table class="admin">
					<thead>
						<th>ID</th>
						<th>Team</th>
						<th>Role</th>
						<th>Member</th>
						<th>Comment</th>
						<th>Created</th>
						<th>Created By</th>
						<th>Modified</th>
						<th>Modified By</th>
						<th>State</th>
						<th>Action</th>
						<th>Do</th>
					</thead>
					<?php foreach($this->team_requests as $request): ?>
					<tr>
						<td><?= $request['id'] ?></td>
						<td><?= $request['team_name']?> (<?= $request['target_id']?>)</td>
						<td><?= $request['type'] ?></td>
						<td><?= $request['name']?> (<?=$request['member_id']?>)</td>
						<td><?= $request['comment'] ?></td>
						<td><?= $request['created'] ?></td>
						<td><?= $request['created_by'] ?></td>
						<td><?= $request['modified'] ?></td>
						<td><?= $request['modified_by'] ?></td>
						<td><?= $request['state'] ?></td>
						<td><?= $request['action'] ?></td>
						<td><?php if ($request['state'] == 1): ?> <button name="action" value="accept-<?= $request['member_id'] ?>">Accept</button><button name="action" value="reject-<?= $request['member_id'] ?>">Reject</button> <?php endif ?></td>
					</tr>
					<?php endforeach ?>
				</table>
			</form>
		</section>

		<section class="flex light column">
			<div class="row space-between">
				<h3>Survey Role Requests</h3>
			</div>

			<form method="POST">
				<table class="admin">
					<thead>
						<th>ID</th>
						<th>Survey</th>
						<th>Role</th>
						<th>Member</th>
						<th>Comment</th>
						<th>Created</th>
						<th>Created By</th>
						<th>Modified</th>
						<th>Modified By</th>
						<th>State</th>
						<th>Action</th>
						<th>Do</th>
					</thead>
					<?php foreach($this->survey_requests as $request): ?>
					<tr>
						<td><?= $request['id'] ?></td>
						<td><?= $request['title']?> (<?= $request['target_id']?>)</td>
						<td><?= $request['type'] ?></td>
						<td><?= $request['name']?> (<?=$request['member_id']?>)</td>
						<td><?= $request['comment'] ?></td>
						<td><?= $request['created'] ?></td>
						<td><?= $request['created_by'] ?></td>
						<td><?= $request['modified'] ?></td>
						<td><?= $request['modified_by'] ?></td>
						<td><?= $request['state'] ?></td>
						<td><?= $request['action'] ?></td>
						<td><?php if ($request['state'] == 1): ?> <button name="action" value="accept-<?= $request['member_id'] ?>">Accept</button><button name="action" value="reject-<?= $request['member_id'] ?>">Reject</button> <?php endif ?></td>
					</tr>
					<?php endforeach ?>
				</table>
			</form>
		</section>

		<section class="flex light column">
			<div class="row space-between">
				<h3>PSRSearch Role Requests</h3>
			</div>

			<form method="POST">
				<table class="admin">
					<thead>
						<th>ID</th>
						<th>Role</th>
						<th>Member</th>
						<th>Comment</th>
						<th>Created</th>
						<th>Created By</th>
						<th>Modified</th>
						<th>Modified By</th>
						<th>State</th>
						<th>Action</th>
						<th>Do</th>
					</thead>
					<?php foreach($this->role_requests as $request): ?>
					<tr>
						<td><?= $request['id'] ?></td>
						<td><?= $request['type'] ?></td>
						<td><?= $request['name']?> (<?=$request['member_id']?>)</td>
						<td><?= $request['comment'] ?></td>
						<td><?= $request['created'] ?></td>
						<td><?= $request['created_by'] ?></td>
						<td><?= $request['modified'] ?></td>
						<td><?= $request['modified_by'] ?></td>
						<td><?= $request['state'] ?></td>
						<td><?= $request['action'] ?></td>
						<td><?php if ($request['state'] == 1): ?> <button name="action" value="accept-<?= $request['member_id'] ?>">Accept</button><button name="action" value="reject-<?= $request['member_id'] ?>">Reject</button> <?php endif ?></td>
					</tr>
					<?php endforeach ?>
				</table>
			</form>
		</section>


		<?php echo Html::input('token'); ?>

	</div>
</div>

