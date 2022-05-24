<?php

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('surveys.js');

?>

<div class="contentpane">
        <div class="content-header">
			<h2>Create Survey</h2>
        </div>
        <div class="contentpaneopen">

                <?php if ($this->getError()): ?>
                        <p class="error"><?php echo $this->getError() ?></p>
                <?php endif ?>

                <?php if ($this->is_survey_manager): ?>
		<section class="flex light column first">
                        <div class="row space-between">
                                <h2>Survey</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="column">
                        <form method="POST">
                                <p>Specifiy an alias for this survey. This would be a one word name consisting of lowercase letters and digits only. It is used as a short identifier for the survey and in the URLs used in this application.</p>
                                <label for="alias">Alias</label>
                                <textarea id="alias" name="alias"></textarea>
                                <p>Specifiy a name for this survey. This might be a more complete name for the survey and may consist of uppper and lowercase letters and digits and spaces. This name is primary used in page titles, section headers and survey lists in this application.</p>
                                <label for="name">Name</label>
                                <textarea id="name" name="name"></textarea>
                                <p>Specifiy a description for this survey. This might be a short paragraph describing this survey. It will appear on the survey dashboard and survey selection pages of this application.</p>
                                <label for="description">Description</label>
                                <textarea id="description" name="description"></textarea>
                                <br>
                                <button type="submit">Submit</button>
                        <form>
                        </div>
                </section>

                <?php else: ?>
		<section class="flex light column">
                        <div class="row space-between">
                                <h2>Survey</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="column">
                        <p>You do not have permission to create a new survey, you must be registered as a survey manager.</p>
                        <p>If you would like to register as a survey manager click <a href="/psrsearch/register/survey_manager">here</a></p>
                        </div>
                </section>
                <?php endif ?>

        </div>
</div>

