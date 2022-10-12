<?php

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('surveys.js');

?>

<div class="contentpane">
    <div class="content-header">
        <h2>Edit Survey: <u><?=$this->survey['title']?></u></h2>
    </div>

    <div class="contentpaneopen" id="editsurvey">

        <?php if ($this->getError()): ?>
        <p class="error"><?php echo $this->getError() ?></p>
        <?php endif ?>

        <form method="POST" id="survey">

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
                        <legend>Discoverability</legend>

                        <div>
                            <input type="radio" id="public" name="discoverability" value="0" <?php if ($this->survey['discoverability'] == 0): ?>checked<?php endif ?>>
                            <label for="public">Public Survey</label>
                        </div>

                        <div>
                            <input type="radio" id="private" name="discoverability" value="1" <?php if ($this->survey['discoverability'] == 1): ?>checked<?php endif ?>>
                            <label for="private">Private Survey</label>
                        </div>
                    </fieldset>

                    <fieldset>
                        <legend>Join Policy</legend>

                        <div>
                            <input type="radio" id="public" name="join_policy" value="0" <?php if ($this->survey['join_policy'] == 0): ?>checked<?php endif ?>>
                            <label for="public">Open</label>
                        </div>
                        <div>
                            <input type="radio" id="public" name="join_policy" value="1" <?php if ($this->survey['join_policy'] == 1): ?>checked<?php endif ?>>
                            <label for="public">Restricted</label>
                        </div>
                        <div>
                            <input type="radio" id="public" name="join_policy" value="2" <?php if ($this->survey['join_policy'] == 2): ?>checked<?php endif ?>>
                            <label for="public">Invite Only</label>
                        </div>
                        <div>
                            <input type="radio" id="public" name="join_policy" value="3" <?php if ($this->survey['join_policy'] == 3): ?>checked<?php endif ?>>
                            <label for="public">Closed</label>
                        </div>

                    </fieldset>

                    <fieldset>
                        <legend>Options</legend>
                        <div class="flex column">
                        <div>
                            <input type="checkbox" id="cert_required" name="cert_required" value="1" <?php if ($this->survey['cert_required']): ?>checked<?php endif ?>>
                            <label for="cert_required">PSC Certification Required</label>
                        </div>
                        <div class="flex column">
                            <label for="grade_nmembers">Number of member grades to complete plot</label>
                            <textarea id="grade_nmembers" name="grade_nmembers" rows="1" columns="80"><?= $this->survey['grade_nmembers'] ?></textarea>
                        </div>

                        <div class="flex column">
                            <label for="grade_nteams">Number of teams needed to complete grading of plot</label>
                            <textarea id="grade_nteams" name="grade_nteams" rows="1" columns="80"><?= $this->survey['grade_nteams'] ?></textarea>
                        </div>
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

            <?php echo Html::input('token'); ?>
        </form>
    </div>
</div>

