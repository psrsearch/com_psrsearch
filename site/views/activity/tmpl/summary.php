<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('activity'); ?>

<div class="contentpane">


	<header id="content-header">
		<h2>Activity Summary: <u><?= $this->first_name?> <?= $this->last_name ?></u></h2>

		<div id="content-header-extra">
        	<p>
	        	<a class="icon-add add btn" href="/psrsearch/activity/<?= $this->member_id?>/all">Detailed Activity</a>
			</p>
		</div>
	</header>

        <div class="contentpaneopen">


		<section class="flex light column">
			<div class="row space-between">
				<h3>Activity snapshot</h3>
	               		<div>Last activity: <?= $this->last_activity_date ?></div>
	        	</div>

		        <div class="divider"></div>

        		<table>
				<tr>
					<th class="l-cell summary-hdr" scope="col" align="center">Plots Graded</th>
					<th class="m-cell summary-hdr" scope="col" align="center">Noise</th>
					<th class="r-cell summary-hdr" scope="col" align="center">RFI</th>
					<th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars</th>
					<th class="m-cell summary-hdr" scope="col" align="center">New Pulsars</th>
				</tr>
				<tr>
	                        	<td class="l-cell summary-data" align="center"><a href="/psrsearch/activity/all/<?= $this->member_id ?>"><?= $this->num_plots_reviewed ?></a></td>
	        	                <td class="m-cell summary-data" align="center"><a href="/psrsearch/activity/noise/<?= $this->member_id ?>"><?= $this->num_noise ?></a></td>
        	        	        <td class="r-cell summary-data" align="center"><a href="/psrsearch/activity/rfi/<?= $this->member_id ?>"><?= $this->num_rfi ?></a></td>
	        	                <td class="m-cell summary-data" align="center"><a href="/psrsearch/activity/knownpulsars/<?= $this->member_id ?>"><?= $this->num_known ?></a></td>
	        	                <td class="m-cell summary-data" align="center"><a href="/psrsearch/activity/newpulsars/<?= $this->member_id ?>"><?= $this->num_new ?></a></td>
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
