<?php
$this->css()->css('daterangepicker.css');
$this->js()->js('moment.min.js')->js('daterangepicker.min.js')->js('chart.min.js');
?>

<div class="contentpane">
	<header id="content-header">
		<h2>Team (<?= $this->team_name ?>) - <?= $this->firstname ?> <?= $this->lastname ?></h2>

		<div id="content-header-extra">
			<p>
					<a class="icon-add add btn" title="My Teams" href="/psrsearch/teams/myteams">My teams</a>
					<a class="icon-add add btn" title="View Team" href="/psrsearch/teams/<?= $this->team_id ?>">View Team</a>
			</p>
		</div>

	</header>

	<div class="contentpaneopen">
		<section class="flex light column first">
			<div class="row space-between">
				<h3>Member Information</h3>
			</div>
			<div class="divider"></div>
			<div class="flex row">
				<table>
					<tr>
						<td>Member</td>
						<td><a href="/psrsearch/activity/<?= $this->member_id?>"><?= $this->firstname ?> <?= $this->lastname ?> (<?= $this->member_id ?>)</a></td>
					</tr>
					<tr>
						<td>Team</td>
						<td><a href="/psrsearch/teams/<?= $this->team_id?>"><?= $this->team_name ?> (<?= $this->team_id ?>)</a></td>
					</tr>
					<tr>
						<td>E-mail </td>
						<td><a href="mailto:<?= $this->email ?>"><?= $this->email ?></a></td>
					</tr>
					<!-- This data is not currently recorded
					<tr>
						<td>Applied</td>
						<td></td>
					</tr>
					<tr>
						<td>Accepted</td>
						<td></td>
					</tr>
					<tr>
						<td>Accepted by </td>
						<td></td>
					</tr>
					--->
					<tr>
						<td>&nbsp;</td>
						<td>&nbsp;</td>
					</tr>
				</table>
				<table>
					<!-- This data is not currently recorded
					<tr>
						<td>Registered </td>
						<td></td>
					</tr>
					--->
					<tr>
						<td>Last seen </td>
						<?php if ($this->last_seen): ?>
							<td><a href="/psrsearch/activity/<?= $this->member_id ?>"><?= $this->last_seen ?></a></td>
						<?php else: ?>
							<td><a href="/psrsearch/activity/<?= $this->member_id ?>">Unknown</a></td>
						<?php endif ?>
					</tr>
					<tr>
						<td>Certified</td>

						<?php if ($this->certified && $this->neoteric_level == 5): ?>
							<td>Neoteric Assessment</td>
						<?php elseif ($this->certified && $this->legacy_level == 2): ?>
							<td>Legacy Assessment</td>
						<?php elseif ($this->certified): ?>
							<td>Override</td>
						<?php elseif (!$this->certified && $this->neoteric_level !== null): ?>
							<td>Incomplete Neoteric Assessment</td>
						<?php elseif (!$this->certified && $this->legacy_level !== null): ?>
							<td>Incomplete Legacy Assessment</td>
						<?php else: ?>
							<td>No</td>
						<?php endif ?>

					</tr>
					<tr>
						<td>Neoteric Certification Level</td>
						<?php if ($this->neoteric_level === null): ?>
							<td>None</td>
						<?php else: ?>
							<td><?= $this->neoteric_level ?></td>
						<?php endif ?>
					</tr>
					<tr>
						<td>Legacy Certification Level</td>
						<?php if ($this->legacy_level === null): ?>
							<td>None</td>
						<?php else: ?>
							<td><?= $this->legacy_level ?></td>
						<?php endif ?>
					</tr>
				</table>
			</div>
		</section>

		<section class="flex light column">
			<div class="row space-between">
				<h3>Surveys</h3>
			</div>
			<div class="divider"></div>
			<table>
				<thead>
					<th></th>
					<th>Role</th>
					<th>Experience</th>
					<th>Plots Graded</th>
				</thead>
				<?php foreach($this->surveys_acl as $acl): ?>
					<?php if ($acl['owner'] || $acl['member'] || $acl['manager']): ?>
					<tr>
						<td><?= $acl['alias']?></td>
						<td>
							<?php if ($acl['owner']) { echo ' owner '; } ?>
							<?php if ($acl['manager']) { echo ' manager '; } ?>
							<?php if ($acl['member']) { echo ' member '; } ?>
						</td>
						<td>
							<?= $acl['experience'] ?>
						</td>
						<td>
							<?= $acl['nplots'] ?>
						</td>
					</tr>
					<?php endif ?>
				<?php endforeach ?>
			</table>
		</section>

		<section class="flex light column">
			<div class="row space-between">
				<h3>Summary</h3>
			</div>
			<div class="divider"></div>
			<table>
				<tr>
					<th class="l-cell summary-hdr" scope="col" align="center">Plots Graded</th>
					<th class="r-cell summary-hdr" scope="col" align="center">Noise</th>
					<th class="r-cell summary-hdr" scope="col" align="center">RFI</th>
					<th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars</th>
					<th class="m-cell summary-hdr" scope="col" align="center">New Pulsars</th>
				</tr>
				<tr>
					<td class="l-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team_id ?>/<?= $this->member_id ?>/plots/all"><?= $this->num_plots_reviewed ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team_id ?>/<?= $this->member_id ?>/plots/noise"><?= $this->num_noise ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team_id ?>/<?= $this->member_id ?>/plots/rfi"><?= $this->num_rfi ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team_id ?>/<?= $this->member_id ?>/plots/knownpulsars"><?= $this->num_known ?></a></td>
					<td class="r-cell summary-data" align="center"><a href="/psrsearch/teams/<?= $this->team_id ?>/<?= $this->member_id ?>/plots/newpulsars"><?= $this->num_newpulsar ?></a></td>
				</tr>
			</table>
		</section>

		<section class="flex light column last">
			<div class="row space-between">
				<h3>Activity</h3>
			</div>
			<div class="divider"></div>
			<div class="flex row">
				<div class="myChartDiv">
					<p><b>All grading</b></p>
					<canvas id="myChart1"></canvas>
				</div>
				<div class="myChartDiv">
					<label for="daterange">Grading made between:</label><input type="text" name="daterange" />
					<canvas id="myChart2"></canvas>
				</div>
			</div>
		</section>		
	</div>
</div>

<script type="application/json" id="team_id"><?= json_encode($this->team_id, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="member_id"><?= json_encode($this->member_id, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>


<style>
.myChartDiv { width: 50%; height: 50%;}
</style>

<script>

	function getDataFromElementById(id, extract = false, json = false) {
	    var element = document.getElementById(id);
	    if (element == null) return null;
	    var string = element.textContent || element.innerText; // fallback for IE ≤ 8
	    if (string == "") return "";
	    data = JSON.parse(string);
	    if (extract) { element.innerHTML = ''; }
	    if (json) { data = JSON.parse(data); }
	    return(data)
	}

	team_id = getDataFromElementById('team_id');
	member_id = getDataFromElementById('member_id');

	all_config = {
	  type: 'line',
	  data: {
		  	datasets: [ {
			  label: "Plots Graded",
			  backgroundColor: 'rgb(255, 99, 132)',
			  borderColor: 'rgb(255, 99, 132)',
			  data: {},
			  }]
			},
	  options: {
		  parsing: {
			  xAxisKey: 'month',
			  yAxisKey: 'count'
		  }
	  }
  	}

	custom_config = {
	  type: 'line',
	  data: {
		  	datasets: [ {
			  label: "Plots Graded",
			  backgroundColor: 'rgb(255, 99, 132)',
			  borderColor: 'rgb(255, 99, 132)',
			  data: {},
			  }]
			},
	  options: {
		  parsing: {
			  xAxisKey: 'month',
			  yAxisKey: 'count'
		  }
	  }
  	}

	const myChart1 = new Chart(document.getElementById('myChart1'), all_config);


	const myChart2 = new Chart(document.getElementById('myChart2'), custom_config);
console.log( all_config.data.datasets[0].data)
  	$(function() {
  		$('input[name="daterange"]').daterangepicker({
    		opens: 'left',
			ranges: {
        	   'Today': [moment(), moment()],
	           'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
    	       'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        	   'Last 30 Days': [moment().subtract(29, 'days'), moment()],
	           'This Month': [moment().startOf('month'), moment().endOf('month')],
    	       'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
			   'All Time': [ all_config.data.datasets[0][0], moment()]
        	}
	  	}, function(start, end, label) {
    		$.ajax({
            	url:"/api/psrsearch/viewedplots/totalsByMonth",
	            method: "GET", // or POST
    	        dataType: "json",
        	    data: {team_id:team_id, member_id:member_id, start: start.format('YYYY-MM-DD'), end: end.format('YYYY-MM-DD')},
            	success:function(result) {
					custom_config.data.datasets[0].data = result;
					myChart2.update();
				}
  			});
		})
	});

	$.ajax({
    	url:"/api/psrsearch/viewedplots/totalsByMonth",
        method: "GET",
        dataType: "json",
        data: {team_id:team_id, member_id:member_id},
        success:function(result) {
			all_config.data.datasets[0].data = result;
			myChart1.update();
			console.log(result)
			$('input[name="daterange"]').data('daterangepicker').setStartDate(result[0].month);
			$('input[name="daterange"]').data('daterangepicker').setEndDate(result[result.length-1].month);

		}
  	});

	$.ajax({
        url:"/api/psrsearch/viewedplots/totalsByMonth",
        method: "GET",
        dataType: "json",
        data: {team_id:team_id, member_id:member_id},
        success:function(result) {
			custom_config.data.datasets[0].data = result;
			myChart2.update();
		}
  	});
	  
</script>