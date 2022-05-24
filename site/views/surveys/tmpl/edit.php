<?php

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('surveys.js');

?>

<style>

fieldset {
    display: block;
    margin-inline-start: 2px;
    margin-inline-end: 2px;
    border: groove 2px ThreeDFace;
    padding-block-start: 0.35em;
    padding-inline-end: 0.75em;
    padding-block-end: 0.625em;
    padding-inline-start: 0.75em;
    min-inline-size: min-content;
}

legend {
    padding-inline-start: 2px; padding-inline-end: 2px;
}

label {
    display: inline;
}

section {
    padding-bottom: 10px;
}

#survey-names {
    padding-bottom: 2em;
}

#experience-fs > div  {
    display: flex;
    justify-content: space-between;
}
#exp_numplots {
    line-height: .75em;
    width: 5em;
}
</style>

<div class="contentpane">
    <div class="content-header">
        <h2>Edit Survey: <u><?=$this->survey['title']?></u></h2>
    </div>

    <div class="contentpaneopen" id="editsurvey">

        <?php if ($this->getError()): ?>
        <p class="error"><?php echo $this->getError() ?></p>
        <?php endif ?>

        <form method="POST">

            <section class="flex light column first last" id="survey-names">

                <div class="column">
                        <div class="flex row">
                            <div class="flex column">
                                <p>Specifiy an alias for this survey. This should be a one word name consisting of lowercase letters and digits only. It is used as a short identifier for the survey and in URLs.</p>
                                <label for="alias">Alias</label>
                                <textarea id="alias" name="alias" rows="1" columns="80"><?= $this->survey['alias'] ?></textarea>

                                <p>Specifiy a title for this survey. The survey tiitle is primary used in page titles, section headers and survey lists.</p>
                                <label for="title">Title</label>
                                <textarea id="title" name="title" rows="1" columns="80"><?= $this->survey['title'] ?></textarea>
                            </div>
                            <div class="flex column">
                                <p>Specifiy a description for this survey. This might be a short paragraph describing this survey. It will appear on the survey dashboard and survey selection pages of this application.</p>
                                <label for="description">Description</label>
                                <textarea id="description" name="description" rows="7" columns="80"><?= $this->survey['description'] ?></textarea>
                            </div>
                        </div>
                </div>
            </section>

            <section class="flex light row  space-around">

                    <fieldset>
                        <legend>Select a permission model</legend>

                        <div>
                            <input type="radio" id="public" name="mode" value="public" <?php if ($this->survey['public']): ?>checked<?php endif ?>>
                            <label for="public">Public Survey</label>
                        </div>

                        <div>
                            <input type="radio" id="private" name="mode" value="private" <?php if (!$this->survey['public']): ?>checked<?php endif ?>>
                            <label for="private">Private Survey</label>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Options</legend>

                        <div>
                            <input type="checkbox" id="hidden" name="hidden" value="1" <?php if ($this->survey['hidden']): ?>checked<?php endif ?>>
                            <label for="hidden">Hidden</label>
                        </div>

                        <div>
                            <input type="checkbox" id="archived" name="archived" value="1" <?php if ($this->survey['archived']): ?>checked<?php endif ?>>
                            <label for="archived">Archived</label>
                        </div>
                        <div>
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
                            <label for="exp_numplots_grants">Grading <textarea id="exp_numplots" name="exp_numplots" columns="5" rows="1"><?= $this->survey['exp_numplots'] ?></textarea> plots grants expertise of</label>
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

            </section>

            <section class="flex row">
                <button type="submit">Submit</button>
            </section>

        </form>
    </div>
</div>

