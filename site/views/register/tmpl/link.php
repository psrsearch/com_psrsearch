<?php

$this->css();

?>

<div class="contentpane">
        <div class="content-header">
                <h2>Link account</h2>
        </div>
        <div class="contentpaneopen">

		<form method="POST">

		<section class="flex column light first">
           	<div class="row space-between">
				<h3>Link your new account to an existing PSRsearch account</h3>
	       	</div>
			<div class="divider"></div>


			<?php if (count($this->unlinked) > 5): ?>
			<div class="flex column">
               	<p>We found over 5 matches to your email address. This is pretty unusual. Please enter a <a href='/support/ticket/new'>support ticket</a> to request linkage to an existing account
					and we will help you find the correct PSRsearch account to link to.</p>
			</div>
			<?php else: ?>

			<div class="flex column">
                        	<p>We found these PSRsearch accounts which match you email address. Please select the PSRsearch account you would like to have linked to your new account and press the link button below.</p>
			</div>
				<table>
					<tr>
						<th></th>
						<th>Name</th>
						<th>Member Type</th>
						<th>Teams</th>
						<th>Activated</th>
						<th>Certified</th>
						<th>Plot Count</th>
					</tr>
				<?php foreach($this->unlinked as $member): ?>
					<tr>
						<td align="center"><input type="radio" name="member_id" value="<?= $member['member_id']?>" ></td>
						<td><?= $member['firstname'] ?> <?= $member['lastname'] ?></td>
						<td><?= $member['member_type_name'] ?></td>
						<td><?= $member['teams'] ?></td>
						<td><?= $member['activated'] ?></td>
						<td><?php /* $member['status'] */ ?></td>
						<td><?= $member['plotcount'] ?></td>
					</tr>
				<?php endforeach ?>
				</table>
				<div class="flex row">
					<p>If you don't see the account you are looking for please enter a <a href='/support/ticket/new'>support ticket</a> to request linkage 
					to an existing account and we will help you find the correct PSRsearch account to link to.</p>
				</div>
				<div class="flex row"><p><button class="submit" name="action" value="link">Link</button</p></div>
		<?php endif ?>
		</section>

		<section class="flex column light last">
           	<div class="row space-between">
				<h3>Register a new PSRsearch member</h3>
	       	</div>
			<div class="divider"></div>
			<div class="flex column">
				<p>If you would rather create a new PSRsearch account you may register by pressing the Register button below.</p>
			</div>
			<div class="flex row"><p><button type="submit" name="action" value="register">Register</button></p></div>

		</section>

		<?php echo Html::input('token'); ?>
		</form>
	</div>
</div>
