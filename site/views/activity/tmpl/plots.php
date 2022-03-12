<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('activity'); ?>

<div class="contentpane">
        <div class="content-header">
		<h2>Activity (<?= $this->first_name?> <?= $this->last_name ?>)<?php Helpers\Html::member_type_badge($this->member_type);?></h2>
		<?php Helpers\Html::activity_navbar($this->menuitem, $this->member_id) ?>
        </div>

        <div class="contentpaneopen">

	        <section class="flex light column last">
        	        <div class="row space-between">
                	        <h3><?= $this->title ?></h3>
	                </div>

			<div class="divider"></div>

			<table>
				<tr>
					<th class="l-cell" scope="col" >ID</th>
					<th class="m-cell" scope="col" >Graded</th>
					<th class="m-cell" scope="col" >RA</th>
					<th class="m-cell" scope="col" >DEC</th>
					<th class="m-cell" scope="col" >MJD</th>
					<th class="m-cell" scope="col" >Period (ms)</th>
					<th class="m-cell" scope="col" >DM (pc cm3)</th>
					<th class="m-cell" scope="col" >X2</th>
					<th class="m-cell" scope="col" >Profile</th>
					<th class="m-cell" scope="col" >Subints</th>
					<th class="m-cell" scope="col" >Subbands</th>
					<th class="m-cell" scope="col" >DMcurve</th>
					<th class="m-cell" scope="col" >RFI</th>
					<th class="m-cell" scope="col" >Known</th>
					<th class="r-cell" scope="col" >Comment</th>
				</tr>

				<?php $i = 0; foreach($this->plotdata as $item): $i = $i + 1; ?>
				<tr>
					<td><a href="/psrsearch/plots/view/<?= $item[0] ?>"><?= $item[0] ?></a></td>
					<td><?= $item[1] ?></td>
                    			<td><?= $item[2] ?>:<?= $item[3] ?>:<?= $item[4] ?></td>
                    			<td><?= $item[5] ?>:<?= $item[6] ?>:<?= $item[7] ?></td>
					<td><?= $item[8] ?></td>
					<td><?= $item[9] ?></td>
					<td><?= $item[10] ?></td>
					<td><?= $item[11] ?></td>
					<td><?= $item[12] ?></td>
					<td><?= $item[13] ?></td>
					<td><?= $item[14] ?></td>
					<td><?= $item[15] ?></td>
					<td><?= $item[16] ?></td>
					<td><?= $item[17] ?></td>
					<td class="l-cell"><?= $item[18] ?></td>
				</tr>
				<?php endforeach ?>

			</table>
		</section>
	</div>
</div>

