<?php

$this->css();

?>

<div class="contentpane">

	<header id="content-header">
		<h2 class="light">Manage Team: <u><?= $this->team['team_name']?></u></h2>

		<div id="content-header-extra">
			<p>
					<a class="icon-add add btn" title="Edit Team" href="/psrsearch/teams/<?= $this->team['team_id'] ?>/edit">Edit Team</a>
					<a class="icon-add add btn" title="View Team" href="/psrsearch/teams/<?= $this->team['team_id'] ?>">View Team</a>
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

		<?php if ($this->requests): ?>
        <section class="flex light column">

        	<div class="row space-between">
            	<h3>Membership Requests</h3>
	        </div>

            <div class="divider"></div>
			
			<div class="flex" id='team-requests-div'>
				<form method="POST">
					<table id='team-requests'>
							<thead>
								<tr>
									<th>Name</th>
									<th>Email</th>
									<th>Comment</th>
									<th>Actions</th>
									</tr> 
							</thead>
							<tbody>
							<?php foreach($this->requests as $item): ?>
									<tr>
									<td><?= $item['firstname'] ?> <?= $item['lastname'] ?> </td>
									<td><?= $item['email'] ?>  </td>
									<td><?= $item['comment'] ?></td>
									<td><button name="approve" value="<?= $item['member_id'] ?>">Approve</button></td>
									</tr>
							<?php endforeach ?>
						</tbody>
					</table>
					
					<?php echo Html::input('token'); ?>
				</form>
			</div>
		</section>
		<?php endif ?>

        <section class="flex light column">
			<div class="row space-between">
					<h3>Member List</h3>
			</div>

			<div class="divider"></div>
			
	   		<?php if ($this->acl): ?>
			<div id="survey-members-div">
				<form method="POST">
					<table id='survey-members'>
							<thead>
								<tr>
									<th>Name</th>
									<th>Email</th>
									<th>Status</th>
									<th>Actions</th>
								</tr> 
							</thead>
							<tbody>
								<?php foreach($this->acl as $item): ?>
								<tr>
									<td><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id'] ?>"><?= $item['firstname'] ?> <?= $item['lastname'] ?></a></td>
									<td><?= $item['email'] ?></td>
									<td>
										<?php if ($item['member']): ?>
											<span class='chip student'>Member</span>
										<?php endif ?>
										<?php if ($item['leader']): ?>
											<span class='chip admin'>Leader</span>
										<?php endif ?>
									</td>
									<td>
										<?php if ($item['member']): ?>
										<button name="remove" value="<?= $item['member_id'] ?>">Remove as member</button>
										<?php endif ?>
										<?php if ($item['leader']): ?>
										<button name="demote" value="<?= $item['member_id'] ?>">Remove as team leader</button>
										<?php endif ?>
										<?php if (!$item['leader']) : ?>
										<button name="promote" value="<?= $item['member_id'] ?>">Add as team leader</button>
										<?php endif ?>
										<?php if (!$item['member']) : ?>
										<button name="approve" value="<?= $item['member_id'] ?>">Add as member</button>
										<?php endif ?>
									</td>
								</tr>
								<?php endforeach ?>
							</tbody>
					</table>

					<?php echo Html::input('token'); ?>
				</form>
			</div>

			<?php else: ?>

			<div class="flex">
				<div class="column">
					<p>This team has no members or team leaders.</p>
				</div>
		    </div>

			<?php endif ?>
	    </section>
    </div>
</div>
