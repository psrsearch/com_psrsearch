<?php

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('surveys.js');

$this->last_activity_date = 'unkown';
$this->num_plots_reviewed = 0;
$this->num_new = 0;
$this->num_known = 0;
$this->num_rfi = 0;
$this->num_noise = 0;
?>

<div class="contentpane">
        <div class="content-header">
			<h2>Request access to survey: <?= $this->survey['title'] ?></h2>
        </div>
        <div class="contentpaneopen">

                <?php if ($this->myacl && $this->myacl['member']): ?>
		<section class="flex light column first">
                        <div class="row space-between">
                                <h2>Survey</h2>
                        </div>

                        <div class="divider"></div>

                        <p>You are already have access to survey <?= $this->survey['title'] ?>

                        <div class="button"><a href="/psrsearch/surveys/<?= $this->survey['alias']?>">Go to survey dashboard</a></div><div class="button"><a href='/psrsearch/surveys'>Go to survey list</a></div>
	        </section>
                <?php endif ?>

                <?php if ($this->myrequest): ?>
		<section class="flex light column first">
                        <div class="row space-between">
                                <h2>Survey</h2>
                        </div>

                        <div class="divider"></div>

                        <p>You are have an access request pending for survey <?= $this->survey['title'] ?> 

                        <div class="button"><a href='/psrsearch/teams/join?action=cancel'>Cancel Membership Request</a></div><div class="button"><a href='/psrsearch/dashboard'>Go to dashboard</a></div>
	        </section>
                <?php endif ?>


                <?php if (!$this->myrequest && !$this->myacl): ?>
                <section class="flex light column first">
                        <div class="row space-between">
                                <h2>Survey</h2>
                        </div>

                        <div class="divider"></div>

                        <div>

                        <form method="POST" id="survey-request-form">
                                <div class="flex column">
				<div class="flex row nomargin">
				        <label for="survey-request-comment">Reason/Comment</label>
				        <textarea name="comment" id="survey-request-comment"></textarea>
				</div>
                                
				<button id="submit-survey-request">Request Access</button>
                                </div>

                                <?php echo Html::input('token'); ?>
			</form>                
                </section>
                <?php endif ?>
        </div>
</div>

