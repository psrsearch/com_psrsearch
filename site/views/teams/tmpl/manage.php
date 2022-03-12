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
	        <section class="flex light column first">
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
                        	<h3>Inactivated Members</h3>
	                </div>
                	<div class="divider"></div>
			<form method="POST">
                	<table>
                        	<tr>
                                	<th>Name</th>
	                                <th>Email</th>
        	                        <th>Certification Level</th>
                	                <th>Actions</th>
                        	</tr> 
                		<?php foreach($this->team_members as $item): 
					if ($item['activated'])
					{
						continue;
					}
				?>
                        	<tr>
                                	<td><?= $item['firstname'] ?> <?= $item['lastname'] ?> </td>
	                                <td><?= $item['email'] ?></td>
        	                        <td><?= $item['stu_status'] ?></td>
                	                <td><button name="activate" value="<?= $item['member_id'] ?>">Activate</button></td>
                        	</tr>
                		<?php endforeach ?>
                	</table>
			</form>
	        </section>
        	<section class="flex light column last">
                	<div class="row space-between">
                        	<h3>Activated Members</h3>
	                </div>
                	<div class="divider"></div>
			<form method="POST">
                	<table>
                        	<tr>
                                	<th>Name</th>
	                                <th>Email</th>
        	                        <th>Certification Level</th>
                	                <th>Actions</th>
                        	</tr> 
                		<?php foreach($this->team_members as $item): 
					if (!$item['activated'])
					{
						continue;
					}
				?>
                        	<tr>
                                	<td><a href="/psrsearch/activity/<?= $item['member_id'] ?>"><?= $item['firstname'] ?> <?= $item['lastname'] ?></a></td>
	                                <td><?= $item['email'] ?></td>
        	                        <td><?= $item['stu_status'] ?></td>
                	                <td><button name="inactivate" value="<?= $item['member_id'] ?>">Inactivate</button></td>
                        	</tr>
                		<?php endforeach ?>
                	</table>
			</form>
	        </section>
	</div>
</div>

