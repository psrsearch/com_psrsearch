<?php
$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('teams.js');

$this->last_activity_date = 'unkown';
$this->num_plots_reviewed = 0;
$this->num_new = 0;
$this->num_known = 0;
$this->num_rfi = 0;
$this->num_noise = 0;
?>

<div class="contentpane">

        <header id="content-header">
                <h2>Team <u><?= $this->team['team_name'] ?></u></h2>

		<div id="content-header-extra">
			<p>
					<a class="icon-add add btn" title="My Teams" href="/psrsearch/teams/myteams">My team</a>
					<a class="icon-add add btn" title="View Team" href="/psrsearch/teams/<?= $this->team['team_id'] ?>">View Team</a>
			</p>
		</div>

	</header>

        <div class="contentpaneopen">

		<section class="flex light column">
                        <div class="row space-between">
                                <h2>Leave Team</h2>
                        </div>

                        <div class="divider"></div>

                        <div class="flex column">
                                <p>Are you sure you want to leave team <?= $this->team['team_name'] ?>?</p>

                                <div class="flex row">
                                        <form method="POST">
                                        <button type="submit" name="action" value="leave">Yes</button>
                                        <button type="submit" name="action" value="none">No</button>

                                        <?php echo Html::input('token'); ?>
                                        </form>
                                </div>
                        </div>
	        </section>
        </div>
</div>

