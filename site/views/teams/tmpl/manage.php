<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2 class="light">Team (<?= $this->team_name ?>)</h2>
                <?php Helpers\Html::team_navbar('manage',$this->member_type,$this->team_id) ?>
        </div>
        <div class="contentpaneopen">
	        <section class="flex light column">
        	        <div class="row space-between">
                	        <h3>Rename Team</h3>
	                </div>
        	        <div class="divider"></div>
			<div class='flex row'>
				<div class='flex column'>
					<label for="team-name">New Name</label>
	                               	<textarea required id="team-name" rows="1" cols="60"></textarea>
					<button id='b-rename'>Rename</button>
				</div>
			</div>
		</section>
        	<section class="flex light column last">
                	<div class="row space-between">
                        	<h3>Members</h3>
	                </div>
                	<div class="divider"></div>
                	<table>
                        	<tr>
                                	<th>Name</th>
	                                <th>Email</th>
        	                        <th>Status</th>
                	                <th>Actions</th>
                        	</tr>
                		<?php foreach($this->team_members as $item): ?>
                        	<tr>
                                	<td><?= $item['firstname'] ?> <?= $item['lastname'] ?> </td>
	                                <td><?= $item['email'] ?></td>
        	                        <td><?= $item['stu_status'] ?></td>
                	                <td> Deactivate</td>
                        	</tr>
                		<?php endforeach ?>
                	</table>
	        </section>
	</div>
</div>

