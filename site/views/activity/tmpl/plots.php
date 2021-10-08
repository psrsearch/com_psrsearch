<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('activity'); ?>

<div class="contentpane">
	<div class="content-header">
		<h2>Activity (<?= $this->first_name?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h2>
		<?php Helpers\Html::activity_navbar('plots', $this->member_id) ?>
	</div>

	<div class="contentpaneopen">

        	<section class="flex light column">
                	<div class="row space-between">
                        	<h3>Plots Grading</h3>
	                        <div>Last activity: <?= $this->last_activity_date ?></div>
        	        </div>

	        	<div class="divider"></div>

			<table>
				<tr>
					<th class="l-cell summary-hdr" scope="col" align="center">Completed Plot Reviews</th>
                        	        <th class="r-cell summary-hdr" scope="col" align="center">Pending Plot Reviews</th>
	                        </tr>
        	                <tr>
                	                <td class="l-cell summary-data" align="center"><?= $this->num_plots_reviewed ?></td>
                        	        <td class="r-cell summary-data" align="center"><?= $this->num_plots_pending ?></td>
	                        </tr>
        	        </table>
	        </section>

		<section class="flex light column last">
			<div class="row space-between">
				<h3>FFT Plots</h3>
			</div>

			<div class="divider"></div>

			<table>
				<tr>
					<th scope="col">ID</th>
					<th scope="col">Graded</th>
					<th scope="col">MJD</th>
					<th scope="col">RA</th>
					<th scope="col">DEC</th>
					<th scope="col">Period (ms)</th>
					<th scope="col">DM (pc cm3)</th>
					<th scope="col">X2</th>
                	        </tr>

				<?php $i = 0; foreach($this->plotdata as $item): $i = $i + 1;?>

				<tr>
					<td><a href='/psrsearch/plots/view/<?= $item[0] ?>'><?= $i ?></a></td>
					<td><?= $item[1] ?></td>
					<td><?= $item[2] ?></td>
					<td><?= $item[3] ?>h<?= $item[4] ?>m<?= $item[5] ?>s</td>
					<td><?= $item[6] ?>d<?= $item[7] ?>m<?= $item[8] ?>s</td>
					<td><?= $item[9] ?></td>
					<td><?= $item[10] ?></td>
					<td><?= $item[11] ?></td>
				</tr>

				<?php endforeach ?>
	        	</table>

		</section>
	</div>
</div>

