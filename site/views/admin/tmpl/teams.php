<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('admin.js');

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="content-header">
		<h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('teams') ?>
	</div>

	<div class="contentpaneopen">

		<section class="flex light column last">

			<div class="row space-between">
				<h3>Teams</h3>
			</div>

			<div class="divider"></div>

				<table id="team_list"  class="admin">
					<thead>
						<tr>
								<th scope="col">Team</th>
								<th scope="col">Members</th>
								<th scope="col"># Plots</th>
								<th scope="col"><?= $this->week_name ?></th>
								<th scope="col"><?= $this->month_name ?></th>
								<th scope="col">Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach($this->teamdata as $item): ?>
						<tr>
								<td><a href='/psrsearch/teams/<?= $item['team_id']?>'><?= $item['team'] ?></a></td>
								<td><?= $this->teammembercounts[ $item['team_id'] ] ?></td>
								<td><?= $item['total'] ? $item['total'] : 0 ?></td>
								<td><?= $item['week'] ? $item['week'] : 0 ?></td>
								<td><?= $item['month'] ? $item['month'] : 0 ?></td>
								<td>
								<?php if ($item['total'] == 0 && $this->teammembercounts[ $item['team_id']] <= 1 ):?>
								<form method="POST">
											<button name="action" value="delete">Delete</button>
											<input type="hidden" name="team_id" value="<?=$item['team_id']?>">
											<input type="hidden" name="return" value="<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>">
											<?php echo Html::input('token'); ?>
									</form>
								<?php endif; ?>
								</td>

						</tr>
						<?php endforeach ?>
					</tbody>
				</table>

			</div>

		</section>

	</div>

</div>
