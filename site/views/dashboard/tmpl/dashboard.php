<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('dashboard'); ?>

<div class="contentpane">
	<div class="content-header">
		<h2>Dashboard (<?= $this->first_name ?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h2>
	</div>

	<div class="contentpaneopen">

        <section class="flex light column first">
                <div class="row space-between">
                        <h2>Team Activity snapshot</h2>
                </div>

                <div class="divider"></div>

               <table>
                        <tr>
                                <th scope="col"></th>
                                <th align="center"scope="col">Plots Reviewed</th>
                                <th align="center"scope="col">Known Pulsars Found</th>
                                <th align="center"scope="col">RFI Found</th>
                        </tr>
                        <?php foreach($this->team_data as $team): ?>
                        <tr>
                                <td><a href='/psrsearch/teams/<?=$team['team_id']?>'><?=$team['name']?></a></td>
                                <td align="center"><?=$team['num_plots_reviewed']?></td>
                                <td align="center"><?=$team['num_known']?></td>
                                <td align="center"><?=$team['num_rfi']?></td>
                        </tr>
                        <?php endforeach ?>
                </table>

	</section>

        <section class="flex light column">
                <div class="row space-between">
                        <h2>Data (available to grade)</h2>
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

        <section class="flex light column last">
                <div class="row space-between">
                        <h2>Grading Activity snapshot</h2>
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

	</div>
	
</div>

