<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery-confirm.css');
$this->js()->js('schools.js')->js('jquery-confirm.js');

?>

<?php Helpers\Html::psrsearch_navbar('schools'); ?>

<div class="contentpane">

	<header id="content-header">
		<h2>School: <u><?= $this->school['schoolname']?></u></h2>
    </header>


	<div class="contentpaneopen">

		<?php if ($this->getError()): ?>
		<section class="flex light column">
			<div class="flex column">
				<p class="error"><?php echo $this->getError(); ?></p>
			</div>
		</section>
		<?php endif ?>

		<section class="flex light column">
			<table>
				<tr>
				    <td>School Address</td>
                    <td><?= $this->school['address']?></td>
				</tr>
			</table>
		</section>


		

		<section class="flex light column last">
			<div class="row space-between">
				<h3>Teams</h3>
			</div>
	                <div class="divider"></div>
			<table>
				<tr>
               		<th scope="col"></th>
				</tr>

				<?php foreach($this->teams as $team): ?>
                <tr>
					<td>
                        <a href="/psrsearch/teams/<?=$team['team_id']?>">
                            <?= $team['team_name'] ?> 
                        </a>
                    </td>
	            </tr>
				<?php endforeach ?>

			</table>
	    </section>

	</div>
</div>
