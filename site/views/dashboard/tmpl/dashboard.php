<?php

use \Components\Psrsearch\Helpers;

$this->css();

$login_url = Route::url("index.php?option=com_users&view=login&return=" . base64_encode(Request::getString("REQUEST_URI", "", "server")));

$this->membership_pending = 0;
?>

<?php Helpers\Html::psrsearch_navbar('dashboard'); ?>
<style>
.error:before {
        content: "\26a0";
}

td.nowrap { white-space: nowrap; }
</style>
<div class="contentpane">

        <header id="content-header">
                <h2>Dashboard (<?= $this->member['firstname'] ?> <?= $this->member['lastname'] ?>)</h2>
	</header>

        <div class="contentpaneopen">

        <?php if ($this->getError()): ?>
        <section class="flex light column">
                <div class="flex column">
                        <p class="error"><?php echo $this->getError(); ?></p>
                </div>
        </section>
        <?php endif ?>

        <section class="flex light column">

                <div class="row space-between">
                        <h2>Available Actions</h2>
                </div>

                <div class="divider"></div>

                        <?php foreach($this->myteams_acl as $team): ?>

                                <?php if ($team['leader_req']): ?>
                                        <div class="flex row space-between align-center">
                                                <div><p>Your request to join team <a href="/psrsearch/teams/<?= $team['team_id'] ?>">[<?=$team['team_name']?></a> as a team leader is still pending.</p></div>
                                                <form method="POST" action="/psrsearch/teams/<?= $this->team_requests[0]['target_id'] ?>>
                                                <div class="flex row space-around align-center">
                                                        <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                                        <input type="hidden" name="role" value="leader">
                                                        <button type="submit" name="action" value="cancel_request">Cancel Request</button>
                                                </div>

                                                <?php echo Html::input('token'); ?>
                                                </form>
                                        </div>
                                <?php endif ?>

                                <?php if ($team['mentor_req']): ?>
                                        <div class="flex row space-between align-center">
                                                <div><p>Your request to join team <a href="/psrsearch/teams/<?= $team['team_id'] ?>">[<?=$team['team_name']?></a> as a team mentor is still pending.</p></div>
                                                <form method="POST" action="/psrsearch/teams/<?= $this->team['team_id'] ?>>
                                                <div class="flex row space-around align-center">
                                                        <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                                        <input type="hidden" name="role" value="mentor">
                                                        <button type="submit" name="action" value="cancel_request">Cancel Request</button>
                                                </div>

                                                <?php echo Html::input('token'); ?>
                                                </form>
                                        </div>
                                <?php endif ?>

                                <?php if ($team['member_req']): 
                                        $this->membership_pending = 1;        
                                ?>
                                        <div class="flex row space-between align-center">
                                                <div><p>Your team membership request to <a href="/psrsearch/teams/<?= $team['team_id'] ?>"><?=$team['team_name']?></a> is pending.</p></div>
                                                <form method="POST" action="/psrsearch/teams/<?= $team['team_id'] ?>">
                                                <div class="flex row space-around align-center">
                                                        <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                                        <input type="hidden" name="role" value="member">
                                                        <button type="submit" name="action" value="cancel_request">Cancel Request</button>
                                                </div>

                                                <?php echo Html::input('token'); ?>
                                                </form>
                                        </div>
                                <?php endif ?>

                        <?php endforeach ?>

                        <?php if (!$this->team_id && !$this->membership_pending): ?>

                                <div class="flex row space-between align-center">
                                        <div><p>You need to join a pulsar search team before you can grade pulsar candidate plots</p></div>
                                        <div class="flex row space-around align-center">
                                                <div class="button" id="d-cert"><a href='/psrsearch/teams/join'>Join a team</a></div>
                                        </div>
                                </div>

                        <?php elseif (!in_array('psc-certified', $this->roles)): ?>

                                <div class="flex row space-between align-center">
                                        <div><p>You need to get certified before you can grade pulsar candidate plots.</p></div>
                                        <div class="flex row space-around align-center">
                                                <div class="button" id="d-cert"><a href='/psrsearch/certification'>Get Certified</a></div>
                                        </div>
                                </div>

                        <?php else: ?>

                                <?php if (count($this->surveys) > 0): ?>
                                        <?php foreach($this->surveys as $survey): ?>
                                                <div class="flex row space-between align-center">
                                                        <div><p>You are ready to grade your next plot in survey [<a href="/psrsearch/surveys/<?=$survey['alias']?>"><?= $survey['title']?></a>].</p></div>
                                                        <div class="flex row space-around align-center">
                                                                <div class="button" id="d-next"><a href="/psrsearch/surveys/<?=$survey['alias']?>/grade">Grade next available plot</a></div>
                                                        </div>
                                                </div>
                                        <?php endforeach ?>
                                <?php else: ?>
                                        <div class="flex row space-between align-center">
                                        <div><p>Join a survey so you can start grading plots.</p></div>
                                        <div class="flex row space-around align-center">
                                                <div class="button" id="d-cert"><a href='/psrsearch/surveys'>Join a survey</a></div>
                                        </div>
                                </div>

                                <?php endif ?>
                        <?php endif ?>

        </section>


        <?php if (1 ||$this->certification_status == 2): ?>
        <section class="flex light column last">
                <div class="row space-between">
                        <h2>My Grading Summary</h2>
			<div>Last activity: <?= $this->last_activity_date ?></div>
                </div>

                <div class="divider"></div>

               <table>
                        <tr>
                                <th class="l-cell summary-hdr" scope="col" align="center">Plots</th>
                                <th class="m-cell summary-hdr" scope="col" align="center">New Pulsars</th>
                                <th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars</th>
                                <th class="r-cell summary-hdr" scope="col" align="center">RFI</th>
                                <th class="r-cell summary-hdr" scope="col" align="center">Noise</th>
                        </tr>
                        <tr>
                                <td class="l-cell summary-data" align="center"><a href="/psrsearch/activity/all"><?= $this->num_plots_reviewed ?></a></td>
                                <td class="m-cell summary-data" align="center"><a href="/psrsearch/activity/newpulsars"><?= $this->num_new ?></a></td>
                                <td class="m-cell summary-data" align="center"><a href="/psrsearch/activity/knownpulsars"><?= $this->num_known ?></a></td>
                                <td class="r-cell summary-data" align="center"><a href="/psrsearch/activity/rfi"><?= $this->num_rfi ?></a></td>
                                <td class="r-cell summary-data" align="center"><a href="/psrsearch/activity/noise"><?= $this->num_noise ?></td>
                        </tr>
                </table>


		<div class="psr-divider"></div>

                <div class="row space-between">
			<div><p><a href='/psrsearch/activity'>See activity details</a></p></div>
                </div>
	</section>
        <?php endif ?>

        <?php if ($this->team_data): ?>
        <section class="flex light column">
                <div class="row space-between">
                        <h2>My teams</h2>
                </div>

                <div class="divider"></div>

               <table>
                        <tr>
                                <th scope="col"></th>
                                <th align="center"scope="col">Role</th>
                                <th align="center"scope="col">Plots</th>
                                <th align="center"scope="col">New Pulsars</th>
                                <th align="center"scope="col">Known Pulsars</th>
                                <th align="center"scope="col">RFI</th>
                                <th align="center"scope="col">Noise</th>
                        </tr>
                        <?php foreach($this->team_data as $team): ?>
                        <tr>
                                <td><a href='/psrsearch/teams/<?=$team['team_id']?>'><?=$team['name']?></a></td>
                                <td class="nowrap" align="center">
                                        <?php if ($team['member']) { Helpers\Html::member_type_badge('student'); } ?>
                                        <?php if ($team['leader']) { Helpers\Html::member_type_badge('teacher'); } ?>
                                </td>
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

</div>
	
</div>

