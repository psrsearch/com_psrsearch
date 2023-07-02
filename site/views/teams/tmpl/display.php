<?php
use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<div class="contentpane">

        <header id="content-header">
                <h2>My Teams</h2>
		<div id="content-header-extra">
        		<p>
                                <a class="icon-add add btn" href="/psrsearch/teams/leaderboard">Leaderboard</a>
                                <a class="icon-add add btn" href="/psrsearch/teams/join">Join Team</a>
                                <a class="icon-add add btn" href="/psrsearch/teams/browse">Browse All Teams</a>
	        		<a class="icon-add add btn" href="/psrsearch/teams/create">Create New Team</a>
			</p>
		</div>
	</header>

        <div class="contentpaneopen">

                <?php if ($this->getError()): ?>
                <section class="flex light column">
                        <div class="flex column">
                                <p class="error"><?php echo $this->getError(); ?></p>
                        </div>
                </section>
                <?php endif ?>

                <?php if (count($this->myrequests) > 0): ?>
                <section class="flex light column">
                        <div class="row space-between">
                                <h2>Pending Team Requests</h2>
                        </div>

                        <div class="divider"></div>

                        <?php if (count($this->myrequests) > 0): ?>
                        <table id='request_list'>
                                <thead>
                                        <tr>
                                                <th align="left"scope="col">Team</th>
                                                <th align="center"scope="col">Comment</th>
                                                <th align="center"scope="col">Date</th>
                                        </tr>
                                </thead>
                                <tbody>
                                        <?php foreach($this->myrequests as $request): ?>
                                        <tr>
                                                <td><a href='/psrsearch/teams/<?=$request['target_id']?>'><?=$request['team_name']?></a></td>
                                                <td align="center"><?=$request['comment']?></td>
                                                <td align="center"><?=$request['modified']?></td>
                                        </tr>
                                        <?php endforeach ?>
                                </tbody>
                        </table>
                        <?php endif ?>

                </section>
                <?php endif ?>

                <?php if ($this->myteams_data): ?>
                <section class="flex light column">
                <div class="row space-between">
                        <h2>My teams</h2>
                </div>

                <div class="divider"></div>
                        <table>
                        <tr>
                                <th scope="col"></th>
                                <th align="center"scope="col">Role</th>
                                <?php if ($this->team_leader): ?>
                                <th align="center"scope="col">Membership Requests</th>
                                <?php endif ?>
                                <th align="center"scope="col">Plots</th>
                                <th align="center"scope="col">New Pulsars</th>
                                <th align="center"scope="col">Known Pulsars</th>
                                <th align="center"scope="col">RFI</th>
                                <th align="center"scope="col">Noise</th>
                        </tr>
                        <?php foreach($this->myteams_data as $team): ?>
                        <tr>
                                <td><a href='/psrsearch/teams/<?=$team['team_id']?>'><?=$team['name']?></a></td>
                                <td class="nowrap" align="center">
                                        <?php if ($team['member']) { Helpers\Html::member_type_badge('student'); } ?>
                                        <?php if ($team['leader']) { Helpers\Html::member_type_badge('teacher'); } ?>
                                </td>
                                <?php if ($team['leader']): ?>
                                <td align="center"><div><div <?php if ($team['num_inactivated_members']): ?> class="chip red"<?php endif ?>><?= $team['num_inactivated_members'] ?></div></td>
                                <?php elseif ($this->team_leader): ?>
                                <td align="center"></td>
                                <?php endif ?>        
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/all"><?=$team['num_plots_reviewed']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/new"><?=$team['num_new']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/known"><?=$team['num_known']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/rfi"><?=$team['num_rfi']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/noise"><?=$team['num_noise']?></a></td>

                                

                        </tr>
                        <?php endforeach ?>
                        </table>
	        </section>
                <?php endif ?>

                <?php if (!$this->myrequests && !$this->myteams_data): ?>
                <section class="flex light column">
                        <div class="row space-between">
                                <h2>My Teams</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="flex row"><p>You are not currently associated with any teams.</p></div>
                </section>
                <?php endif ?>


	</div>
</div>
