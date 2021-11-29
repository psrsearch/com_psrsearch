<?php

use \Components\Psrsearch\Helpers;

$this->css();
$this->js('teams');

/*
        team_name    Team name member belongs to
        school_name  School name team_name belongs to
        activated    Is member account activated (only active if accepted by a team leader)

        We could be a member of a team.
        "You are already a member of the team   Organization/Team"
        <Return to Team Page><Return to Dashboard>

        We could be a member of a team but not activated.
        "You are already have a team membership request pending with Organization/Team"
        <Cancel Request> <Return to Dashboard>

        We could be unassigned
        "Select an Organization and Team to join"
*/
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<div class="contentpane">
        <div class="content-header">
			<h2>Join a team (<?= $this->first_name ?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h2>
        </div>
        <div class="contentpaneopen">

                <?php if ($this->team_name != "" && $this->member_activated): ?>
		<section class="flex light column first">
                        <div class="row space-between">
                                <h2>Teams</h2>
                        </div>

                        <div class="divider"></div>

                        <p>You are already a member of team: <?= $this->school_name ?>/<?= $this->team_name ?></p>

                        <div class="button"><a href='/psrsearch/dashboard'>Go to dashboard</a></div><div class="button"><a href='/psrsearch/teams'>Go to team</a></div>
	        </section>
                <?php endif ?>

                <?php if ($this->team_name != "" && !$this->member_activated): ?>
		<section class="flex light column first">
                        <div class="row space-between">
                                <h2>Teams</h2>
                        </div>

                        <div class="divider"></div>

                        <p>You are have a team membership request pending with <?= $this->school_name ?>/<?= $this->team_name ?></p>

                        <div class="button"><a href='/psrsearch/teams/join?action=cancel'>Cancel Membership Request</a></div><div class="button"><a href='/psrsearch/dashboard'>Go to dashboard</a></div>
	        </section>
                <?php endif ?>


                <?php if ($this->team_name == ''): ?>
                <section class="flex light column first">
                        <div class="row space-between">
                                <h2>Teams</h2>
                        </div>

                        <div class="divider"></div>

                        <form method="POST" id="student-form">
                                <div class="flex column">
				<div class="flex row nomargin">
				        <label for="school-select-student">Organization Name</label>
				        <select required name="sch_id" id="school-select-student" oninput="student_input(event)">
					        <option value="" selected>--Please choose an option--</option>
					        <?php foreach ($this->schools as $item): ?>
				                <option value="<?= $item['school_id'] ?>"><?= $item['schoolname'] ?></option>
				                <?php endforeach; ?>
					</select>
				</div>
				<div class="flex row nomargin">
					<p id="noteams" hidden><strong>This organization has not created any teams. Please contact your sponsor/teacher.</strong></p>
				</div>
				<div class="flex row nomargin" id='teams'>
					<label for="school-team">Team</label>
					<select required disabled name="team_id" id="school-team" oninput="student_input(event)">
						<option value="" disabled selected>--Please choose an option--</option>
					</select>
				</div>
                                
				<button id="submit-student" name="member_type" value="student" hidden>Join Team</button>
                                </div>
			</form>                
                </section>
                <?php endif ?>
        </div>
</div>

