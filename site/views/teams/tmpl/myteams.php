<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<div class="contentpane">
        <div class="content-header">
			<h2>Teams (<?= $this->first_name ?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h2>
        </div>
        <div class="contentpaneopen">

		<?php if ($this->team_data): ?>
		<section class="flex light column first">
                <div class="row space-between">
                        <h2>My Teams</h2>
                </div>

                <div class="divider"></div>

                <table>
                        <tr>
                                <th scope="col"></th>
                                <th align="center"scope="col">Membership Requests</th>
                                <th align="center"scope="col">Members</th>
                                <th align="center"scope="col">Plots Graded</th>
                                <th align="center"scope="col">Noise</th>
                                <th align="center"scope="col">RFI</th>
                                <th align="center"scope="col">Known Pulsars</th>
                                <th align="center"scope="col">New Pulsars</th>
                        </tr>
                        <?php foreach($this->team_data as $team): ?>
                        <tr>
                                <td><a href='/psrsearch/teams/<?=$team['team_id']?>'><?=$team['name']?></a></td>
                                <td align="center"><div><div <?php if ($team['num_inactivated_members']): ?> class="chip red"<?php endif ?>><?= $team['num_inactivated_members'] ?></div></td>
                                <td align="center"><?=$team['num_activated_members']?></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/all"><?=$team['num_plots_reviewed']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/noise"><?=$team['num_noise']?></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/rfi"><?=$team['num_rfi']?></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/knownpulsars"><?=$team['num_known']?></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/newpulsars"><?=$team['num_new']?></td>
                        </tr>
                        <?php endforeach ?>
                </table>
		</section>
		<?php endif ?>


		<section class="flex light column last">
			<div class="row space-between">
        		<h3>Add team</h3>
	    	</div>
           	<div class="divider"></div>
			<div class="flex row">
				<form method="POST">
				<label for="newteam">Team Name</label>
				<input id="newteam" type="text" name="team_name">
				<button name="action" value="create">New Team</button>
				</form>
			</div>
		</section>
	</div>
</div>

