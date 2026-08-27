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
				<form method="POST" action="/psrsearch/admin/members/unimpersonate" style="display:inline">
					<?php echo Html::input('token'); ?>
					<button type="submit" title="Clear any active impersonation">Stop Impersonating</button>
				</form>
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
								<th>ID</th>
								<th>Name</th>
								<th>Last Name</th>
								<th>First Name</th>
								<th>E-mail</th>
								<th>Roles</th>
								<th>Action</th>
							</tr>
						</thead>
					</table>

					<?php echo Html::input('token'); ?>
				</form>
			</div>
		</section>
	</div>
</div>

