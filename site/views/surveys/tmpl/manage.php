<?php
$this->css()->css('jquery.ui.css','system')->css('jquery-confirm.css')->css('surveys.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('jquery-confirm.js')->js('surveys.js');
?>

<div class="contentpane">
	<div class="content-header">
          <h2>Survey Management</h2>
	</div>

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
                    <form method="POST">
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
                                        <td><?= $item['member_id'] ?>  </td>
                                        <td><?= $item['member_id'] ?>  </td>
          	                         <td><?= $item['comment'] ?></td>
                     	               <td><button name="approve" value="<?= $item['member_id'] ?>">Approve</button></td>
                             	     </tr>
                	     	<?php endforeach ?>
                        </tbody>
                     	</table>
	     		</form>
			</div>
			<?php else: ?>
			<div class="flex">
				<p>There are no access requests pending.</p>
			</div>
			<?php endif ?>

	          </section>

        <section class="flex light column">
                	<div class="row space-between">
                        	<h3>Access List</h3>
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
                                 	     <td><?= $item['firstname'] ?> <?= $item['lastname'] ?> </td>
     	                              <td><?= $item['email'] ?></td>
                     	               <td>
									<?php if ($item['member']): ?>
									<span class='chip student'>Member</span>
									<?php endif ?>
									<?php if ($item['manager']): ?>
									<span class='chip admin'>Manager</span>
									<?php endif ?>
								</td>
								<td>
									<?php if ($item['member']): ?>
                                    <button name="remove" value="<?= $item['member_id'] ?>">Remove as member</button>
									<?php endif ?>
									<?php if ($item['manager']): ?>
                                    <button name="demote" value="<?= $item['member_id'] ?>">Remove as manager</button>
									<?php endif ?>
									<?php if (!$item['manager']) : ?>
                                    <button name="promote" value="<?= $item['member_id'] ?>">Add as manager</button>
									<?php endif ?>
									<?php if (!$item['member']) : ?>
                                    <button name="approve" value="<?= $item['member_id'] ?>">Add as member</button>
									<?php endif ?>
                                        </td>
                                  	</tr>
                     	     	<?php endforeach ?>
                              </tbody>
                     	</table>
	     		</form>
          </div>
			<?php else: ?>
			<div class="flex">
				<p>This survey has no members or managers.</p>
     </div>
			<?php endif ?>

	    </section>
    </div>
</div>
