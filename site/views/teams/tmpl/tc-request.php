<?php

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('teams.js');

?>

<div class="contentpane">
        <!--<div class="content-header">
			<h2>Create Team</h2>
        </div>-->
        <div class="contentpaneopen">

                <?php if ($this->getError()): ?>
                        <p class="error"><?php echo $this->getError() ?></p>
                <?php endif ?>

		<section class="flex light column" id="tc-request">

                        <div>
                                <p class="error">You do not have permission to create PSRsearch teams</p>
                        </div>
        
                        <div class="flex row">
                                <form method="POST" id="teacher-form" action="/psrsearch/requests">
                                        <div class="flex column space-between">
                                                <div>
                                                        <label for="school-select">Organization Name</label>
                                                        <select required name="sch_id" id="school-select" onChange="selectschool(event)">
                                                                <option value="" disabled selected>--Please choose an option--</option>
                                                                <option value="other">-OTHER-</option>
                                                                <?php foreach ($this->schools as $item): ?>
                                                                        <option value="<?= $item['school_id'] ?>"><?= $item['schoolname'] ?></option>
                                                                <?php endforeach; ?>
                                                        </select>
                                                        <p>Can't find your organization in the list? <a href="#schoolinfo" onClick="return newschool(event)">Add a new organization.</a></p>
                                                </div>      

                                                <div id="schoolinfo" hidden>
                                                        <label for="school-name">Your organization name</label>
                                                        <textarea name="newschool_name" id="school-name" rows="1" cols="40"></textarea>
                                                        <label for="school-address">Your Organization Address</label>
                                                        <textarea name="newschool_address" id="school-address" rows="3" cols="40""></textarea>
                                                </div>

                                                <div>
                                                        <label for="comment">Reason</label>
                                                        <textarea name="comment" id="comment" rows="3" cols="40""></textarea>
                                                </div>
                                
                                        </div>

                                        <div class="flex row space-between">
                                                <div>
                                                        <button id="submit-teacher" name="action" value="submit">Submit</button>
                                                        <button id="cancel-teacher" name="action" value="cancel-form" formnovalidate>Cancel</button>
                                                </div>
                                        </div>

                                        <input type="hidden" name="category" value="role" />
                                        <input type="hidden" name="type" value="team-creator" />
                                        <input type="hidden" name="member_id" value="<?= $this->member_id ?>"" />
                                                                                
                                        <?php echo Html::input('token'); ?>
                                </form>

                                <div>
                                                <p>If you would like the ability to create PSRsearch teams, you may enter your organization informaton below and the 
                                                reason for requesting this role. A PSRsearch administrator may then contact you via email to discuss how you would like
                                                to use the site and then will approve your request if appropriate.</p>
                                        
                                                <p>If you do not see your organization in the list please select 'Other' and enter the requested information about your organization.</p>

                                                <p>Please contact Maura McLaughlin at <a href="mailto:maura.mclaughlin@mail.wvu.edu">maura.mclaughlin@mail.wvu.edu</a> for more information about 
                                                creating and running a team on PSRsearch.</p>
                                </div>
                                
                        </div>
                </section>
        </div>
</div>

