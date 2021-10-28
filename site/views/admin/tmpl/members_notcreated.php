<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<style>

</style>


<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('members') ?>
        </div>

        <div class="contentpaneopen">

		<section class="flex light column space-between">
                        <div class="row space-between">
                                <h3>Psrsearch Member Not Created</h3>
                        </div>

                        <div class="divider"></div>

			<div class="flex column">
				There was an error creating this member. Perhaps there were no users with that ORCiD.
			</div>
		</section>

	</div>
</div>

