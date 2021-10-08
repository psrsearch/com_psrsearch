<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<div class="contentpane">
        <div class="content-header">
        	<h2 class="light">Team (<?= $this->team_name ?>)</h2>
		<?php Helpers\Html::team_navbar('overview',$this->member_type,$this->team_id) ?>
        </div>
        <div class="contentpaneopen">
		<section class="flex light column">
			<div class="row space-between">
				<h3>Team Activity Snapshot</h3>
				<div>Last activity: <b><?= $this->last_activity_date ?></b></div>
			</div>
			<div class="divider"></div>
			<table>
				<tr>
					<th class="l-cell summary-hdr" scope="col" align="center">Plots Reviewed</th>
					<th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars Found</th>
					<th class="r-cell summary-hdr" scope="col" align="center">RFI Found</th>
				</tr>
				<tr>
					<td class="l-cell summary-data" align="center"><?= $this->num_plots_reviewed ?></td>
					<td class="m-cell summary-data" align="center"><?= $this->num_known ?></td>
					<td class="r-cell summary-data" align="center"><?= $this->num_rfi ?></td>
				</tr>
			</table>
		</section>
		<section class="flex light column last">
			<div class="row space-between">
				<h3>Members</h3>
			</div>
	                <div class="divider"></div>
			<table>
				<tr>
                        		<th scope="col">Name</th>
                        		<th scope="col">Total</th>
	                        	<th scope="col">Known</th>
        	                	<th scope="col">RFI</th>
				</tr>
				<?php foreach($this->team_summary as $item): ?>
	                        <tr>
        	                        <td><?= $item['firstname'] ?> <?= $item['lastname'] ?></td>
                	                <td><?= $item['total'] ?></td>
                        	        <td><?= $item['known'] ?></td>
                                	<td><?= $item['rfi'] ?></td>
	                        </tr>
				<?php endforeach ?>

			</table>
	        </section>
	</div>
</div>

