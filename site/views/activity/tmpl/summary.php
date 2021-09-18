<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('activity'); ?>

<article>

        <h1 class="light">Activity (<?= $this->member_type ?>)</h1>

        <?php Helpers\Html::activity_navbar('summary', $this->member_type, $this->member_type_id) ?>

	<section class="flex light column">
		<div class="row space-between">
			<h2>Activity snapshot</h2>
	                <div>Last activity: <?= $this->last_activity_date ?></div>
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
			<h2>Latest activity</h2>
		</div>

		<div class="divider"></div>

		<table>
			<tr>
				<th scope="col">DATE</th>
				<th scope="col">LOGIN TIME</th>
				<th scope="col">DURATION</th>
			</tr>

			<?php foreach($this->activitydata as $item): ?>

			<tr>
				<td><?= $item[0] ?></td>
	                	<td><?= $item[1] ?></td>
	        	        <td><?= $item[2] ?></td>
			</tr>

			<?php endforeach ?>
		</table>

	</section>

</article>

