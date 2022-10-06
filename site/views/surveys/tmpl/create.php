<?php

$this->css();
$this->js('surveys.js');

$this->survey = array();
$this->survey['alias'] = '';
$this->survey['title'] = '';
$this->survey['description'] = '';
$this->survey['public'] = 1;
$this->survey['archived'] = 0;
$this->survey['hidden'] = 0;
$this->survey['cert_required'] = 1;
$this->survey['exp_default'] = 1;
$this->survey['exp_cert_grants'] = 2;
$this->survey['exp_numplots'] = 1000;
$this->survey['exp_numplots_grants'] = 3;
$this->survey['exp_teamleader_grants'] = 3;
$this->survey['exp_periodicity'] = 3;
$this->survey['exp_singlepulse'] = 3;
$this->survey['exp_expertview'] = 5;

?>

<div class="contentpane">

        <header id="content-header">
     	<h2>Create Survey</h2>

		<div id="content-header-extra">
        		<p>
	        		<a class="icon-add add btn" href="/psrsearch/surveys">My Surveys</a>
			</p>
		</div>
	</header>

        <div class="contentpaneopen">

                <?php if ($this->getError()): ?>
                        <p class="error"><?php echo $this->getError() ?></p>
                <?php endif ?>

                <?php if ($this->pending_sc_requests): ?>
		<section class="flex light column">
                        <div class="row space-between">
                                <h2>Request Pending</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="column">
                        <p>You do not have permission to create a new survey and already have a request to create surveys pending.</p><p>Please contact Maura McLaughlin at <a href="mailto:maura.mclaughlin@mail.wvu.edu">maura.mclaughlin@mail.wvu.edu</a> if you have any questions.</p>
                        </div>
                </section>

		<section class="flex light column">
                        <div class="row space-between">
                                <h2>Request</h2>
                        </div>

                        <div class="divider"></div>

                        <form method="POST" id="req-create-survey">

                                <div class="flex column">
                                        <div class="flex row nomargin">
                                                <div>Would you like to cancel your request for permission to create surveys?</div>
                                        </div>
                                        
                                        <div class="flex row nomargin">
                                                <div id="aph"></div>
                                                <button type="submit" name="action" value="cancel-request" id="submit">Yes</button>
                                                <button type="submit" name="action" value="cancel" id="cancel" formnovalidate>No</button>
                                        </div>
                                </div>

                                <?php echo Html::input('token'); ?>
			</form>                
                </section>

                <?php elseif (!$this->survey_creator && !$this->admin): ?>
		<section class="flex light column">
                        <div class="row space-between">
                                <h2>PSRsearch Surveys</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="column">
                        <p>You do not have permission to create a new survey. Please contact Maura McLaughlin at <a href="mailto:maura.mclaughlin@mail.wvu.edu">maura.mclaughlin@mail.wvu.edu</a>
                        to discuss what you would like to do. Then complete your request here for your account to be granted permission to create a survey.</p>
                        </div>
                </section>

                <?php else: ?>

                <section class="light">
                        <form method="POST">
                                <div class="row">
                                        <fieldset id="surveyinfo">
                                                <legend>Survey Information</legend>

                                                <div class="column">
                                                        <div class="column">
                                                                <p>
                                                                Secifiy an alias for this survey. This should be a one word name consisting of lowercase letters and digits only. It is used as a short identifier for the survey and in URLs.
                                                                </p>
                                                        </div>

                                                        <div class="column">
                                                                <label for="alias">Alias</label>
                                                                <textarea id="alias" name="alias" rows="1" columns="80"><?= $this->survey['alias'] ?></textarea>
                                                        </div>

                                                        <div class="column">
                                                                <p>
                                                                Specifiy a title for this survey. The survey tiitle is primary used in page titles, section headers and survey lists.
                                                                </p>
                                                        </div>

                                                        <div class="column">
                                                                <label for="title">Title</label>
                                                                <textarea id="title" name="title" rows="1" columns="80"><?= $this->survey['title'] ?></textarea>
                                                        </div>

                                                        <div class="column">
                                                                <p>
                                                                Specifiy a description for this survey. This might be a short paragraph describing this survey. It will appear on the survey dashboard and survey selection pages of this application.
                                                                </p>
                                                        </div>

                                                        <div class="column">
                                                                <label for="description">Description</label>
                                                                <textarea id="description" name="description" rows="7" columns="80"><?= $this->survey['description'] ?></textarea>
                                                        </div>
                                                </div>
                                        </fieldset>

                                        <div class="column">

                                                <fieldset>
                                                        <legend>Select a permission model</legend>

                                                        <div class="row">
                                                                <input type="radio" id="public" name="mode" value="public" <?php if ($this->survey['public']): ?>checked<?php endif ?>>
                                                                <label for="public">Public Survey</label>
                                                        </div>

                                                        <div class="row">
                                                                <input type="radio" id="private" name="mode" value="private" <?php if (!$this->survey['public']): ?>checked<?php endif ?>>
                                                                <label for="private">Private Survey</label>
                                                        </div>
                                                </fieldset>

                                                <fieldset>
                                                        <legend>Options</legend>

                                                        <div class="row">
                                                                <input type="checkbox" id="hidden" name="hidden" value="1" <?php if ($this->survey['hidden']): ?>checked<?php endif ?>>
                                                                <label for="hidden">Hidden</label>
                                                        </div>

                                                        <div class="row">
                                                                <input type="checkbox" id="archived" name="archived" value="1" <?php if ($this->survey['archived']): ?>checked<?php endif ?>>
                                                                <label for="archived">Archived</label>
                                                        </div>

                                                        <div class="row">
                                                                <input type="checkbox" id="cert_required" name="cert_required" value="1" <?php if ($this->survey['cert_required']): ?>checked<?php endif ?>>
                                                                <label for="cert_required">PSC Certification Required</label>
                                                        </div>
                                                </fieldset>

                                                <fieldset id="experience-fs">
                                                        <legend>Expertise</legend>

                                                        <div>
                                                                <label for="exp_default">Default member expertise</label>
                                                                <select name="exp_default" id="exp_default">
                                                                <option value="0" <?php if ($this->survey['exp_default'] == 0): ?>selected<?php endif ?>>None</option>
                                                                <option value="1" <?php if ($this->survey['exp_default'] == 1): ?>selected<?php endif ?>>Novice</option>
                                                                <option value="2" <?php if ($this->survey['exp_default'] == 2): ?>selected<?php endif ?>>Advanced Beginner</option>
                                                                <option value="3" <?php if ($this->survey['exp_default'] == 3): ?>selected<?php endif ?>>Competent</option>
                                                                <option value="4" <?php if ($this->survey['exp_default'] == 4): ?>selected<?php endif ?>>Proficient</option>
                                                                <option value="5" <?php if ($this->survey['exp_default'] == 5): ?>selected<?php endif ?>>Expert</option>
                                                                </select>
                                                        </div>

                                                        <div>
                                                                <label for="exp_cert_grants">PSC Certification grants expertise of</label>
                                                                <select name="exp_cert_grants" id="exp_cert_grants">
                                                                <option value="0" <?php if ($this->survey['exp_cert_grants'] == 0): ?>selected<?php endif ?>>None</option>
                                                                <option value="1" <?php if ($this->survey['exp_cert_grants'] == 1): ?>selected<?php endif ?>>Novice</option>
                                                                <option value="2" <?php if ($this->survey['exp_cert_grants'] == 2): ?>selected<?php endif ?>>Advanced Beginner</option>
                                                                <option value="3" <?php if ($this->survey['exp_cert_grants'] == 3): ?>selected<?php endif ?>>Competent</option>
                                                                <option value="4" <?php if ($this->survey['exp_cert_grants'] == 4): ?>selected<?php endif ?>>Proficient</option>
                                                                <option value="5" <?php if ($this->survey['exp_cert_grants'] == 5): ?>selected<?php endif ?>>Expert</option>
                                                                </select>
                                                        </div>

                                                        <div>
                                                                <label class="no-wrap" for="exp_numplots_grants">Grading <textarea id="exp_numplots" name="exp_numplots" columns="5" rows="1"><?= $this->survey['exp_numplots'] ?></textarea> plots grants expertise of</label>
                                                                <select name="exp_numplots_grants" id="exp_numplots_grants">
                                                                <option value="0" <?php if ($this->survey['exp_numplots_grants'] == 0): ?>selected<?php endif ?>>None</option>
                                                                <option value="1" <?php if ($this->survey['exp_numplots_grants'] == 1): ?>selected<?php endif ?>>Novice</option>
                                                                <option value="2" <?php if ($this->survey['exp_numplots_grants'] == 2): ?>selected<?php endif ?>>Advanced Beginner</option>
                                                                <option value="3" <?php if ($this->survey['exp_numplots_grants'] == 3): ?>selected<?php endif ?>>Competent</option>
                                                                <option value="4" <?php if ($this->survey['exp_numplots_grants'] == 4): ?>selected<?php endif ?>>Proficient</option>
                                                                <option value="5" <?php if ($this->survey['exp_numplots_grants'] == 5): ?>selected<?php endif ?>>Expert</option>
                                                                </select>
                                                        </div>

                                                        <div>
                                                                <label for="exp_teamleader_grants">Team leader can grant expertise level up to</label>
                                                                <select name="exp_teamleader_grants" id="exp_teamleader_grants">
                                                                <option value="0" <?php if ($this->survey['exp_teamleader_grants'] == 0): ?>selected<?php endif ?>>None</option>
                                                                <option value="1" <?php if ($this->survey['exp_teamleader_grants'] == 1): ?>selected<?php endif ?>>Novice</option>
                                                                <option value="2" <?php if ($this->survey['exp_teamleader_grants'] == 2): ?>selected<?php endif ?>>Advanced Beginner</option>
                                                                <option value="3" <?php if ($this->survey['exp_teamleader_grants'] == 3): ?>selected<?php endif ?>>Competent</option>
                                                                <option value="4" <?php if ($this->survey['exp_teamleader_grants'] == 4): ?>selected<?php endif ?>>Proficient</option>
                                                                <option value="5" <?php if ($this->survey['exp_teamleader_grants'] == 5): ?>selected<?php endif ?>>Expert</option>
                                                                </select>
                                                        </div>

                                                        <div>
                                                                <label for="exp_periodicity">Periodicity plots requires expertise level of</label>
                                                                <select name="exp_periodicity" id="exp_periodicity">
                                                                <option value="0" <?php if ($this->survey['exp_periodicity'] == 0): ?>selected<?php endif ?>>None</option>
                                                                <option value="1" <?php if ($this->survey['exp_periodicity'] == 1): ?>selected<?php endif ?>>Novice</option>
                                                                <option value="2" <?php if ($this->survey['exp_periodicity'] == 2): ?>selected<?php endif ?>>Advanced Beginner</option>
                                                                <option value="3" <?php if ($this->survey['exp_periodicity'] == 3): ?>selected<?php endif ?>>Competent</option>
                                                                <option value="4" <?php if ($this->survey['exp_periodicity'] == 4): ?>selected<?php endif ?>>Proficient</option>
                                                                <option value="5" <?php if ($this->survey['exp_periodicity'] == 5): ?>selected<?php endif ?>>Expert</option>
                                                                </select>
                                                        </div>

                                                        <div>
                                                                <label for="exp_singlepulse">Single pulse plots requires expertise level of</label>
                                                                <select name="exp_singlepulse" id="exp_singlepulse">
                                                                <option value="0" <?php if ($this->survey['exp_singlepulse'] == 0): ?>selected<?php endif ?>>None</option>
                                                                <option value="1" <?php if ($this->survey['exp_singlepulse'] == 1): ?>selected<?php endif ?>>Novice</option>
                                                                <option value="2" <?php if ($this->survey['exp_singlepulse'] == 2): ?>selected<?php endif ?>>Advanced Beginner</option>
                                                                <option value="3" <?php if ($this->survey['exp_singlepulse'] == 3): ?>selected<?php endif ?>>Competent</option>
                                                                <option value="4" <?php if ($this->survey['exp_singlepulse'] == 4): ?>selected<?php endif ?>>Proficient</option>
                                                                <option value="5" <?php if ($this->survey['exp_singlepulse'] == 5): ?>selected<?php endif ?>>Expert</option>
                                                                </select>
                                                        </div>

                                                        <div>
                                                                <label for="exp_expertview">Expert grading view requires expertise level of</label>
                                                                <select name="exp_expertview" id="exp_expertview">
                                                                <option value="0" <?php if ($this->survey['exp_expertview'] == 0): ?>selected<?php endif ?>>None</option>
                                                                <option value="1" <?php if ($this->survey['exp_expertview'] == 1): ?>selected<?php endif ?>>Novice</option>
                                                                <option value="2" <?php if ($this->survey['exp_expertview'] == 2): ?>selected<?php endif ?>>Advanced Beginner</option>
                                                                <option value="3" <?php if ($this->survey['exp_expertview'] == 3): ?>selected<?php endif ?>>Competent</option>
                                                                <option value="4" <?php if ($this->survey['exp_expertview'] == 4): ?>selected<?php endif ?>>Proficient</option>
                                                                <option value="5" <?php if ($this->survey['exp_expertview'] == 5): ?>selected<?php endif ?>>Expert</option>
                                                                </select>
                                                        </div>
                                                </fieldset>
                                        </div>
                                </div>

                                <div class="row" id="buttons">
                                        <button name="action" value="create">Submit</button>
                                        <button name="action" value="cancel" formnovalidate>Cancel</button>
				</div>

                                <?php echo Html::input('token'); ?>
                        </form>
                </section>
                <?php endif ?>
        </div>
</div>

