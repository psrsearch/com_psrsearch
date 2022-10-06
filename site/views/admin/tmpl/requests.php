<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('teachers') ?>
        </div>


        <div class="contentpaneopen">

		<?php if ($this->pending_sc_requests): ?>
		<section class="flex light column">
			<div class="row space-between">
				<h3>Role: Survey Creator</h3>
			</div>

			<div class="divider"></div>

			<form method="POST">
				<input type="hidden" name="request" value="survey-creator" />
				<table class="admin">
					<thead>
						<tr>
							<th class="name">Name</th>
							<th>Email</th>
							<th>Comment</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($this->pending_sc_requests as $r):?>
						<tr>
							<td><?=$r['firstname'] ?> <?= $r['lastname'] ?> </td>
							<td><?=$r['email']?></td>
							<td><?=$r['comment']?></td>
							<td><button name="action" value="accept-<?= $r['member_id'] ?>">Accept</button><button name="action" value="reject-<?= $r['member_id'] ?>">Reject</button></td>
						</tr>
						<?php endforeach ?>
					</tbody>
				</table>

				<?php echo Html::input('token'); ?>
			</form>
		</section>
		<?php endif ?>

		<?php if ($this->pending_tc_requests): ?>
		<section class="flex light column">
			<div class="row space-between">
				<h3>Role: Team Creator</h3>
			</div>

			<div class="divider"></div>

			<form method="POST">
				<input type="hidden" name="request" value="team-creator" />
				<table class="admin">
					<thead>
						<tr>
							<th class="name">Name</th>
							<th>Email</th>
							<th>Comment</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($this->pending_tc_requests as $r):?>
						<tr>
							<td><?=$r['firstname'] ?> <?= $r['lastname'] ?> </td>
							<td><?=$r['email']?></td>
							<td><?=$r['comment']?></td>
							<td><button name="action" value="accept-<?= $r['member_id'] ?>">Accept</button><button name="action" value="reject-<?= $r['member_id'] ?>">Reject</button></td>
						</tr>
						<?php endforeach ?>
					</tbody>
				</table>
				
				<?php echo Html::input('token'); ?>
			</form>
		</section>
		<?php endif ?>

	</div>
</div>

