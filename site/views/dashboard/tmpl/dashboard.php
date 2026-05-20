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
                <div class="column">
                        <h2>Dashboard - <?= $this->member['firstname'] ?> <?= $this->member['lastname'] ?></h2>
                        <h4>Member ID: (<?= $this->member['member_id']?>)</h4>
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

                <section class="flex light column">

                        <div class="row space-between">
                                <h2>Available Actions</h2>
                        </div>

                        <div class="divider"></div>
        
                        <?php foreach($this->myteams_requests as $request): ?>
                                <?php if ($request['type'] == 'leader'): ?>
                                        <div class="flex row space-between align-center">
                                                <div><p>Your request to join team <a href="/psrsearch/teams/<?= $request['target_id'] ?>">[<?=$request['team_name']?></a> as a team leader is still pending.</p></div>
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
                                                <div><p>Your request to join team <a href="/psrsearch/teams/<?= $request['target_id'] ?>">[<?=$request['team_name']?></a> as a team mentor is still pending.</p></div>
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
                                                <div><p>Your team membership request to <a href="/psrsearch/teams/<?= $request['target_id'] ?>"><?=$request['team_name']?></a> is pending.</p></div>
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

                        <?php if (!$this->team_id && !$this->membership_pending): ?>

                                <div class="flex row space-between align-center">
                                        <div><p>Please join a pulsar search team in order to analyze pulsar candidate data.</p></div>
                                        <div class="flex row space-around align-center">
                                                <div class="button" id="d-cert"><a href='/psrsearch/teams/join'>Join a team</a></div>
                                        </div>
                                </div>

                        <?php elseif (!in_array('psc-certified', $this->roles)): ?>

                                <div class="flex row space-between align-center">
                                        <div><p>You need to get certified before you can analyze pulsar candidate data.</p></div>
                                        <div class="flex row space-around align-center">
                                                <div class="button" id="d-cert"><a href='/psrsearch/certification'>Get Certified</a></div>
                                        </div>
                                </div>

                        <?php else: ?>

                                <?php if (count($this->surveys) <= 0): ?>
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
                                        <th class="r-cell summary-hdr" scope="col" align="center">Maybe</th>
                                        <th class="r-cell summary-hdr" scope="col" align="center">RFI</th>
                                        <th class="r-cell summary-hdr" scope="col" align="center">Noise</th>
                                </tr>
                                <tr>
                                        <td class="l-cell summary-data" align="center"><a href="/psrsearch/activity/all"><?= $this->num_plots_reviewed ?></a></td>
                                        <td class="m-cell summary-data" align="center"><a href="/psrsearch/activity/newpulsars"><?= $this->num_new ?></a></td>
                                        <td class="m-cell summary-data" align="center"><a href="/psrsearch/activity/knownpulsars"><?= $this->num_known ?></a></td>
                                        <td class="r-cell summary-data" align="center"><a href="/psrsearch/activity/maybe"><?= $this->num_maybe ?></a></td>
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

                <section class="flex light column">
                        <div class="row space-between">
                                <h2>My surveys</h2>
                        </div>

                        <div class="divider"></div>

                        <table id='survey_list'>
                        <thead>
                                <tr>
                                        <th></th>
                                        <th align="center" scope="col">Role</th>
                                        <?php if ($this->survey_manager): ?>
                                        <th align="center" scope="col">Pending Requests</th>
                                        <th align="center" scope="col"></th>
                                        <?php endif ?>
                                        <th align="center" scope="col"></th>
                                </tr>
                        </thead>
                        <tbody>
                                <?php foreach($this->surveys as $survey): ?> 
                                <tr>
                                        <td>
                                                <a href="/psrsearch/surveys/<?=$survey['alias']?>"><?=$survey['title']?></a>
                                        </td>
                                        <td class="nowrap" align="center">
                                                <?php if ($survey['member'] || $survey['team_member']) { Helpers\Html::role_badge('survey_member'); } ?>
                                                <?php if ($survey['owner']) { Helpers\Html::role_badge('survey_owner'); } ?>
                                                <?php if ($survey['manager']) { Helpers\Html::role_badge('survey_manager'); } ?>
                                        </td>

                                        <?php if ($this->survey_manager): ?>
                                                <?php if ($survey['manager'] || $survey['owner']): ?>
                                                        <?php if ($survey['requests_pending']): ?>
                                                                <td align="center"><div><div class="chip red"><a href="/psrsearch/surveys/<?=$survey['survey_id']?>/manage"><?= $survey['requests_pending'] ?></div></td>
                                                        <?php else: ?>
                                                                <td align="center"><div><div>0</div></div></td>
                                                        <?php endif ?>
                                                        <td><div class="button" id="d-next"><a href="/psrsearch/surveys/<?=$survey['alias']?>/manage">Manage Survey</a></div></td>
                                                <?php else: ?>
                                                        <td align="center"></td>
                                                        <td align="center"></td>
                                                <?php endif ?>      
                                        <?php endif ?>      
                                        
                                        <td align="center">
                                                <?php if (in_array('psc-certified', $this->roles) && $this->team_id): ?>
                                                        <div class="button" id="d-next"><a href="/psrsearch/plots/grade/psc-survey/<?=$survey['alias']?>">Grade next available plot</a></div>
                                                <?php endif ?>
                                        </td>
                                        


                                </tr>
                                <?php endforeach ?>
                        </tbody>
                        </table>

                </section>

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
                                <?php if ($this->team_leader && ($this->show_team_request_count || $this->show_survey_request_count )): ?>
                                <th align="center"scope="col">Pending Requests</th>
                                <?php endif ?>
                                <th align="center"scope="col">Plots</th>
                                <th align="center"scope="col">New Pulsars</th>
                                <th align="center"scope="col">Known Pulsars</th>
                                <th align="center"scope="col">Maybe</th>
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
                                <?php if ($this->show_team_request_count || $this->show_survey_request_count): ?>
                                <?php if ($team['leader']): ?>
                                        <?php if ($team['requests_pending'] || $team['survey_requests_pending']): ?>
                                                <td align="center"><div><div class="chip red"><a href="/psrsearch/teams/<?=$team['team_id']?>/manage"><?= ($team['requests_pending']+$team['survey_requests_pending']) ?></div></td>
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
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/maybe"><?=$team['num_maybe']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/rfi"><?=$team['num_rfi']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/plots/noise"><?=$team['num_noise']?></a></td>

                                

                        </tr>
                        <?php endforeach ?>
                        </table>

        	</section>
                <?php endif ?>

        </div>
	
</div>

