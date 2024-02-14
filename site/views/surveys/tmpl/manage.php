<?php
$this->css()->css('jquery.ui.css','system')->css('jquery-confirm.css')->css('surveys.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('jquery-confirm.js')->js('surveys.js');
?>

<div class="contentpane">

	<header id="content-header">
		<h2 class="light">Manage Survey: <u><?= $this->survey['title']?></u></h2>

		<div id="content-header-extra">
			<p>
					<a class="icon-add add btn" title="Edit Survey" href="/psrsearch/surveys/<?= $this->survey['survey_id'] ?>/edit">Edit Survey</a>
					<a class="icon-add add btn" title="View Survey" href="/psrsearch/surveys/<?= $this->survey['survey_id'] ?>">View Survey</a>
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

        <section class="flex light column">

         	<div class="row space-between">
               	<h3>Access Requests</h3>
	        </div>

           	<div class="divider"></div>
			
			<?php if ($this->requests): ?>
			<div class="flex" id='survey-requests-div'>
				<table id='survey-requests'>
					<thead>
						<tr>
							<th>Name</th>
							<th>Email</th>
							<th>Comment</th>
							<th>Actions</th>
						</tr> 
					</thead>
					<tbody>
						<?php foreach($this->requests as $item): 
						if ($item['state'] == 0)
						{
							continue;
						}
						?>
						<tr>
							<td><?= $item['firstname'] ?> <?= $item['lastname'] ?></td>
							<td><?= $item['email'] ?>  </td>
							<td><?= $item['comment'] ?></td>
							<td>
								<form method="POST" action="/psrsearch/requests/<?= $item['id']?>">
									<button name="action" value="accept">Accept</button>
									<button name="action" value="reject">Reject</button>
									<input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
									<?php echo Html::input('token'); ?>
								</form>
							</td>
						</tr>
						<?php endforeach ?>
					</tbody>
				</table>
			</div>

			<?php else: ?>

			<div class="flex">
				<p>There are no access requests pending.</p>
			</div>
			<?php endif ?>

        </section>
		<section class="flex light column">

			<div class="row space-between">
				<h3>Survey Team Requests</h3>
			</div>

			<?php if ($this->surveys_teams_requests): ?>
			<table class="admin">

				<thead>
					<th>Team</th>
					<th>Comment</th>
					<th>Created</th>
					<th>Created By</th>
					<th>Modified</th>
					<th>Modified By</th>
					<th>Do</th>
				</thead>

				<?php foreach($this->surveys_teams_requests as $request): ?>
					<?php if ($request['state'] == 1): ?>
						<tr>
							<td><?= $request['title']?> (<?= $request['target_id']?>)</td>
							<td><?= $request['comment'] ?></td>
							<td><?= $request['created'] ?></td>
							<td><?= $request['created_by'] ?></td>
							<td><?= $request['modified'] ?></td>
							<td><?= $request['modified_by'] ?></td>
							<td>
								<form method="POST" action="/psrsearch/requests/<?= $request['id']?>">
									<button name="action" value="accept">Accept</button>
									<button name="action" value="reject">Reject</button>
									<input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
									<?php echo Html::input('token'); ?>
								</form>
							</td>
						</tr>
					<?php endif ?>
				<?php endforeach ?>

			</table>
			<?php else: ?>
			<div class="column"><p>There are no pending requests.</p></div>
			<?php endif ?>

		</section>

        <section class="flex light column">
          	<div class="row space-between">
              	<h3>Access List</h3>
            </div>

           	<div class="divider"></div>
			
            <div id="survey-members-div">
                <form method="POST">
                  	<table id='survey_member_list' class="display">
                        <thead>
                          	<tr>
                              	<th>Name</th>
                                <th>Email</th>
                          		<th>Status</th>
                                <th>Actions</th>
                          	</tr> 
                        </thead>
                  	</table>
 	                <?php echo Html::input('token'); ?>
	     		</form>
            </div>

		</section>
    </div>
</div>

<script type="application/json" id="survey_id"><?= json_encode($this->survey_id, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>