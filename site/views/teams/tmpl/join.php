<?php

use \Components\Psrsearch\Helpers;

$this->css();
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('jquery-confirm.js')->js('teams.js');

$this->myteam_memberships = array();
$this->myteam_requests = array();

foreach($this->myteams_acl as $team)
{
        if ($team['member_req'] || $team['mentor_req'] || $team['leader_req'])
        {
                $this->myteam_requests[$team['team_id']] = $team;
        }
        else
        {
                $this->myteam_memberships[$team['team_id']] = $team;
        }
}

?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<div class="contentpane">

        <header id="content-header">

                <?php if ($this->team_id): ?>
                <h2>Join team: <u><?= $this->team_acl[$this->team_id]['team_name'] ?></u></h2>
                <?php else: ?>
                <h2>Join a team</h2>
                <?php endif ?>

		<div id="content-header-extra">
                        <p>
                                <?php if ($this->team_id): ?>
                                <a class="icon-add add btn" title="View Team" href="/psrsearch/teams/<?= $this->team_id ?>">View Team</a>
                                <?php else:?>
                                <a class="icon-add add btn" title="My Teams" href="/psrsearch/teams/myteams">My Teams</a>
                                <?php endif ?>
                        </p>
		</div>

	</header>

        <div class="contentpaneopen">

        <section class="flex light column">
                        <div class="row space-between">
                                <h2>PSRsearch Teams</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="flex column">

                                <p>All users must join a team before they can start analyzing candidate data to ensure that all users have been appropriately
                                trained and are supported. PSRsearch is used both in high school/undergraduate 
                                research and by researchers. The team structure supports both types of users.</p>

                                <?php if (!$this->team_id): ?>
                                <p>Your teacher, team leader, or PSRsearch sponsor should be able to provide instructions on which organization and team you should select. 
                                If there are any questions you can contact Maura McLaughlin at <a href="mailto:maura.mclaughlin@mail.wvu.edu">maura.mclaughlin@mail.wvu.edu</a>.
                                The team leader will need to approve your request to join before your membership will be active.</p>
                                <?php endif ?>

                                <p>You may be a pulsar candidate searcher for only one team. However you may request to be a leader or mentor for additional 
                                teams. Please discuss with the team leader before making the request to join these roles. They will have to approve
                                the request before you will be granted the requested roles for that team.</p>

                                <?php if (!$this->team_id): ?>
                                <p>If you would like to create your own team (for research or a group project), click <a href="/psrsearch/teams/create">CREATE TEAM</a>
                                to create your team which will then get approved by the site administrator.</p>
                                <?php endif ?>

                        </div>
	        </section>

                <?php if ($this->myteam_memberships): ?>
                <section class="flex light column">
                        <div class="row space-between">
                                <h2>Your Team Memberships</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="flex column">
                                <table id="myteams">
                                        <thead>
                                                <tr>
                                                        <th>Team Name</th>
                                                        <th>Organization</th>
                                                        <th>Team Role</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <?php foreach($this->myteam_memberships as $t): ?>
                                                <tr>
                                                        <td><a href="/psrsearch/teams/<?=$t['team_id']?>"><?= $t['team_name'] ?></a></td>
                                                        <td><?= $t['schoolname'] ?></td>
                                                        <td>
                                                                <?php if ($t['mentor']) { echo ' mentor '; } ?>
                                                                <?php if ($t['member']) { echo ' member '; } ?>
                                                                <?php if ($t['leader']) { echo ' leader '; } ?>
                                                        </td>
                                                </tr>
                                                <?php endforeach ?>
                                        </tbody>
                                </table>
                                <p>If you would like to leave a team click on the team dashboard link above where you will be given an
                                option to leave your team.</p>
                        </div>
                </section>
                <?php endif ?>

                <?php if ($this->myteam_requests): ?>
                <section class="flex light column">
                        <div class="row space-between">
                                <h2>Your Pending Membership Requests</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="flex column">

                                <table id="myrequests">
                                        <thead>
                                                <tr>
                                                        <th>Team Name</th>
                                                        <th>School Name</th>
                                                        <th>Team Role</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <?php foreach($this->myteam_requests as $r): ?>
                                                <tr>
                                                        <td><a href="/psrsearch/teams/<?=$r['team_id']?>"><?= $r['team_name'] ?></a></td>
                                                        <td><?= $r['schoolname'] ?></td>
                                                        <td><?= $r['member_req'] ? 'member' : ''?><?= $r['mentor_req'] ? 'mentor' : ''?><?= $r['leader_req'] ? 'leader' : ''?></td>
                                                </tr>
                                                <?php endforeach ?>
                                        </tbody>
                                </table>

                                <p>If you would like to cancel a membership request click on the team dashboard link above where you will be given an
                                option to cancel your pending request.</p>
                        </div>
                </section>
                <?php endif ?>


                <section class="flex light column">
                        <div class="row space-between">
                                <h2>Join Team</h2>
                        </div>

                        <div class="divider"></div>

                        <form method="POST" action="/psrsearch/requests" id="join-team">

                                <div class="flex column">

                                        <?php if (!$this->team_id): ?>
                                        <div class="flex row nomargin">
                                                <label for="school-select-student">Organization Name</label>
                                                <select required name="sch_id" id="school-select-student" oninput="student_input(event)">
                                                        <option value="" selected>--Please choose an option--</option>
                                                        <?php foreach ($this->schools as $item): ?>
                                                        <option value="<?= $item['school_id'] ?>"><?= $item['schoolname'] ?></option>
                                                        <?php endforeach; ?>
                                                </select>
                                                <input type="hidden" name="return" value=<?= base64_encode("/psrsearch/teams/") ?>>
                                        </div>

                                        <div class="flex row nomargin">
                                                <p id="noteams" hidden><strong>This organization has not created any teams.</strong></p>
                                        </div>

                                        <div class="flex row nomargin s-teams" id="teams">
                                                <label for="school-team">Team</label>
                                                <select required disabled name="team_id" id="school-team" oninput="student_input(event)">
                                                        <option value="" disabled selected>--Please choose an option--</option>
                                                </select>
                                        </div>
                                        <?php endif ?>

                                        <?php if ($this->team_id): ?>
                                        <div class="flex column nomargin" id="teams" data-team_id="<?= $this->team_id?>" data-teams='<?php echo json_encode($this->team_acl)?>'>
                                                <div class="row nomargin" id="team">
                                                        <div class="label">Team</div>
                                                        <div class="value"><?= $this->team_acl[$this->team_id]['team_name'] ?></div>
                                                 </div>
                                                 <input type="hidden" name="team_id" value="<?=$this->team_id?>">
                                                 <input type="hidden" name="return" value=<?= base64_encode("/psrsearch/teams/" . $this->team_id) ?>>
                                        </div>
                                        <?php endif ?>

                                        <div class="flex column nomargin">
                                                <div id="role-requested">
                                                        <p>You already have a membership request pending for this team</p>
                                                </div>
                                                <div class="row nomargin" id="roles">
                                                        <div class="label">Role</div>
                                                        <div id="role-radio">
                                                                <div id="role-member">
                                                                        <input type="radio" name="role" value="member" required>
                                                                        <label for="role-member">Member (Analyze pulsar candidate data)</label>
                                                                </div>
                                                                <div id="role-teacher">
                                                                        <input type="radio" name="role" value="leader" required>
                                                                        <label for="role-teacher">Team Leader (Help lead this team)</label>
                                                                </div>
                                                                <div id="role-mentor">
                                                                        <input type="radio" name="role" value="mentor" required>
                                                                        <label for="role-mentor">Mentor (Help team members)</label>
                                                                </div>
                                                        </div>
                                                </div>
                                        </div>

                                        <div class="flex row nomargin" id="reason">
                                                <label for="team-request-comment">Reason/Comment</label>
                                                <textarea name="comment" id="team-request-comment" cols="40" rows="4"></textarea>
                                        </div>
                                        
                                        <div class="flex row nomargin">
                                                <div id="ph"></div>
                                                <button type="submit" name="submit" value="submit" id="submit">Join</button>
                                                <button type="submit" name="submit" value="cancel" id="cancel" formnovalidate>Cancel</button>
                                        </div>
                                </div>
                                <input type="hidden" name="category" value="team">
                                <?php echo Html::input('token'); ?>
			</form>                
                </section>

        </div>
</div>

