<?php

use \Components\Psrsearch\Helpers;

$this->css();

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('members') ?>
        </div>

        <div class="contentpaneopen">

		<section class="flex light column space-between">
            <div class="row space-between">
                <h3>Profile</h3>
            </div>

            <div class="divider"></div>

			<form method="POST" id="profile">
			<div class="flex column">
				<table>
					<tr>
						<td>Name</td><td><?= $this->member['firstname']?>&nbsp;<?= $this->member['lastname'] ?></td>
					</tr>
					<tr>
						<td>First Name</td><td><?= $this->member['firstname'] ?></td>
					</tr>
					<tr>
						<td>Last Name</td><td><?= $this->member['lastname'] ?></td>
					</tr>
					<tr>
						<td>Email</td><td><?= $this->member['email'] ?></td>
					</tr>
					<tr>
						<td>Member ID</td><td><?= $this->member['member_id'] ?></td>
					</tr>
					<tr>
						<td>User ID</td><td><?= $this->user_id ?></td>
					</tr>
				</table>

				<fieldset>
                        <legend>Roles</legend>

                        <div>
                            <input type="checkbox" id="admin-role" name="admin-role" <?php if (in_array('admin', $this->roles)): ?>checked<?php endif ?>>
                            <label for="admin-role">Admin</label>
                        </div>
                        <div>
                            <input type="checkbox" id="psc-certified-role" name="psc-certified-role" <?php if (in_array('psc-certified', $this->roles)): ?>checked<?php endif ?>>
                            <label for="psc-certified-role">PSC Certified</label>
                        </div>
                        <div>
                            <input type="checkbox" id="team-createor-role" name="team-creator-role" <?php if (in_array('team-creator', $this->roles)): ?>checked<?php endif ?>>
                            <label for="team-creator-role">Team Creator</label>
                        </div>
                        <div>
                            <input type="checkbox" id="survey-creator-role" name="survey-creator-role" <?php if (in_array('survey-creator', $this->roles)): ?>checked<?php endif ?>>
                            <label for="survey-creator-role">Survey Creator</label>
                        </div>
                        <div>
                            <input type="checkbox" id="member-role" name="member-role" <?php if (in_array('member', $this->roles)): ?>checked<?php endif ?>>
                            <label for="member-role">Member</label>
                        </div>
                        <div>
                            <input type="checkbox" id="astronomer-role" name="astronomer-role" <?php if (in_array('astronomer', $this->roles)): ?>checked<?php endif ?>>
                            <label for="astronomer-role">Astronomer</label>
                        </div>
                </fieldset>

				<button>Submit</button>
			</div>
            <?php echo Html::input('token'); ?>
			<form>
		</section>

		<?php if ($this->surveys): ?>
        <section class="flex light column">
                <div class="row space-between">
                        <h2>Surveys</h2>
                </div>

                <div class="divider"></div>

               <table>
                        <tr>
                                <th scope="col"></th>
                                <th align="center"scope="col">Profile</th>
                                <th align="center"scope="col">Role</th>
                                <th align="center"scope="col">Experience</th>
                                <th align="center"scope="col">Plots</th>
                                <th align="center"scope="col">New Pulsars</th>
                                <th align="center"scope="col">Known Pulsars</th>
                                <th align="center"scope="col">Maybe</th>
                                <th align="center"scope="col">RFI</th>
                                <th align="center"scope="col">Noise</th>
                        </tr>
                        <?php foreach($this->surveys as $survey): ?>
						<?php if ($survey['member'] || $survey['manager'] || $survey['owner']): ?>
                        <tr>
                                <td><a href='/psrsearch/surveys/<?=$survey['survey_id']?>'><?=$survey['title']?> (<?=$survey['survey_id']?>)</a></td>
								<td align="center"><a href='/psrsearch/surveys/<?=$survey['survey_id']?>/<?=$this->member['member_id']?>'><?= $this->member['firstname']?>&nbsp;<?= $this->member['lastname'] ?> (<?=$this->member['member_id']?>)</a></td>
                                <td class="nowrap" align="center">
                                        <?php if ($survey['member']) { Helpers\Html::role_badge('survey_member'); } ?>
                                        <?php if ($survey['manager']) { Helpers\Html::role_badge('survey_manager'); } ?>
                                        <?php if ($survey['owner']) { Helpers\Html::role_badge('survey_owner'); } ?>
                                </td>
                                <td align="center"><?php Helpers\Html::survey_experience($survey['experience']); ?></td>
                                <td align="center"><a href="/psrsearch/surveys/<?=$survey['survey_id']?>/<?=$this->member['member_id']?>/plots/all"><?=$survey['num_plots_reviewed']?></a></td>
                                <td align="center"><a href="/psrsearch/surveys/<?=$survey['survey_id']?>/<?=$this->member['member_id']?>/plots/newpulsars"><?=$survey['num_new']?></a></td>
                                <td align="center"><a href="/psrsearch/surveys/<?=$survey['survey_id']?>/<?=$this->member['member_id']?>/plots/knownpulsars"><?=$survey['num_known']?></a></td>
                                <td align="center"><a href="/psrsearch/surveys/<?=$survey['survey_id']?>/<?=$this->member['member_id']?>/plots/maybe"><?=$survey['num_maybe']?></a></td>
                                <td align="center"><a href="/psrsearch/surveys/<?=$survey['survey_id']?>/<?=$this->member['member_id']?>/plots/rfi"><?=$survey['num_rfi']?></a></td>
                                <td align="center"><a href="/psrsearch/surveys/<?=$survey['survey_id']?>/<?=$this->member['member_id']?>/plots/noise"><?=$survey['num_noise']?></a></td>
                        </tr>
						<?php endif ?>
                        <?php endforeach ?>
                </table>

		</section>
        <?php endif ?>

		<?php if ($this->teams): ?>
        <section class="flex light column">
                <div class="row space-between">
                        <h2>Teams</h2>
                </div>

                <div class="divider"></div>

               <table>
                        <tr>
                                <th scope="col"></th>
                                <th align="center"scope="col">Profile</th>
                                <th align="center"scope="col">Role</th>
                                <th align="center"scope="col">Plots</th>
                                <th align="center"scope="col">New Pulsars</th>
                                <th align="center"scope="col">Known Pulsars</th>
                                <th align="center"scope="col">Maybe</th>
                                <th align="center"scope="col">RFI</th>
                                <th align="center"scope="col">Noise</th>
                        </tr>
                        <?php foreach($this->teams as $team): ?>
						<?php if ($team['member'] || $team['mentor'] || $team['leader']): ?>
                        <tr>
                                <td><a href='/psrsearch/teams/<?=$team['team_id']?>'><?=$team['team_name']?> (<?=$team['team_id']?>)</a></td>
                                <td align="center"><a href='/psrsearch/teams/<?=$team['team_id']?>/<?=$this->member['member_id']?>'><?= $this->member['firstname']?>&nbsp;<?= $this->member['lastname'] ?> (<?=$this->member['member_id']?>)</a></td>
                                <td class="nowrap" align="center">
                                        <?php if ($team['member']) { Helpers\Html::member_type_badge('student'); } ?>
                                        <?php if ($team['leader']) { Helpers\Html::member_type_badge('teacher'); } ?>
                                </td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/<?=$this->member['member_id']?>/plots/all"><?=$team['num_plots_reviewed']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/<?=$this->member['member_id']?>/plots/newpulsars"><?=$team['num_new']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/<?=$this->member['member_id']?>/plots/knownpulsars"><?=$team['num_known']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/<?=$this->member['member_id']?>/plots/maybe"><?=$team['num_maybe']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/<?=$this->member['member_id']?>/plots/rfi"><?=$team['num_rfi']?></a></td>
                                <td align="center"><a href="/psrsearch/teams/<?=$team['team_id']?>/<?=$this->member['member_id']?>/plots/noise"><?=$team['num_noise']?></a></td>
                        </tr>
						<?php endif ?>
                        <?php endforeach ?>
                </table>

		</section>
        <?php endif ?>


    </div>
</div>

