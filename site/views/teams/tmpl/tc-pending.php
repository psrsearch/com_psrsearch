<?php

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('teams.js');
?>

<div class="contentpane">
        <div class="contentpaneopen">

                <?php if ($this->getError()): ?>
                <p class="error"><?php echo $this->getError() ?></p>
                <?php endif ?>

		<section class="flex light column" id="tc-request">

                        <div>
                                <p class="error">Your request for permission to create PSRsearch teams is being reviewed.</p>
                        </div>
        
                        <div class="flex row">
                                <form method="POST" id="teacher-form" action="/psrsearch/requests/<?= $this->pending_tc_requests[0]['id']?>">
                                        <div class="flex column space-between">
                                                <fieldset>
                                                        <legend>Team Creator Role Request</legend>
                                                        <table>
                                                                <tr><td>Name</td><td><?= $this->pending_tc_requests[0]['firstname'] ?> <?= $this->pending_tc_requests[0]['lastname'] ?></td></tr>
                                                                <tr><td>Request</td><td>team-creator (role)</td></tr>
                                                                <tr><td>Comment</td><td><?= $this->pending_tc_requests[0]['comment'] ?></td></tr>
                                                                <tr><td>Created</td><td><?= $this->pending_tc_requests[0]['created'] ?></td></tr>
                                                                <tr><td>Modified</td><td><?= $this->pending_tc_requests[0]['modified'] ?></td></tr>
                                                                <tr><td>Status</td><td><?= $this->pending_tc_requests[0]['action'] ? $this->pending_tc_requests[0]['action'] : 'pending' ?></td></tr>
                                                        </table>
                                                </fieldset>                              
                                        </div>

                                        <div class="flex row space-between">
                                                <div>
                                                        <button id="submit-teacher" name="action" value="cancel-form">OK</button>
                                                        <button id="cancel-teacher" name="action" value="cancel">Cancel Request</button>
                                                </div>
                                        </div>
                                        <input type="hidden" name="return" value=<?= base64_encode('/psrsearch/teams') ?>>
                                        <?php echo Html::input('token'); ?>
                                </form>

                                <div>
                                        <p>Your request for permission to create PSRsearch teams is being reviewed. A PSRsearch administrator may contact you via email to discuss how you would like
                                        to use the site if you are new to the project.
                                
                                        <p>Please contact Maura McLaughlin at <a href="mailto:maura.mclaughlin@mail.wvu.edu">maura.mclaughlin@mail.wvu.edu</a> for more information about 
                                        creating and running teams on PSRsearch.</p>
                                </div>                              
                        </div>
                </section>
        </div>
</div>

