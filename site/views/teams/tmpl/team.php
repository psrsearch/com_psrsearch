<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('jquery-confirm.css')->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js()->js('teams_view.js')->js('jquery-confirm.js')->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js');

?>

<?php Helpers\Html::psrsearch_navbar('teams'); ?>


<div class="contentpane">

	<header id="content-header">
		<h2>Team: <u><?= $this->team['team_name']?></u></h2>

		<div id="content-header-extra">
        	<p>
				<a class="icon-add add btn" href="/psrsearch/teams/">Teams</a>
				<a class="icon-add add btn" href="/psrsearch/teams/myteams">My Teams</a>
				<?php if (!isset($this->team_member_acls[$this->member_id]) || (!$this->team_member_acls[$this->member_id]['member'] && !$this->team_member_acls[$this->member_id]['mentor'] && !$this->team_member_acls[$this->member_id]['leader'])): ?>
                <a class="icon-add add btn" title="Join Team" href="/psrsearch/teams/<?= $this->team['team_id'] ?>/join">Join team</a>
				<?php endif ?>
				<?php if (isset($this->team_member_acls[$this->member_id]) && ($this->team_member_acls[$this->member_id]['member'] || $this->team_member_acls[$this->member_id]['mentor'] || $this->team_member_acls[$this->member_id]['leader'])): ?>
        		<a class="icon-add add btn" title="Leave Team" href="/psrsearch/teams/<?= $this->team['team_id'] ?>/leave">Leave team</a>
				<?php endif ?>
				<?php if ($this->admin || (isset($this->team_member_acls[$this->member_id]) && $this->team_member_acls[$this->member_id]['leader'])): ?>
					<a class="icon-add add btn" title="Manage Members" href="/psrsearch/teams/<?= $this->team['team_id'] ?>/manage" >Manage</a>
				<?php endif ?>
			</p>
		</div>
	</header>


	<div class="contentpaneopen">

		<?php if ($this->getError()): ?>
		<section class="flex light column">
			<div class="flex column">
				<p class="error"><?php echo $this->getError(); ?></p>
			</div>
		</section>
		<?php endif ?>

		<section class="flex light column">
			<table>
				<tr>
				<td>Team owner</td><td><?= $this->team['firstname']?> <?=$this->team['lastname']?></td
				</tr>
				<tr>
				<td>Contact E-Mail</td><td><a href="mailto:<?=$this->team['email']?>"><?=$this->team['email']?></a></td>
				</tr>
				<tr>
				<td>School</td><td><?=$this->team['schoolname']?></td>
				</tr>
			</table>
		</section>

		<?php if (isset($this->team_member_acls[$this->member_id]) && ($this->team_member_acls[$this->member_id]['member_req'] || $this->team_member_acls[$this->member_id]['mentor_req'] || $this->team_member_acls[$this->member_id]['leader_req'])): ?>
		<section class="flex light column">
			<div class="row space-between">
				<h3>Notices</h3>
			</div>
			<div class="divider"></div>

			<?php if (0 && $team['leader_req']): ?>
					<div class="flex row space-between align-center">
							<div><p>Your request to join team <a href="/psrsearch/teams/<?= $team['team_id'] ?>">[<?=$team['team_name']?></a> as a team leader is still pending.</p></div>
							<form method="POST" action="/psrsearch/teams/<?= $this->team_requests[0]['target_id'] ?>>
							<div class="flex row space-around align-center">
									<input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
									<input type="hidden" name="role" value="leader">
									<button type="submit" name="action" value="cancel_request">Cancel Request</button>
							</div>

							<?php echo Html::input('token'); ?>
							</form>
					</div>
			<?php endif ?>

			<?php if (0 && $team['mentor_req']): ?>
					<div class="flex row space-between align-center">
							<div><p>Your request to join team <a href="/psrsearch/teams/<?= $team['team_id'] ?>">[<?=$team['team_name']?></a> as a team mentor is still pending.</p></div>
							<form method="POST" action="/psrsearch/teams/<?= $this->team['team_id'] ?>>
							<div class="flex row space-around align-center">
									<input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
									<input type="hidden" name="role" value="mentor">
									<button type="submit" name="action" value="cancel_request">Cancel Request</button>
							</div>

							<?php echo Html::input('token'); ?>
							</form>
					</div>
			<?php endif ?>

			<?php if ($this->team_member_acls[$this->member_id]['member_req']): ?>
					<div class="flex row space-between align-center">
							<div><p>Your team membership request to <a href="/psrsearch/teams/<?= $this->team['team_id'] ?>"><?=$this->team['team_name']?></a> is pending.</p></div>
							<form method="POST">
							<div class="flex row space-around align-center">
									<input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
									<input type="hidden" name="role" value="member">
									<button type="submit" name="action" value="cancel">Cancel Request</button>
							</div>

							<?php echo Html::input('token'); ?>
							</form>
					</div>
			<?php endif ?>

		</section>
		<?php endif?>

		<section class="flex light column">
			<div class="row space-between">
				<h3>Team Grading Summary</h3>
			</div>
			<div class="divider"></div>
			<table>
				<tr>
					<th class="l-cell summary-hdr" scope="col" align="center">Plots Graded</th>
					<th class="r-cell summary-hdr" scope="col" align="center">Noise</th>
					<th class="r-cell summary-hdr" scope="col" align="center">RFI</th>
					<th class="r-cell summary-hdr" scope="col" align="center">Maybe</th>
					<th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars</th>
					<th class="m-cell summary-hdr" scope="col" align="center">New Pulsars</th>
				</tr>
				<tr>
					<td class="l-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/plots/all"><?= $this->num_plots_reviewed ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/plots/noise"><?= $this->num_noise ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/plots/rfi"><?= $this->num_rfi ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/plots/maybe"><?= $this->num_maybe ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/plots/knownpulsars"><?= $this->num_known ?></a></td>
					<td class="r-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/plots/newpulsars"><?= $this->num_newpulsar ?></a></td>
				</tr>
			</table>
		</section>
		
		<?php if (isset($this->team_member_acls[$this->member_id]) && $this->team_member_acls[$this->member_id]['member']): ?>
		<section class="flex light column">
			<div class="row space-between">
				<h3>My Contribution</h3>
			</div>
	                <div class="divider"></div>
			<table>
				<tr>
                        		<th scope="col"></th>
                        		<th scope="col" align="center">Plots Graded</th>
        	                	<th scope="col" align="center">Noise</th>
        	                	<th scope="col" align="center">RFI</th>
        	                	<th scope="col" align="center">Maybe</th>
	                        	<th scope="col" align="center">Known Pulsars</th>
	                        	<th scope="col" align="center">New Pulsars</th>
				</tr>
				<?php foreach($this->team_summary as $item): 
					
					if ($item['member_id'] != $this->member_id)
					{
						continue;
					}

					?>
                <tr>
					<td><a href="/psrsearch/teams/<?=$this->team['team_id'] ?>/<?= $item['member_id'] ?>"><?= $item['firstname'] ?> <?= $item['lastname'] ?></a></td>
                	<td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/all"><?= $item['total'] ?></a></td>
					<td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/noise"><?= $item['noise'] ?></a></td>
                    <td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/rfi"><?= $item['rfi'] ?></a></td>
                    <td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/maybe"><?= $item['maybe'] ?></a></td>
                    <td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/knownpulsars"><?= $item['known'] ?></a></td>
					<td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/newpulsars"><?= $item['newpulsar'] ?></a></td>
	            </tr>
				<?php endforeach ?>

			</table>
	    </section>
		<?php endif?>

		<?php if (isset($this->team_member_acls[$this->member_id]) && ($this->team_member_acls[$this->member_id]['member'] || $this->team_member_acls[$this->member_id]['mentor'] || $this->team_member_acls[$this->member_id]['leader']) || $this->admin): ?>
		<section class="flex light column last">
			<div class="row space-between">
				<h3>Team Member Summary</h3>
			</div>
	                <div class="divider"></div>
				<table id="team_member_summary">
				<thead>
				<tr>
								<th scope="col">First name</th>
								<th scope="col">Last name</th>
                        		<th scope="col" align="center">Plots Graded</th>
        	                	<th scope="col" align="center">Noise</th>
        	                	<th scope="col" align="center">RFI</th>
        	                	<th scope="col" align="center">Maybe</th>
	                        	<th scope="col" align="center">Known Pulsars</th>
	                        	<th scope="col" align="center">New Pulsars</th>
				</tr>
				</thead>
				<tbody>
				<?php foreach($this->team_summary as $item): ?>
                <tr>
					<td><a href="/psrsearch/teams/<?=$this->team['team_id'] ?>/<?= $item['member_id'] ?>"><?= $item['firstname'] ?> </a></td>
					<td><a href="/psrsearch/teams/<?=$this->team['team_id'] ?>/<?= $item['member_id'] ?>"><?= $item['lastname'] ?></a></td>
                	<td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/all"><?= $item['total'] ?></a></td>
					<td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/noise"><?= $item['noise'] ?></a></td>
                    <td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/rfi"><?= $item['rfi'] ?></a></td>
                    <td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/maybe"><?= $item['maybe'] ?></a></td>
                    <td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/knownpulsars"><?= $item['known'] ?></a></td>
					<td align="center"><a href="/psrsearch/teams/<?= $this->team['team_id'] ?>/<?= $item['member_id']?>/plots/newpulsars"><?= $item['newpulsar'] ?></a></td>
	                        </tr>
				<?php endforeach ?>
				</tbody>
			</table>
	    </section>
		<?php endif ?>

	</div>
</div>
