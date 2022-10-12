<?php

use \Components\Psrsearch\Helpers;

$this->css();

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('members') ?>
        </div>

        <div class="contentpaneopen">

		<section class="flex light column space-between">
            <div class="row space-between">
                <h3>Profile</h3>
            </div>

            <div class="divider"></div>

			<form method="POST" id="profile">
			<div class="flex column">
				<table>
					<tr>
						<td>Name</td><td><?= $this->member['firstname']?>&nbsp;<?= $this->member['lastname'] ?></td>
					</tr>
					<tr>
						<td>First Name</td><td><?= $this->member['firstname'] ?></td>
					</tr>
					<tr>
						<td>Last Name</td><td><?= $this->member['lastname'] ?></td>
					</tr>
					<tr>
						<td>Email</td><td><?= $this->member['email'] ?></td>
					</tr>
				</table>

				<fieldset>
                        <legend>Roles</legend>

                        <div>
                            <input type="checkbox" id="admin-role" name="admin-role" <?php if (in_array('admin', $this->roles)): ?>checked<?php endif ?>>
                            <label for="admin-role">Admin</label>
                        </div>
                        <div>
                            <input type="checkbox" id="psc-certified-role" name="psc-certified-role" <?php if (in_array('psc-certified', $this->roles)): ?>checked<?php endif ?>>
                            <label for="psc-certified-role">PSC Certified</label>
                        </div>
                        <div>
                            <input type="checkbox" id="team-createor-role" name="team-creator-role" <?php if (in_array('team-creator', $this->roles)): ?>checked<?php endif ?>>
                            <label for="team-creator-role">Team Creator</label>
                        </div>
                        <div>
                            <input type="checkbox" id="survey-creator-role" name="survey-creator-role" <?php if (in_array('survey-creator', $this->roles)): ?>checked<?php endif ?>>
                            <label for="survey-creator-role">Survey Creator</label>
                        </div>
                        <div>
                            <input type="checkbox" id="member-role" name="member-role" <?php if (in_array('member', $this->roles)): ?>checked<?php endif ?>>
                            <label for="member-role">Member</label>
                        </div>
                        <div>
                            <input type="checkbox" id="astronomer-role" name="astronomer-role" <?php if (in_array('astronomer', $this->roles)): ?>checked<?php endif ?>>
                            <label for="astronomer-role">Astronomer</label>
                        </div>
                </fieldset>

				<button>Submit</button>
			</div>
            <?php echo Html::input('token'); ?>
			<form>
		</section>

	</div>
</div>

