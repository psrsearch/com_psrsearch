<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('dashboard'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Dashboard (<?= $this->first_name?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h2>
        </div>
        <div class="contentpaneopen">
	        <section class="flex light column">
        	        <div class="row space-between">
                	        <h3>Data (available to grade)</h3>
	                </div>
                	<div class="divider"></div>
			<div class="flex row space-between align-center">
				<div><p>You are ready to grade your next plot.</p></div>
		                <div class="flex row space-around align-center">
        		        	<div class="button" id="d-next"><a href='/psrsearch/plots/grade'>Grade next available plot</a></div>
                			<div class="button" id="d-select">Select plot from list</div>
				</div>
	        	</div>
		</section>
        	<section class="flex light column">
                	<div class="row space-between">
                        	<h3>Activity snapshot</h3>
				<div>Last activity: <?= $this->last_activity_date ?></div>
        	        </div>
                	<div class="divider"></div>
			<table>
        	                <tr>
                	                <th class="l-cell summary-hdr" scope="col" align="center">Plots Reviewed</th>
                        	        <th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars Found</th>
                                	<th class="r-cell summary-hdr" scope="col" align="center">RFI Found</th>
	                        </tr>
        	                <tr>
                	                <td class="l-cell summary-data" align="center"><a href='/psrsearch/activity/plots'><?= $this->num_plots_reviewed ?></a></td>
                        	        <td class="m-cell summary-data" align="center"><a href='/psrsearch/activity/knownpulsars'><?= $this->num_known ?></a></td>
                                	<td class="r-cell summary-data" align="center"><a href='/psrsearch/activity/rfi'><?= $this->num_rfi ?></a></td>
	                        </tr>
        	        </table>
			<div class="psr-divider"></div>
                	<div class="row space-between">
				<div><p><a href='/psrsearch/activity'>See activity details</a></p></div>
	                </div>
		</section>
        	<section class="flex light column last">
                	<div class="row space-between">
                        	<h3>My Teams</h3>
	                </div>
                	<div class="divider"></div>
			<form action="#">
				<table>
                        		<tr>
						<th scope="col">Team ID</th>
						<th scope="col">Team Name</th>
						<th scope="col"></th>
					</tr>
					<?php foreach($this->teams as $item): ?>
                	        	<tr>
						<td><?= $item['team_id'] ?></td>
						<td><?= $item['team_name'] ?></a></td>
						<td><a href="/psrsearch/teams/<?= $item['team_id'] ?>">Overview</a> | <a href="/psrsearch/teams/<?= $item['team_id'] ?>/manage">Manage</a></td>
					</tr>
					<?php endforeach ?>
				</table>
			</form>
		</section>
	</div>
</div>

