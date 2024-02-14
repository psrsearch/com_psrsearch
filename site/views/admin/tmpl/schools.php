<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('admin.js');

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
	<div class="content-header">
		  <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('schools') ?>
	</div>


	<div class="contentpaneopen">

		<section class="flex light column last">
			<div class="row space-between">
				    <h3>Schools</h3>
			</div>

			<div class="divider"></div>

			<table id='school_list' class="admin">
				<thead>
					<tr>
						<th>ID</th>
						<th class="name">Name</th>
						<th>Address</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($this->schools as $item): ?>
					<tr>
						<td><?= $item['school_id'] ?></td>
						<td><a href="/psrsearch/schools/<?= $item['school_id']?>"><?= $item['schoolname'] ?></a></td>
						<td><?= $item['address'] ?></td>
					</tr>
					<?php endforeach ?>
				</tbody>
			</table>
		</section>

	</div>
</div>

