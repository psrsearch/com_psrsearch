<?php

use \Components\Psrsearch\Helpers;

$this->css();

?>

<div class="contentpane">
    <div class="contentpaneopen">
        <form method="POST" id="profile">
            <section class="flex light column space-between first">

               <fieldset>
                    <legend>Survey Member Profile [<?= $this->member['id'] ?>]</legend>
                    <table>
                        <tr>
                            <td>Survey</td><td><?= $this->survey['title'] ?> (<?= $this->survey['alias'] ?>) [<?= $this->survey['survey_id'] ?>]</td>
                            <td>Created</td> <td><?= $this->member['created'] ?></td>
                            <td>By</td><td><?= $this->member['created_by_name'] ?> [<?= $this->member['created_by'] ?>] </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Name</td><td><?= $this->member['firstname']?>&nbsp;<?= $this->member['lastname'] ?> [<?= $this->member['member_id'] ?>]</td>
                            <td>Modified</td> <td><?= $this->member['modified'] ?></td>
                            <td>By</td><td><?= $this->member['modified_by_name'] ?> [<?= $this->member['modified_by'] ?>] </td>
                            <td></td>
                        <tr>
                            <td>Email</td><td><?= $this->member['email'] ?></td>
                        </tr>
                    </table>
                </fieldset>

				<fieldset>
                        <legend>Roles</legend>

                        <div>
                            <input type="checkbox" id="member-role" name="member" value="1" <?php if ($this->member['member']): ?>checked<?php endif ?>>
                            <label for="member">Member</label>
                        </div>
                        <div>
                            <input type="checkbox" id="manager-role" name="manager" value="1" <?php if ($this->member['manager']): ?>checked<?php endif ?>>
                            <label for="manager">Manager</label>
                        </div>
                </fieldset>

                <fieldset>
                    <legend>Experience</legend>
                    <label for="experience">Experience Level</label>
                    <select name="experience" id="experience">
                        <option value="0" <?php if ($this->member['experience'] == 0): ?>selected<?php endif ?>>None</option>
                        <option value="1" <?php if ($this->member['experience'] == 1): ?>selected<?php endif ?>>Novice</option>
                        <option value="2" <?php if ($this->member['experience'] == 2): ?>selected<?php endif ?>>Advanced Beginner</option>
                        <option value="3" <?php if ($this->member['experience'] == 3): ?>selected<?php endif ?>>Competent</option>
                        <option value="4" <?php if ($this->member['experience'] == 4): ?>selected<?php endif ?>>Proficient</option>
                        <option value="5" <?php if ($this->member['experience'] == 5): ?>selected<?php endif ?>>Expert</option>
                    </select>
                </fieldset>

	    	</section>

		    <section class="flex dark first">
                <div class="flex row nomargin">
                    <div id="ph"></div>
                    <button type="submit" name="action" value="submit" id="submit">Submit</button>
                    <button type="submit" name="action" value="cancel" id="cancel" formnovalidate>Cancel</button>
                </div>
            </section>

        <form>
	</div>
</div>

