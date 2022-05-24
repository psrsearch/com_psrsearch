<?php
use \Components\Psrsearch\Helpers;

$this->js("jquery.magnific-popup.min.js")->js("d3.v7.min.js")->js("d3fc.js")->js("mousetrap.min.js")->js("psrplots.js")->js("plots_view.js");
$this->css('magnific-popup.css')->css();

?>

<?php Helpers\Html::psrsearch_navbar('plots'); ?>

<div class="contentpane" id="grade-view">
    <div class="content-header sr-only">
        <h2 class="sr-only">Plots</h2>
    </div>

    <div class="contentpaneopen">

		<section id="noplots" class="flex light first wrap space-around">
			<div>
				<p>
					There are no plots available for grading in this survey.
				</p>
			</div>
		</section>
	</div>
</div>
