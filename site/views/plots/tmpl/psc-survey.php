<?php
use \Components\Psrsearch\Models;

$this->css();
$this->js();
?>

<div class="contentpane">
	<header id="content-header">
		<h2><?=ucfirst($this->mode)?> Survey Plot (Automatic) Selections</h2>
	</header>

	<div class="contentpaneopen">
		<section class="flex light column first">

            <?php if ($this->tranche->eot()): ?>
			<div class="flex column">
                <p>You are at the end of your PSC survey [<b><?=$this->survey_alias?></b>] plot selections. This set consists of <?=$this->tranche->count()?> plots and was started on <?=$this->tranche->created?></p>
                <p>The plot autoselector for survey [<b><?=$this->survey_alias?></b>] was unable to find additional suitable plots for you to grade.</p>
                <p>You may: </p>
                <div class="flex row">
                    <div class="button sr" id="gradefirst"><a href="/psrsearch/plots/<?=$this->mode?>/psc-survey/<?=$this->survey_alias?>/first"><?=ucfirst($this->mode)?> First Plot</a></div>
                    <div class="button sr" id="gradelast"><a href="/psrsearch/plots/<?=$this->mode?>/psc-survey/<?=$this->survey_alias?>/last"><?=ucfirst($this->mode)?> Last Plot</a></div>
                    <div class="button sr" id="newsearch"><a href="/psrsearch/surveys/<?=$this->survey_alias?>">Go to survey</a></div>
                </div>
            </div>
            <?php elseif ($this->tranche->bot()): ?>
			<div class="flex column">
                <p>You are at the start of your PSC survey [<b><?=$this->survey_alias?></b>] plot selections. This set consists of <?=$this->tranche->count()?> plots and was made on <?=$this->tranche->created?></p>
                <p>You may: </p>
                <div class="flex row">
                    <div class="button sr" id="gradefirst"><a href="/psrsearch/plots/<?=$this->mode?>/psc-survey/<?=$this->survey_id?>/first"><?=ucfirst($this->mode)?> First Plot</a></div>
                    <div class="button sr" id="gradelast"><a href="/psrsearch/plots/<?=$this->mode?>/psc-survey/<?=$this->survey_id?>/last"><?=ucfirst($this->mode)?> Last Plot</a></div>
                </div>
            </div>
            <?php endif; ?>

            <?php if (empty($this->action) || $this->action == "none"): ?>
			<div class="flex column">
                <p>You are at the start of your PSC survey [<b><?=$this->survey_alias?></b>] plot selections. This set consists of <?=$this->tranche->count()?> plots and was made on <?=$this->tranche->created?></p>
                <p>
                <p>You may: </p>
                <div class="flex row">
                    <div class="button sr" id="gradefirst"><a href="/psrsearch/plots/<?=$this->mode?>/search/first"><?=ucfirst($this->mode)?> First Plot</a></div>
                    <div class="button sr" id="gradelast"><a href="/psrsearch/plots/<?=$this->mode?>/search/last"><?=ucfirst($this->mode)?> Last Plot</a></div>
                    <div class="button sr" id="newsearch"><a href="/psrsearch/search">Start New Search</a></div>
                </div>
            </div>
            <?php endif; ?>

		</section>
    </div>
</div>
