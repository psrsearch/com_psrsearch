<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<article>

        <h1 class="light">Teams (<?= $this->team_name ?>)</h1>

        <?php Helpers\Html::team_navbar('teacher', 'manage', $this->team_id) ?>

        <section class="flex light column">
                <div class="row space-between">
                        <h2>Rename Team</h2>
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
                        <h2>Members</h2>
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


</article>

