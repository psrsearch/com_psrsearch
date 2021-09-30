<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<article>

	<div class="flex row light nomargin">
                <h1>Teams</h1>
        </div>

        <section class="flex light column last">
                <div class="row space-between">
                        <h2>My Teams</h2>
                </div>

                <div class="divider"></div>

		<table>
                        <tr>
				<th scope="col">Team ID</th>
				<th scope="col">Team Name</th>
			</tr>
		<?php foreach($this->teams as $item): ?>
                        <tr>
				<td><a href="/psrsearch/teams/<?= $item['team_id'] ?>"><?= $item['team_id'] ?></a></td>
				<td><a href="/psrsearch/teams/<?= $item['team_id'] ?>"><?= $item['team_name'] ?></a></td>
			</tr>
			</a>
		<?php endforeach ?>
		</table>
	</section>
</articale>

