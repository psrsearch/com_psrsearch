<?php

use \Components\Psrsearch\Helpers;

$this->css();
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('jquery-confirm.js')->js('teams.js');

?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<div class="contentpane">

        <header id="content-header">
                <h2>Team: <u><?= $this->team['team_name']?></u></h2>

		<div id="content-header-extra">
                        <p>
                                <?php if ($this->team): ?>
                                <a class="icon-add add btn" title="View Team" href="/psrsearch/teams/<?= $this->team['team_id'] ?>">View Team</a>
                                <?php else:?>
                                <a class="icon-add add btn" title="My Teams" href="/psrsearch/teams/myteams">My Teams</a>
                                <?php endif ?>
                                <a class="icon-add add btn" title="Manage Members" href="/psrsearch/teams/<?= $this->team['team_id'] ?>/manage" >Manage Members</a>
                        </p>
		</div>

	</header>

        <div class="contentpaneopen">

        <section class="flex light column">
                <div class="row space-between">
                        <h2>PSRsearch Survey Team Memberships</h2>
                </div>

                <div class="divider"></div>

                <?php if ( count($this->surveys_teams) == 0 ): ?>
                        <p> Team [<?= $this->team['team_name'] ?>] is not a member of any surveyy. </p>
                <?php else: ?>
                <table id='survey_list'>
                        <tr>
                                <th scope="col" align="left">Survey</th>
                                <th scope="col" align="left">Name</th>
                                <th scope="col" align="left">Description</th>
                                <th scope="col" align="left">Action</th>
                        </tr>
                        <?php foreach($this->surveys_teams as $item): ?>
                        <tr>
                                <td><a href="/psrsearch/surveys/<?=$item['survey_alias']?>"><?=$item['survey_alias']?></a></td>
                                <td><a href="/psrsearch/surveys/<?=$item['survey_alias']?>"><?=$item['title']?></a></td>
                                <td><a href="/psrsearch/surveys/<?=$item['survey_alias']?>"><?=$item['survey_description']?></a></td>
                                <td>
                                        <form method="POST">
                                                <button name="action" value="leave">Leave</button>
                                                <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                                <?php echo Html::input('token'); ?>
                                        </form>
                                </td>
                        </tr>
                        <?php endforeach ?>

                </table>
                <?php endif ?>
        </section>

        <section class="flex light column">

<div class="row space-between">
        <h3>Survey Team Requests</h3>
</div>

<?php if ($this->surveys_teams_requests): ?>
<table class="admin">

        <thead>
                <th>Survey</th>
                <th>Team</th>
                <th>Comment</th>
                <th>Created</th>
                <th>Created By</th>
                <th>Modified</th>
                <th>Modified By</th>
                <th>Do</th>
        </thead>

        <?php foreach($this->surveys_teams_requests as $request): ?>
                <?php if ($request['state'] == 1): ?>
                        <tr>
                                <td><?= $request['title']?> (<?= $request['target_id']?>)</td>
                                <td><?= $request['name']?> (<?=$request['member_id']?>)</td>
                                <td><?= $request['comment'] ?></td>
                                <td><?= $request['created'] ?></td>
                                <td><?= $request['created_by'] ?></td>
                                <td><?= $request['modified'] ?></td>
                                <td><?= $request['modified_by'] ?></td>
                                <td>
                                        <form method="POST" action="/psrsearch/requests/<?= $request['id']?>">
                                                <button name="action" value="cancel">Cancel</button>
                                                <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                                <?php echo Html::input('token'); ?>
                                        </form>
                                </td>
                        </tr>
                <?php endif ?>
        <?php endforeach ?>

</table>
<?php else: ?>
<div class="column"><p>There are no pending requests.</p></div>
<?php endif ?>

</section>

        <section class="flex light column">
                        <div class="row space-between">
                                <h2>Request to join Survey</h2>
                        </div>

                        <div class="divider"></div>

                        <form method="POST" action="/psrsearch/requests" id="join-survey">

                                <div class="flex column">

                                        <div class="flex row nomargin s-teams" id="teams">
                                                <label for="survey">Survey</label>
                                                <select required name="survey_id" id="survey"">
                                                        <option value="" selected>--Please choose an option--</option>
                                                        <?php foreach($this->surveys as $item): ?>
                                                                <?php if ($item['member'] == 0 && $item['request'] == 0): ?>
                                                                        <option value="<?= $item['survey_id'] ?>"><?=$item['alias']?></option>
                                                                <?php endif ?>
                                                        <?php endforeach ?>
                                                </select>
                                        </div>

                                        <div class="flex row nomargin" id="reason">
                                                <label for="survey-request-comment">Reason/Comment</label>
                                                <textarea name="comment" id="survey-request-comment" cols="40" rows="4"></textarea>
                                        </div>
                                        
                                        <div class="flex row nomargin">
                                                <div id="ph"></div>
                                                <button type="submit" name="submit" value="submit" id="submit">Join</button>
                                                <button type="submit" name="submit" value="cancel-form" id="cancel" formnovalidate>Cancel</button>
                                        </div>
                                </div>
                                <input type="hidden" name="team_id" value="<?=$this->team['team_id']?>">
                                <input type="hidden" name="category" value="survey">
                                <input type="hidden" name="type" value="team_member">
                                <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                <?php echo Html::input('token'); ?>
			</form>                
                </section>
        </div>
</div>

