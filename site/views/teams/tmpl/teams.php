<?php
use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('jquery-confirm.js')->js('teams.js'); 
?>

<div class="contentpane">

	<header id="content-header">
	    <h2>Teams</h2>
		<div id="content-header-extra">
    		<p>
	       		<a class="icon-add add btn" href="/psrsearch/teams/myteams">My Teams</a>
	       		<a class="icon-add add btn" href="/psrsearch/teams?task=create">Create New Team</a>
			</p>
		</div>
	</header>

    <div class="contentpaneopen">

		<?php if ($this->myteams): ?>
		<section class="flex light column">
			<div class="row space-between">
				<h2>My Teams</h2>
			</div>

			<div class="divider"></div>

			<table>
				<tr>
					<th scope="col">Team</th>
					<th scope="col"><?= $this->week_name ?></th>
					<th scope="col"><?= $this->month_name ?></th>
					<th scope="col">Total</th>
				</tr>
				<?php foreach($this->teamdata as $item):
						if (!in_array($item['team_id'], $this->myteams))
						{
							continue;
						}
				?>
				<tr>
					<td><a href="/psrsearch/teams/<?=$item['team_id']?>"><?= $item['team'] ?></a></td>
					<td><?= $item['week'] ?></td>
					<td><?= $item['month'] ?></td>
					<td><?= $item['total'] ?></td>
				</tr>
				<?php endforeach ?>
			</table>
		</section>
		<?php endif ?>

		<section class="flex light column last">
			<div class="row space-between">
				<h3>Teams</h3>
			</div>

			<div class="divider"></div>

			<table id="team_list"  class="admin">
				<thead>
					<tr>
							<th scope="col">Team</th>
							<th scope="col"><?= $this->week_name ?></th>
							<th scope="col"><?= $this->month_name ?></th>
							<th scope="col">Total</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($this->teamdata as $item): ?>
					<tr>
							<td><a href='/psrsearch/teams/<?= $item['team_id']?>'><?= $item['team'] ?></a></td>
							<td><?= $item['week'] ?></td>
							<td><?= $item['month'] ?></td>
							<td><?= $item['total'] ?></td>
					</tr>
					<?php endforeach ?>
				</tbody>
			</table>
		</section>

	</div>

</div>
