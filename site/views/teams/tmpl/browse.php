<?php
$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('jquery-confirm.js')->js('teams.js'); 
?>

<div class="contentpane">

        <header id="content-header">
	        <h2>Browse Teams</h2>
		<div id="content-header-extra">
        		<p>
                                <a class="icon-add add btn" href="/psrsearch/teams/leaderboard">Leaderboard</a>
	        		<a class="icon-add add btn" href="/psrsearch/teams">My Teams</a>
	        		<a class="icon-add add btn" href="/psrsearch/teams?task=create">Create New Team</a>
			</p>
		</div>
	</header>

        <div class="contentpaneopen">

                <?php if ($this->getError()): ?>
                <section class="flex light column first">
                        <div class="flex column">
                                <p class="error"><?php echo $this->getError(); ?></p>
                        </div>
                </section>
                <?php endif ?>

	        <section class="flex light column first last">

                        <div class="row space-between">
                                <h2>Teams</h2>
                        </div>

                        <div class="divider"></div>

                        <table id="team_list">
                                <thead>
                                        <tr>
                                                <th scope="col"></th>
                                        </tr>
                                </thead>
                                <tbody>
                                        <?php foreach($this->team_data as $team): ?>
                                        <tr>
                                                <td><a href='/psrsearch/teams/<?=$team['team_id']?>'><?=$team['name']?></a></td>
                                        </tr>
                                        <?php endforeach ?>
                                </tbody>
                        </table>

		</section>
	</div>
</div>
