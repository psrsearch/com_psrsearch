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

		<div class="row">
			<div class="cell left">
				<div class="d-label">Plots Reviewed</div>
				<div class="summary-data"><?= $this->num_plots_reviewed ?></div>
			</div>
			<div class="cell">
				<div class="d-label">Known Pulsars Found</div>
				<div class="summary-data"><?= $this->num_known ?></div>
			</div>
			<div class="cell right">
				<div class="d-label">RFI Found</div>
				<div class="summary-data"><?= $this->num_rfi ?></div>
			</div>
		</div>
	</section>

       <section class="flex light column last">
                <h2>Members</h2>

                <div class="divider"></div>
    
                <div class="column">
                        <div class="row">
                                <div class="header-cell width33"><strong>Name</strong></div>
                                <div class="header-cell width33"><strong>Total</strong></div>
                                <div class="header-cell width33"><strong>Known</strong></div>
                                <div class="header-cell width33"><strong>RFI</strong></div>
                        </div>

                <?php foreach($this->team_summary as $item): ?>

                        <div class="divider"></div>

                        <div class="row">
                                <div class="data-cell width33"><?= $item['firstname'] ?> <?= $item['lastname'] ?></div>
                                <div class="data-cell width33"><?= $item['total'] ?></div>
                                <div class="data-cell width33"><?= $item['known'] ?></div>
                                <div class="data-cell width33"><?= $item['rfi'] ?></div>
                        </div>
    
                <?php endforeach ?>

                </div>
        </section>


</article>

