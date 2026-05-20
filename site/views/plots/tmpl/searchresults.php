<?php
use \Components\Psrsearch\Models;

$this->css();
$this->js();
?>

<div class="contentpane">
	<header id="content-header">
		<h2><?=ucfirst($this->mode)?> Search Results</h2>
	</header>

	<div class="contentpaneopen">
		<section class="flex light column first">

            <?php if ($this->tranche->eot()): ?>
            <div class="flex column">
                <p>You are at the end of the current search result set.  This set consists of <?=$this->tranche->count()?> plots and was made on <?=$this->tranche->created?></p>
                <p>You may: </p>
                <div class="flex row">
                    <div class="button sr" id="gradefirst"><a href="/psrsearch/plots/<?=$this->mode?>/search/first"><?=ucfirst($this->mode)?> First Plot</a></div>
                    <div class="button sr" id="gradelast"><a href="/psrsearch/plots/<?=$this->mode?>/search/last"><?=ucfirst($this->mode)?> Last Plot</a></div>
                    <div class="button sr" id="newsearch"><a href="/psrsearch/search">Start New Search</a></div>
                </div>
            </div>
            <?php elseif ($this->tranche->bot()): ?>
            <div class="flex column">
                <p>You are at the beginning of the current search result set.  This set consists of <?=$this->tranche->count()?> plots and was made on <?=$this->tranche->created?></p>
                <p>You may: </p>
                <div class="flex row">
                    <div class="button sr" id="gradefirst"><a href="/psrsearch/plots/<?=$this->mode?>/search/first"><?=ucfirst($this->mode)?> First Plot</a></div>
                    <div class="button sr" id="gradelast"><a href="/psrsearch/plots/<?=$this->mode?>/search/last"><?=ucfirst($this->mode)?> Last Plot</a></div>
                    <div class="button sr" id="newsearch"><a href="/psrsearch/search">Start New Search</a></div>
                </div>
            </div>
            <?php else: ?>
            <div class="flex column">
                <p>You are grading a search result set. This set consists of <?=$this->tranche->count()?> plots and was made on <?=$this->tranche->created?></p>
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
