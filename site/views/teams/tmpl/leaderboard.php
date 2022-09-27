<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<div class="contentpane">
	<header id="content-header">
	        <h2>Leaderboard</h2>

			<div id="content-header-extra">
        		<p>
                    <a class="icon-add add btn" href="/psrsearch/teams/browse">Browse Teams</a>
	        		<a class="icon-add add btn" href="/psrsearch/teams">My Teams</a>
				</p>
			</div>
	</header>

    <div class="contentpaneopen">

		<section class="flex light column first">
			<div class="row space-between">
				<h3>Leaderboard</h3>
	                </div>
        	        <div class="divider"></div>
			<table>
				<tr>
					<th scope="col">Team</th>
					<th scope="col"><?= $this->week_name ?></th>
					<th scope="col"><?= $this->month_name ?></th>
					<th scope="col">Total</th>
				</tr>
				<?php foreach($this->teamdata as $item): ?>
	                        <tr>
					<td><a href="/psrsearch/teams/<?=$item['team_id']?>"><?= $item['team'] ?></a></td>
	        	                <td><?= $item['week'] ?></td>
        	        	        <td><?= $item['month'] ?></td>
                	        	<td><?= $item['total'] ?></td>
	                	</tr>
				<?php endforeach ?>
			</table>
		</section>
	</div>
</div>

