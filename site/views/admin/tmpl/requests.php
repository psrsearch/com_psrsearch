<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Pending Requests</h2>
		<?php Helpers\Html::admin_navbar('requests') ?>
        </div>

        <div class="contentpaneopen">

		<?php Helpers\Html::requests_navbar($this->filter) ?>

		<?php if ($this->filter == 'all' || $this->filter == 'teams'): ?>
		<section class="flex light column">

			<div class="row space-between">
				<h3>Team Role Requests</h3>
			</div>

			<?php if ($this->team_requests): ?>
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
					<th>Do</th>
				</thead>

				<?php foreach($this->team_requests as $request): ?>
					<?php if ($request['state'] == 1): ?>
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
							<td>
								<form method="POST" action="/psrsearch/requests/<?= $request['id']?>">
									<button name="action" value="accept">Accept</button>
									<button name="action" value="reject">Reject</button>
									<input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
									<?php echo Html::input('token'); ?>
								</form>
							</td>
						</tr>
					<?php endif ?>
				<?php endforeach ?>

			</table>
			<?php else: ?>
			<div class="column"><p>There are no pending requests.</p></div>
			<?php endif ?>
	
		</section>
		<?php endif ?>

		<?php if ($this->filter == 'all' || $this->filter == 'surveys'): ?>
		<section class="flex light column">

			<div class="row space-between">
				<h3>Survey Role Requests</h3>
			</div>

			<?php if ($this->survey_requests): ?>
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
					<th>Do</th>
				</thead>

				<?php foreach($this->survey_requests as $request): ?>
					<?php if ($request['state'] == 1): ?>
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
							<td>
								<form method="POST" action="/psrsearch/requests/<?= $request['id']?>">
									<button name="action" value="accept">Accept</button>
									<button name="action" value="reject">Reject</button>
									<input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
									<?php echo Html::input('token'); ?>
								</form>
							</td>
						</tr>
					<?php endif ?>
				<?php endforeach ?>

			</table>
			<?php else: ?>
			<div class="column"><p>There are no pending requests.</p></div>
			<?php endif ?>

		</section>

		<section class="flex light column">

			<div class="row space-between">
				<h3>Survey Team Requests</h3>
			</div>

			<?php if ($this->survey_team_requests): ?>
			<table class="admin">

				<thead>
					<th>ID</th>
					<th>Survey</th>
					<th>Role</th>
					<th>Team</th>
					<th>Comment</th>
					<th>Created</th>
					<th>Created By</th>
					<th>Modified</th>
					<th>Modified By</th>
					<th>Do</th>
				</thead>

				<?php foreach($this->survey_team_requests as $request): ?>
					<?php if ($request['state'] == 1): ?>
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
							<td>
								<form method="POST" action="/psrsearch/requests/<?= $request['id']?>">
									<button name="action" value="accept">Accept</button>
									<button name="action" value="reject">Reject</button>
									<input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
									<?php echo Html::input('token'); ?>
								</form>
							</td>
						</tr>
					<?php endif ?>
				<?php endforeach ?>

			</table>
			<?php else: ?>
			<div class="column"><p>There are no pending requests.</p></div>
			<?php endif ?>

		</section>
		<?php endif ?>

		<?php if ($this->filter == 'all' || $this->filter == 'roles'): ?>
		<section class="flex light column">

			<div class="row space-between">
				<h3>PSRSearch Role Requests</h3>
			</div>

			<?php if ($this->role_requests): ?>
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
					<th>Do</th>
				</thead>

				<?php foreach($this->role_requests as $request): ?>
					<?php if ($request['state'] == 1): ?>
						<tr>
							<td><?= $request['id'] ?></td>
							<td><?= $request['type'] ?></td>
							<td><?= $request['name']?> (<?=$request['member_id']?>)</td>
							<td><?= $request['comment'] ?></td>
							<td><?= $request['created'] ?></td>
							<td><?= $request['created_by'] ?></td>
							<td><?= $request['modified'] ?></td>
							<td><?= $request['modified_by'] ?></td>
							<td>
								<form method="POST" action="/psrsearch/requests/<?= $request['id']?>">
									<button name="action" value="accept">Accept</button>
									<button name="action" value="reject">Reject</button>
									<input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
									<?php echo Html::input('token'); ?>
								</form>
							</td>
						</tr>
					<?php endif ?>
				<?php endforeach ?>
	
			</table>
			<?php else: ?>
			<div class="column"><p>There are no pending requests.</p></div>
			<?php endif ?>

		</section>
		<?php endif ?>

	</div>

</div>

