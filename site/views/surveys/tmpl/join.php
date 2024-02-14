<?php

use \Components\Psrsearch\Helpers;

$this->css();
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('jquery-confirm.js')->js('surveys.js');

$this->mysurvey_memberships = array();
$this->mysurvey_requests = array();

foreach($this->mysurveys_acl as $survey)
{
        if ($survey['member_req'] || $survey['manager_req'] || $survey['owner_req'])
        {
                $this->mysurvey_requests[$survey['survey_id']] = $survey;
        }
        else
        {
                $this->mysurvey_memberships[$survey['survey_id']] = $survey;
        }
}

?>

<?php Helpers\Html::psrsearch_navbar('surveys'); ?>

<div class="contentpane">

        <header id="content-header">

                <?php if ($this->survey_id): ?>
                <h2>Join surrvey: <u><?= $this->survey_acl[$this->survey_id]['alias'] ?></u></h2>
                <?php else: ?>
                <h2>Join a survey</h2>
                <?php endif ?>

		<div id="content-header-extra">
                        <p>
                                <?php if ($this->survey_id): ?>
                                <a class="icon-add add btn" title="View Survey" href="/psrsearch/surveys/<?= $this->survey_id ?>">View Survey</a>
                                <?php else:?>
                                <a class="icon-add add btn" title="My Surveys" href="/psrsearch/surveys/">My Surveys</a>
                                <?php endif ?>
                                <a class="icon-add add btn" href="/psrsearch/surveys/browse"><span>Browse All Surveys</span></a>
				<a class="icon-add add btn" href="/psrsearch/surveys/?task=create"><span>Create New Survey</span></a>

                        </p>
		</div>

	</header>

        <div class="contentpaneopen">

        <section class="flex light column">
                        <div class="row space-between">
                                <h2>PSRsearch Surveys</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="flex column">

                                <p>All users must join a survey before they can start analyzing candidate data to ensure that all users have been appropriately
                                trained and are supported. PSRsearch is used both in high school/undergraduate 
                                research and by researchers. The survey structure supports both types of users.</p>

                                <?php if (!$this->survey_id): ?>
                                <p>Your teacher, team leader, or PSRsearch sponsor should be able to provide instructions on which survey(s) you should select. 
                                If there are any questions you can contact Maura McLaughlin at <a href="mailto:maura.mclaughlin@mail.wvu.edu">maura.mclaughlin@mail.wvu.edu</a>.
                                The survey owner or a survey manager will need to approve your request to join before your membership will be active.</p>
                                <?php endif ?>

                                <p>You can be a member of multiple surveys.</p>

                                <?php if (!$this->survey_id): ?>
                                <p>If you would like to create your own survey, click <a href="/psrsearch/surveys/create">CREATE SURVEY</a>
                                to create your survey which will then get approved by the site administrator and will help import data.</p>
                                <?php endif ?>

                        </div>
	        </section>

                <?php if ($this->mysurvey_memberships): ?>
                <section class="flex light column">
                        <div class="row space-between">
                                <h2>Your Survey Memberships</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="flex column">
                                <table id="myteams">
                                        <thead>
                                                <tr>
                                                        <th>Survey Name</th>
                                                        <th>Survey Alias</th>
                                                        <th>Survey Role</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <?php foreach($this->mysurvey_memberships as $s): ?>
                                                <tr>
                                                        <td><a href="/psrsearch/surveys/<?=$s['survey_id']?>"><?= $s['title'] ?></a></td>
                                                        <td><?= $s['alias'] ?></td>
                                                        <td>
                                                                <?php if ($s['owner']) { echo ' owner '; } ?>
                                                                <?php if ($s['manager']) { echo ' manager '; } ?>
                                                                <?php if ($s['member']) { echo ' member '; } ?>
                                                        </td>
                                                </tr>
                                                <?php endforeach ?>
                                        </tbody>
                                </table>
                                <p>If you would like to leave a survey click on the survey dashboard link above where you will be given an
                                option to leave your survey.</p>
                        </div>
                </section>
                <?php endif ?>

                <?php if ($this->mysurvey_requests): ?>
                <section class="flex light column">
                        <div class="row space-between">
                                <h2>Your Pending Survey Membership Requests</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="flex column">

                                <table id="myrequests">
                                        <thead>
                                                <tr>
                                                        <th>Survey Title</th>
                                                        <th>Survey Alias</th>
                                                        <th>Survey Role</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <?php foreach($this->mysurvey_requests as $r): ?>
                                                <tr>
                                                        <td><a href="/psrsearch/surveys/<?=$r['survey_id']?>"><?= $r['title'] ?></a></td>
                                                        <td><?= $r['alias'] ?></td>
                                                        <td><?= $r['member_req'] ? 'member' : ''?><?= $r['manager_req'] ? 'manager' : ''?><?= $r['owner_req'] ? 'owner' : ''?></td>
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
                                <h2>Join Survey</h2>
                        </div>

                        <div class="divider"></div>

                        <form method="POST" id="join-team">

                                <div class="flex column">

                                        <?php if (!$this->survey_id): ?>
                                        <div class="flex row nomargin s-surveys" id="surveys" data-survey_id="<?= $this->survey_id?>" data-surveys='<?php echo json_encode($this->mysurveys_acl)?>'>
                                                <label for="survey">Survey</label>
                                                <select required name="survey_id" id="survey" oninput="survey_input(event)">
                                                        <option value="" disabled selected>--Please choose an option--</option>
                                                        <?php foreach($this->surveys as $survey): ?>
                                                                <option value=<?=$survey['survey_id']?>><?=$survey['title']?></option>
                                                        <?php endforeach ?>
                                                </select>
                                        </div>
                                        <?php endif ?>

                                        <?php if ($this->survey_id): ?>
                                        <div class="flex column nomargin" id="surveys" data-survey_id="<?= $this->survey_id?>" data-surveys='<?php echo json_encode($this->survey_acl)?>'>
                                                <div class="row nomargin" id="survey">
                                                        <div class="label">Survey</div>
                                                        <div class="value"><?= $this->survey_acl[$this->survey_id]['alias'] ?></div>
                                                 </div>
                                        </div>
                                        <?php endif ?>

                                        <div class="flex column nomargin">
                                                <div id="role-requested">
                                                        <p>You already have a membership request pending for this survey</p>
                                                </div>
                                                <div class="row nomargin" id="roles">
                                                        <div class="label">Role</div>
                                                        <div id="role-radio">
                                                                <div id="role-member">
                                                                        <input type="radio" name="role" value="member" required>
                                                                        <label for="role-member">Member (Analyze pulsar candidate data)</label>
                                                                </div>
                                                                <div id="role-teacher">
                                                                        <input type="radio" name="role" value="manager" required>
                                                                        <label for="role-teacher">Survey Manager (Help manage this survey)</label>
                                                                </div>
                                                                <div id="role-mentor">
                                                                        <input type="radio" name="role" value="owner" required>
                                                                        <label for="role-mentor">Survey Owner (Take ownership of this survey)</label>
                                                                </div>
                                                        </div>
                                                </div>
                                        </div>

                                        <div class="flex row nomargin" id="reason">
                                                <label for="survey-request-comment">Reason/Comment</label>
                                                <textarea name="comment" id="survey-request-comment" cols="40" rows="4"></textarea>
                                        </div>
                                        
                                        <div class="flex row nomargin">
                                                <div id="ph"></div>
                                                <button type="submit" name="action" value="submit" id="submit">Join</button>
                                                <button type="submit" name="action" value="cancel" id="cancel" formnovalidate>Cancel</button>
                                        </div>
                                </div>

                                <?php echo Html::input('token'); ?>
			</form>                
                </section>

        </div>
</div>

