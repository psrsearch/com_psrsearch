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
					<td class="l-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team_id ?>/plots/all"><?= $this->num_plots_reviewed ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team_id ?>/plots/noise"><?= $this->num_noise ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team_id ?>/plots/rfi"><?= $this->num_rfi ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team_id ?>/plots/knownpulsars"><?= $this->num_known ?></a></td>
					<td class="r-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team_id ?>/plots/newpulsars"><?= $this->num_newpulsar ?></a></td>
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
        	                        <td><a href="/psrsearch/activity/<?= $item['member_id'] ?>"><?= $item['firstname'] ?> <?= $item['lastname'] ?></a></td>
                	                <td align="center"><a href="/psrsearch/activity/plots/<?= $item['member_id'] ?>"><?= $item['total'] ?></a></td>
					<td align="center"><a href="/psrsearch/activity/noise/<?= $item['member_id'] ?>"><?= $item['noise'] ?></a></td>
                                	<td align="center"><a href="/psrsearch/activity/rfi/<?= $item['member_id'] ?>"><?= $item['rfi'] ?></a></td>
                        	        <td align="center"><a href="/psrsearch/activity/knownpulsars/<?= $item['member_id'] ?>"><?= $item['known'] ?></a></td>
					<td align="center"><a href="/psrsearch/activity/newpulsars/<?= $item['member_id'] ?>"><?= $item['newpulsar'] ?></a></td>
	                        </tr>
				<?php endforeach ?>

			</table>
	    </section>
		<?php endif ?>
		
	</div>
</div>

