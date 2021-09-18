<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>

<article>

        <h1 class="light">Team (<?= $this->team_name ?>)</h1>

	<?php Helpers\Html::team_navbar('overview','') ?>

	<section class="flex light column">
		<div class="row space-between">
			<h2>Activity snapshot</h2>
			<div>Last activity: Today</div>
		</div>

		<div class="divider"></div>

		<table>
			<tr>
				<th scope="col">Plots Reviewed</th>
				<th scope="col">Known Pulsars Found</th>
				<th scope="col">RFI Found</th>
			</tr>
			<tr>
				<td class="summary-data"><?= $this->num_plots_reviewed ?></td>
				<td class="summary-data"><?= $this->num_known ?></td>
				<td class="summary-data"><?= $this->num_rfi ?></td>
			</tr>
		</table>
	</section>

	<section class="flex light column last">
		<div class="row space-between">
			<h2>Members</h2>
		</div>

                <div class="divider"></div>
    
		<table>
			<tr>
                        	<th scope="col">Name</th>
                        	<th scope="col">Total</th>
                        	<th scope="col">Known</th>
                        	<th scope="col">RFI</th>
			</tr>

			<?php foreach($this->team_summary as $item): ?>
                        <tr>
                                <td><?= $item['firstname'] ?> <?= $item['lastname'] ?></td>
                                <td><?= $item['total'] ?></td>
                                <td><?= $item['known'] ?></td>
                                <td><?= $item['rfi'] ?></td>
                        </tr>
			<?php endforeach ?>

		</table>
        </section>

</article>

