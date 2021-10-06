<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<article>

        <h1 class="light">Team Summary (Leaderboard)</h1>

        <?php Helpers\Html::team_navbar($this->menu, 'summary', False) ?>

	<section class="flex light column">
		<div class="row space-between">
			<h2>Leaderboard</h2>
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
				<td><?= $item['team'] ?></td>
	                        <td><?= $item['week'] ?></td>
        	                <td><?= $item['month'] ?></td>
                	        <td><?= $item['total'] ?></td>
                	</tr>
			<?php endforeach ?>
		</table>
	</section>

</article>

