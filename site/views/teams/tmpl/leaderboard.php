<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2 class="light">Team Summary (Leaderboard)</h2>
                <?php if ($this->team_id):
			Helpers\Html::team_navbar('overview',$this->member_type,$this->team_id);
		endif;
		?>

        </div>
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
					<td><?= $item['team'] ?></td>
	        	                <td><?= $item['week'] ?></td>
        	        	        <td><?= $item['month'] ?></td>
                	        	<td><?= $item['total'] ?></td>
	                	</tr>
				<?php endforeach ?>
			</table>
		</section>
	</div>
</div>

