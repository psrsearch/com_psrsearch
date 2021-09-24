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
				<td><?= $item[0] ?></td>
	                        <td><?= $item[1] ?></td>
        	                <td><?= $item[2] ?></td>
                	        <td><?= $item[3] ?></td>
                	</tr>
			<?php endforeach ?>
		</table>
	</section>

	<section class="flex light column last">
		<div class="row">
			<p>This data is currently too slow to generate on the fly. (15+ seconds)<br>
			Will implement rollup tables and asynchronous updates.</p>
		</div>
	</section>

</article>

