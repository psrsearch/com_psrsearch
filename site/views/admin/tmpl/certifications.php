<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('admin.js');

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('certifications') ?>
        </div>


        <div class="contentpaneopen">

		<section class="flex light column last">
			<?php Helpers\Html::cert_admin_navbar('progress') ?>
			<div class="row space-between">
				<h3>Member progress</h3>
			</div>

			<div class="divider"></div>

			<table id="certification_list" class="admin">
				<thead>
					<tr>
						<th class="name">Name</th>
						<th>Level</th>
						<th>1-score</th>
						<th>1-count</th>
						<th>2-score</th>
						<th>2-count</th>
						<th>3-score</th>
						<th>3-count</th>
						<th>4-score</th>
						<th>4-count</th>
						<th>5-score</th>
						<th>5-count</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($this->summaries as $item): ?>
					<tr>
						<td><?= $item['firstname'] ?> <?= $item['lastname'] ?></td>
						<td><?= $item['max_cert_id'] ?></td>
						<td><?= $item['cert1_score'] ?></td>
						<td><?= $item['cert1_count'] ?></td>
						<td><?= $item['cert2_score'] ?></td>
						<td><?= $item['cert2_count'] ?></td>
						<td><?= $item['cert3_score'] ?></td>
						<td><?= $item['cert3_count'] ?></td>
						<td><?= $item['cert4_score'] ?></td>
						<td><?= $item['cert4_count'] ?></td>
						<td><?= $item['cert5_score'] ?></td>
						<td><?= $item['cert5_count'] ?></td>
					</tr>
					<?php endforeach ?>
				</tbody>
			</table>

		</section>

	</div>
</div>

