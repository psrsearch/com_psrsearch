<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('teams') ?>
        </div>


        <div class="contentpaneopen">

		<section class="flex light column last">
			<div class="row space-between">
				<h3>Teams</h3>
			</div>

			<div class="divider"></div>

	               <table>
        	                <tr>
                	                <th scope="col">Team</th>
                        	        <th scope="col"><?= $this->week_name ?></th>
                                	<th scope="col"><?= $this->month_name ?></th>
	                                <th scope="col">Total</th>
        	                </tr>

                	        <?php foreach($this->teamdata as $item): ?>
                        	<tr>
                                	<td><?= $item['team'] ?></td>
	                                <td><?= $item['week'] ?></td>
        	                        <td><?= $item['month'] ?></td>
                	                <td><?= $item['total'] ?></td>
                       		</tr>
                        	<?php endforeach ?>
			</table>

		</section>

	</div>
</div>

