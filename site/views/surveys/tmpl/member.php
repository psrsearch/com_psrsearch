<?php

use \Components\Psrsearch\Helpers;

$this->css()->css('daterangepicker.css');
$this->js()->js('moment.min.js')->js('daterangepicker.min.js')->js('chart.min.js');

?>

<div class="contentpane">
    <div class="contentpaneopen">
        <form method="POST" id="profile">
            <section class="flex light column space-between first">

				<?php if ($this->manager || $this->self): ?>
               	<fieldset>
                    <legend>Survey Member Profile [<?= $this->member['id'] ?>]</legend>
                    <table>
                        <tr>
                            <td>Survey</td><td><?= $this->survey['title'] ?> (<?= $this->survey['alias'] ?>) [<?= $this->survey['survey_id'] ?>]</td>
                            <td>Created</td> <td><?= $this->member['created'] ?></td>
                            <td>By</td><td><?= $this->member['created_by_name'] ?> [<?= $this->member['created_by'] ?>] </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Name</td><td><?= $this->member['firstname']?>&nbsp;<?= $this->member['lastname'] ?> [<?= $this->member['member_id'] ?>]</td>
                            <td>Modified</td> <td><?= $this->member['modified'] ?></td>
                            <td>By</td><td><?= $this->member['modified_by_name'] ?> [<?= $this->member['modified_by'] ?>] </td>
                            <td></td>
                        <tr>
                            <td>Email</td><td><?= $this->member['email'] ?></td>
                        </tr>
                    </table>
                </fieldset>
				<?php endif; ?>
				<?php if ($this->manager): ?>
				<fieldset>
                        <legend>Roles</legend>

                        <div>
                            <input type="checkbox" id="member-role" name="member" value="1" <?php if ($this->member['member']): ?>checked<?php endif ?>>
                            <label for="member">Member</label>
                        </div>
                        <div>
                            <input type="checkbox" id="manager-role" name="manager" value="1" <?php if ($this->member['manager']): ?>checked<?php endif ?>>
                            <label for="manager">Manager</label>
                        </div>
                </fieldset>

                <fieldset>
                    <legend>Experience</legend>
                    <label for="experience">Experience Level Override</label>
                    <select name="exp_leveloverride" id="experience">
                        <option value="0" <?php if ($this->member['exp_leveloverride'] == 0): ?>selected<?php endif ?>>None</option>
                        <option value="1" <?php if ($this->member['exp_leveloverride'] == 1): ?>selected<?php endif ?>>Novice</option>
                        <option value="2" <?php if ($this->member['exp_leveloverride'] == 2): ?>selected<?php endif ?>>Advanced Beginner</option>
                        <option value="3" <?php if ($this->member['exp_leveloverride'] == 3): ?>selected<?php endif ?>>Competent</option>
                        <option value="4" <?php if ($this->member['exp_leveloverride'] == 4): ?>selected<?php endif ?>>Proficient</option>
                        <option value="5" <?php if ($this->member['exp_leveloverride'] == 5): ?>selected<?php endif ?>>Expert</option>
                    </select>
                </fieldset>
				<?php endif; ?>
	    	</section>

			<?php if ($this->manager): ?>
		    <section class="flex dark first">
                <div class="flex row nomargin">
                    <div id="ph"></div>
                    <button type="submit" name="action" value="submit" id="submit">Submit</button>
                    <button type="submit" name="action" value="cancel" id="cancel" formnovalidate>Cancel</button>
                </div>
            </section>
			
            <?php echo Html::input('token'); ?>
			<?php endif; ?>
		</form>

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
					<th class="r-cell summary-hdr" scope="col" align="center">Maybe</th>
					<th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars</th>
					<th class="m-cell summary-hdr" scope="col" align="center">New Pulsars</th>
				</tr>
				<tr>
					<td class="l-cell summary-data" align="center"><a href="/psrsearch/surveys/<?= $this->survey_id ?>/<?= $this->member_id ?>/plots/all"><?= $this->num_plots_reviewed ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/surveys/<?= $this->survey_id ?>/<?= $this->member_id ?>/plots/noise"><?= $this->num_noise ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/surveys/<?= $this->survey_id ?>/<?= $this->member_id ?>/plots/rfi"><?= $this->num_rfi ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/surveys/<?= $this->survey_id ?>/<?= $this->member_id ?>/plots/maybe"><?= $this->num_maybe ?></a></td>
					<td class="m-cell summary-data" align="center"><a href="/psrsearch/surveys/<?= $this->survey_id ?>/<?= $this->member_id ?>/plots/knownpulsars"><?= $this->num_known ?></a></td>
					<td class="r-cell summary-data" align="center"><a href="/psrsearch/surveys/<?= $this->survey_id ?>/<?= $this->member_id ?>/plots/newpulsars"><?= $this->num_newpulsar ?></a></td>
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
					<label for="daterange">Grading made between:</label><input id="daterange" type="text" name="daterange" />
					<canvas id="myChart2"></canvas>
				</div>
			</div>
		</section>		
	</div>
</div>

<script type="application/json" id="survey_id"><?= json_encode($this->survey_id, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>
<script type="application/json" id="member_id"><?= json_encode($this->member_id, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?></script>

        
	</div>
</div>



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

	survey_id = getDataFromElementById('survey_id');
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
        	    data: {survey_id:survey_id, member_id:member_id, start: start.format('YYYY-MM-DD'), end: end.format('YYYY-MM-DD')},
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
        data: {survey_id:survey_id, member_id:member_id},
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
        data: {survey_id:survey_id, member_id:member_id},
        success:function(result) {
			custom_config.data.datasets[0].data = result;
			myChart2.update();
		}
  	});
	  
</script>
