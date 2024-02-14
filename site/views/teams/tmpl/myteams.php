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

                <?php if (count($this->myteams_requests) > 0): ?>
                <section class="flex light column">
                        <div class="row space-between">
                                <h2>Pending Team Requests</h2>
                        </div>

                        <div class="divider"></div>

                        <?php foreach($this->myteams_requests as $request): ?>
                                <?php if ($request['type'] == 'leader'): ?>
                                        <div class="flex row space-between align-center">
                                                <div><p>Your request to join team <a href="/psrsearch/teams/<?= $request['team_id'] ?>">[<?=$request['team_name']?></a> as a team leader is still pending.</p></div>
                                                <form method="POST" action="/psrsearch/requests/<?= $request['id'] ?>>
                                                <div class="flex row space-around align-center">
                                                        <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                                        <input type="hidden" name="role" value="leader">
                                                        <button type="submit" name="action" value="cancel">Cancel Request</button>
                                                </div>

                                                <?php echo Html::input('token'); ?>
                                                </form>
                                        </div>
                                <?php endif ?>

                                <?php if ($request['type'] == 'mentor'): ?>
                                        <div class="flex row space-between align-center">
                                                <div><p>Your request to join team <a href="/psrsearch/teams/<?= $request['team_id'] ?>">[<?=$request['team_name']?></a> as a team mentor is still pending.</p></div>
                                                <form method="POST" action="/psrsearch/requests/<?= $request['id']?>">
                                                <div class="flex row space-around align-center">
                                                        <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                                        <input type="hidden" name="role" value="mentor">
                                                        <button type="submit" name="action" value="cancel">Cancel Request</button>
                                                </div>

                                                <?php echo Html::input('token'); ?>
                                                </form>
                                        </div>
                                <?php endif ?>

                                <?php if ($request['type'] == 'member'): 
                                        $this->membership_pending = 1;        
                                ?>
                                        <div class="flex row space-between align-center">
                                                <div><p>Your team membership request to <a href="/psrsearch/teams/<?= $request['team_id'] ?>"><?=$request['team_name']?></a> is pending.</p></div>
                                                <form method="POST" action="/psrsearch/requests/<?= $request['id'] ?>">
                                                <div class="flex row space-around align-center">
                                                        <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                                        <input type="hidden" name="role" value="member">
                                                        <button type="submit" name="action" value="cancel">Cancel Request</button>
                                                </div>

                                                <?php echo Html::input('token'); ?>
                                                </form>
                                        </div>
                                <?php endif ?>

                        <?php endforeach ?>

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
                                <?php if ($this->team_leader && $this->show_request_count): ?>
                                <th align="center"scope="col">Pending Requests</th>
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
                                        <?php if ($team['mentor']) { Helpers\Html::member_type_badge('mentor'); } ?>
                                </td>
                                <?php if ($this->show_request_count): ?>
                                <?php if ($team['leader']): ?>
                                        <?php if ($team['requests_pending']): ?>
                                                <td align="center"><div><div class="chip red"><a href="/psrsearch/teams/<?=$team['team_id']?>/manage"><?= $team['requests_pending'] ?></div></td>
                                        <?php else: ?>
                                                <td align="center"><div><div>0</div></div></td>
                                        <?php endif ?>
                                <?php elseif ($this->team_leader): ?>
                                        <td align="center"></td>
                                <?php endif ?>        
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

                <?php if (!$this->myteams_requests && !$this->myteams_data): ?>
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
