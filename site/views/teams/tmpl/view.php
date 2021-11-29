<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<div class="contentpane">
		<?php if ($this->team_id): ?>
        <div class="content-header">
        	<h2 class="light">Team (<?= $this->team_name ?>)</h2>
			<?php Helpers\Html::team_navbar('overview',$this->member_type,$this->team_id) ?>
        </div>
		<?php endif ?>

        <div class="contentpaneopen">

		<?php if ($this->team_id): ?>
		<section class="flex light column first">
			<div class="row space-between">
				<h3>Summary</h3>
				<div>Last activity: <b><?= $this->last_activity_date ?></b></div>
			</div>
			<div class="divider"></div>
			<table>
				<tr>
					<th class="l-cell summary-hdr" scope="col" align="center">Plots Graded</th>
					<th class="r-cell summary-hdr" scope="col" align="center">Noise</th>
					<th class="r-cell summary-hdr" scope="col" align="center">RFI</th>
					<th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars</th>
					<th class="m-cell summary-hdr" scope="col" align="center">New Pulsars</th>
				</tr>
				<tr>
					<td class="l-cell summary-data" align="center"><?= $this->num_plots_reviewed ?></td>
					<td class="m-cell summary-data" align="center"><?= $this->num_noise ?></td>
					<td class="m-cell summary-data" align="center"><?= $this->num_rfi ?></td>
					<td class="m-cell summary-data" align="center"><?= $this->num_known ?></td>
					<td class="r-cell summary-data" align="center"><?= $this->num_newpulsar ?></td>
				</tr>
			</table>
		</section>
		<?php endif ?>

		<?php if ($this->team_id): ?>
		<section class="flex light column last">
			<div class="row space-between">
				<h3>Members</h3>
			</div>
	                <div class="divider"></div>
			<table>
				<tr>
                        		<th scope="col">Name</th>
                        		<th scope="col" align="center">Plots Graded</th>
        	                	<th scope="col" align="center">Noise</th>
        	                	<th scope="col" align="center">RFI</th>
	                        	<th scope="col" align="center">Known Pulsars</th>
	                        	<th scope="col" align="center">New Pulsars</th>
				</tr>
				<?php foreach($this->team_summary as $item): ?>
	                        <tr>
        	                        <td><?= $item['firstname'] ?> <?= $item['lastname'] ?></td>
                	                <td align="center"><?= $item['total'] ?></td>
									<td align="center"><?= $item['noise'] ?></td>
                                	<td align="center"><?= $item['rfi'] ?></td>
                        	        <td align="center"><?= $item['known'] ?></td>
									<td align="center"><?= $item['newpulsar'] ?></td>
	                        </tr>
				<?php endforeach ?>

			</table>
	    </section>
		<?php endif ?>
		
	</div>
</div>

