<?php

use \Components\Psrsearch\Helpers;

$this->css();

$login_url = Route::url("index.php?option=com_users&view=login&return=" . base64_encode(Request::getString("REQUEST_URI", "", "server")));

?>

<?php Helpers\Html::psrsearch_navbar('dashboard'); ?>
<style>
.error:before {
        content: "\26a0";
}
</style>
<div class="contentpane">
	<div class="content-header">
                <?php if (User::isGuest()): ?>
                        <h2>Dashboard <?php Helpers\Html::member_type_badge($this->member_type);?></h2>
                <?php else: ?>
                        <h2>Dashboard (<?= $this->first_name ?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h2>
                <?php endif ?>
	</div>

        <div class="contentpaneopen">

        <section class="flex light column first">

        <?php if ($this->getError()): ?>
                <div class="flex column">
                        <p class="error"><?php echo $this->getError(); ?></p>
                </div>
        </section>

        <section class="flex light column">
        <?php endif ?>

                <div class="row space-between">
                        <h2>Available Actions</h2>
                </div>

                <div class="divider"></div>

                <?php if (User::isGuest()): ?>
                <div class="flex row space-between align-center">
                        <div><p>You need to login before you can use the PSRSearch application.</p></div>
     	                <div class="flex row space-around align-center">
                                <div class="button" id="d-login">
                                        <a href='<?= $login_url ?>'>Login</a>
                                </div>
			</div>
        	</div>
                <?php else: ?>

                <?php if ($this->unlinked): ?>
                <div class="flex row space-between align-center">
                        <div><p>Your email address matches an existing PSRsearch member. You can link your account to this PSRsearch member. </p></div>
     	                <div class="flex row space-around align-center">
                                <div class="button" id="d-cert"><a href='/psrsearch/register/link'>Link</a></div>
			</div>
        	</div>
                <?php endif ?>

                <?php if ($this->member_type == 'guest' && !$this->unlinked): ?>
                <div class="flex row space-between align-center">
                        <div><p>You need to register as a PSC search collaborator before you can grade plots</p></div>
     	                <div class="flex row space-around align-center">
                                <div class="button" id="d-cert"><a href='/psrsearch/register'>Register</a></div>
			</div>
        	</div>
                <?php endif ?>

                <?php if ($this->member_type == 'teacher' && $this->team_id == 0 && $this->pending_teacher_id == 0): ?>
                <div class="flex row space-between align-center">
                        <div><p>You need to create a pulsar search team</p></div>
     	                <div class="flex row space-around align-center">
                                <div class="button" id="d-cert"><a href='/psrsearch/teams'>Create a team</a></div>
			</div>
        	</div>
                <?php endif ?>

                <?php if ($this->member_type == 'student' && $this->team_id == 0 && $this->pending_team_id == 0): ?>
                <div class="flex row space-between align-center">
                        <div><p>You need to join a pulsar search team</p></div>
     	                <div class="flex row space-around align-center">
                                <div class="button" id="d-cert"><a href='/psrsearch/teams/join'>Join a team</a></div>
			</div>
        	</div>
                <?php endif ?>

                <?php if ($this->pending_teacher_id != 0) : ?>
                <div class="flex row space-between align-center">
                        <div><p>Your request to register as a team leader is still pending.</p></div>
        	</div>
                <?php endif ?>

                <?php if ($this->pending_team_id != 0) : ?>
                <div class="flex row space-between align-center">
                        <div><p>Your team membership request to (<?= $this->pending_team_name ?>) is pending.</p></div>
     	                <div class="flex row space-around align-center">
                                <div class="button" id="d-cert"><a href='/psrsearch/teams/join/cancel'>Cancel Request</a></div>
			</div>
        	</div>
                <?php endif ?>

                <?php if ($this->certification_status != 2 && $this->activated): ?>
                <div class="flex row space-between align-center">
                        <div><p>You need to get certified before you can grade plots.</p></div>
     	                <div class="flex row space-around align-center">
                                <div class="button" id="d-cert"><a href='/psrsearch/certification'>Get Certified</a></div>
			</div>
        	</div>
                <?php endif ?>

                <?php if ($this->certification_status == 2): ?>
                <?php foreach($this->surveys as $survey): ?>
                <div class="flex row space-between align-center">
                        <div><p>You are ready to grade your next plot in survey [<strong><?= $survey['title']?></strong>].</p></div>
	                <div class="flex row space-around align-center">
        	        	<div class="button" id="d-next"><a href='/psrsearch/plots/grade/<?= $survey['alias']?>'>Grade next available plot</a></div>
        		</div>
        	</div>
                <?php endforeach ?>
	        <?php endif ?>

                <?php endif ?>
        </section>

        <?php if ($this->team_data): ?>
        <section class="flex light column">
                <div class="row space-between">
                        <h2>Team Grading Summary</h2>
                </div>

                <div class="divider"></div>

               <table>
                        <tr>
                                <th scope="col">Team</th>
                                <th align="center"scope="col">Plots</th>
                                <th align="center"scope="col">New Pulsars</th>
                                <th align="center"scope="col">Known Pulsars</th>
                                <th align="center"scope="col">RFI</th>
                                <th align="center"scope="col">Noise</th>
                        </tr>
                        <?php foreach($this->team_data as $team): ?>
                        <tr>
                                <td><a href='/psrsearch/teams/<?=$team['team_id']?>'><?=$team['name']?></a></td>
                                <td align="center"><?=$team['num_plots_reviewed']?></td>
                                <td align="center"><?=$team['num_new']?></td>
                                <td align="center"><?=$team['num_known']?></td>
                                <td align="center"><?=$team['num_rfi']?></td>
                                <td align="center"><?=$team['num_noise']?></td>
                        </tr>
                        <?php endforeach ?>
                </table>

	</section>
        <?php endif ?>

        <?php if ($this->certification_status == 2 && $this->member_activated): ?>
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
                                <td class="l-cell summary-data" align="center"><a href='/psrsearch/activity/plots'><?= $this->num_plots_reviewed ?></a></td>
                                <td class="m-cell summary-data" align="center"><a href='/psrsearch/activity/newpulsars'><?= $this->num_new ?></a></td>
                                <td class="m-cell summary-data" align="center"><a href='/psrsearch/activity/knownpulsars'><?= $this->num_known ?></a></td>
                                <td class="r-cell summary-data" align="center"><a href='/psrsearch/activity/rfi'><?= $this->num_rfi ?></a></td>
                                <td class="r-cell summary-data" align="center"><?= $this->num_noise ?></td>
                        </tr>
                </table>


		<div class="psr-divider"></div>

                <div class="row space-between">
			<div><p><a href='/psrsearch/activity'>See activity details</a></p></div>
                </div>
	</section>
        <?php endif ?>

	</div>
	
</div>

