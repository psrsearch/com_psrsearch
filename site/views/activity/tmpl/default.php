<?php

use \Components\Psrsearch\Helpers;
$this->css()->css('daterangepicker.css');
$this->js()->js('moment.min.js')->js('daterangepicker.min.js')->js('chart.min.js');
?>

<?php Helpers\Html::psrsearch_navbar('activity'); ?>

<div class="contentpane">


	<header id="content-header">
		<h2>Activity Summary: <u><?= $this->first_name?> <?= $this->last_name ?></u></h2>

		<div id="content-header-extra">
        	<p>
	        	<a class="icon-add add btn" href="/psrsearch/activity/<?= $this->member_id?>/all">Detailed Activity</a>
			</p>
		</div>
	</header>

        <div class="contentpaneopen">


		<section class="flex light column">
			<div class="row space-between">
				<h3>Activity snapshot</h3>
	               		<div>Last activity: <?= $this->last_activity_date ?></div>
	        	</div>

		        <div class="divider"></div>

        		<table>
				<tr>
					<th class="l-cell summary-hdr" scope="col" align="center">Plots Graded</th>
					<th class="m-cell summary-hdr" scope="col" align="center">Noise</th>
					<th class="r-cell summary-hdr" scope="col" align="center">RFI</th>
					<th class="r-cell summary-hdr" scope="col" align="center">Maybe</th>
					<th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars</th>
					<th class="m-cell summary-hdr" scope="col" align="center">New Pulsars</th>
				</tr>
				<tr>
	                        	<td class="l-cell summary-data" align="center"><a href="/psrsearch/activity/plots/all/<?= $this->member_id ?>"><?= $this->num_plots_reviewed ?></a></td>
	        	                <td class="m-cell summary-data" align="center"><a href="/psrsearch/activity/plots/noise/<?= $this->member_id ?>"><?= $this->num_noise ?></a></td>
        	        	        <td class="r-cell summary-data" align="center"><a href="/psrsearch/activity/plots/rfi/<?= $this->member_id ?>"><?= $this->num_rfi ?></a></td>
        	        	        <td class="r-cell summary-data" align="center"><a href="/psrsearch/activity/plots/maybe/<?= $this->member_id ?>"><?= $this->num_maybe ?></a></td>
	        	                <td class="m-cell summary-data" align="center"><a href="/psrsearch/activity/plots/knownpulsars/<?= $this->member_id ?>"><?= $this->num_known ?></a></td>
	        	                <td class="m-cell summary-data" align="center"><a href="/psrsearch/activity/plots/newpulsars/<?= $this->member_id ?>"><?= $this->num_new ?></a></td>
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


		<section class="flex light column last">
			<div class="row space-between">
				<h3>Latest activity</h3>
			</div>

			<div class="divider"></div>

			<table>
				<tr>
					<th scope="col">DATE</th>
					<th scope="col">LOGIN TIME</th>
					<th scope="col">DURATION</th>
				</tr>

				<?php foreach($this->activitydata as $item): ?>

				<tr>
					<td><?= $item[0] ?></td>
	                		<td><?= $item[1] ?></td>
	        	        	<td><?= $item[2] ?></td>
				</tr>

				<?php endforeach ?>
			</table>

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