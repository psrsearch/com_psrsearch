<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('activity'); ?>

<div class="contentpane">
        <div class="content-header">
		<h2>Activity (<?= $this->first_name?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h2>
        	<?php Helpers\Html::activity_navbar('summary', $this->member_id) ?>
        </div>

        <div class="contentpaneopen">


		<section class="flex light column">
			<div class="row space-between">
				<h3>Activity snapshot</h3>
	               		<div>Last activity: <?= $this->last_activity_date ?></div>
	        	</div>

		        <div class="divider"></div>

        		<table>
				<tr>
					<th class="l-cell summary-hdr" scope="col" align="center">Plots Reviewed</th>
					<th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars Found</th>
					<th class="r-cell summary-hdr" scope="col" align="center">RFI Found</th>
				</tr>
				<tr>
	                        	<td class="l-cell summary-data" align="center"><?= $this->num_plots_reviewed ?></td>
	        	                <td class="m-cell summary-data" align="center"><?= $this->num_known ?></td>
        	        	        <td class="r-cell summary-data" align="center"><?= $this->num_rfi ?></td>
				</tr>
			</table>
		</section>

		<section class="flex light column last">
			<div class="row space-between">
				<h3>Latest activity</h3>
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

	</div>
</div>
