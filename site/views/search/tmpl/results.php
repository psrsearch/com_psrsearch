<?php

use \Components\Psrsearch\Helpers;

$this->css();

$surveys = array();

foreach($this->surveys as $survey)
{
	$surveys[] = $survey['alias'];
}

$surveys = implode(', ', $surveys);
?>

<?php Helpers\Html::psrsearch_navbar('search'); ?>

<div class="contentpane">

 	<header id="content-header">
		<h2>Pulsar Candidate Search Results</h2>

		<div id="content-header-extra">
				<p>
				<a class="icon-add add btn" title="New Search" href="/psrsearch/search">New Search</a>
				<a class="icon-add add btn" title="Grade Search Results" href="/psrsearch/search/grade">Analyze Search Results</a>
				</p>
		</div>
	</header>

        <div class="contentpaneopen">

			<?php if ($this->fftdata || $this->spdata): ?>
			<section class="flex light column">
				<div>
					<p>Results are restricted to surveys: <?= $surveys ?></p>
				</div>
			</section>
			<?php endif ?>

			<?php if ($this->fftdata): ?>
	        <section class="flex light column">

       	        <div class="row space-between">
              	        <h3>FFT Plots</h3>
                </div>

		        <div class="divider"></div>

				<table>
					<tr>
						<th scope="col">ID</th>
						<th scope="col">MJD</th>
						<th scope="col">RA</th>
						<th scope="col">Dec</th>
						<th scope="col">Period (ms)</th>
						<th scope="col">DM (pc cm3)</th>
						<th scope="col">X2</th>
						<th scope="col">Profile</th>
						<th scope="col">Subints</th>
						<th scope="col">Subbands</th>
						<th scope="col">DMcurve</th>
						<th scope="col">Score</th>
						<th scope="col">Known Pulsar</th>
						<th scope="col">RFI</th>
	                </tr>
					<?php foreach( $this->fftdata as $item): if ($item['plot_type']==1):?>
					<tr>
						<td><a href="/psrsearch/plots/grade/<?= $item['plot_id'] ?>"><?= $item['plot_id'] ?></td>
						<td><?= $item['mjd'] ?></td>
						<td><?= $item['ra_hr'] ?>:<?= $item['ra_min'] ?></td>
						<td><?= $item['dec_deg'] ?>:<?= $item['dec_min'] ?></td>
						<td><?= number_format($item['period']*1000.0,5,'.','') ?></td>
						<td><?= $item['dm'] ?></td>
						<td><?= $item['chi2'] ?></td>
						<td><?= $item['profile'] ?></td>
						<td><?= $item['subints'] ?></td>
						<td><?= $item['subbands'] ?></td>
						<td><?= $item['dmcurve'] ?></td>
						<td><?= $item['score'] ?></td>
						<td><?= $item['known'] ?></td>
						<td><?= $item['rfi'] ?></td>
					</tr>
					<?php endif ?>
					<?php endforeach ?>
               	</table>
	        </section>
			<?php endif ?>

			<?php if ($this->spdata): ?>
			<section class="flex light column last">
				<div class="row space-between">
					<h2>Single Pulse Plots</h2>
				</div>

				<div class="divider"></div>

				<table>
					<tr>
						<th scope="col">ID</th>
						<th scope="col">MJD</th>
						<th scope="col">RA</th>
						<th scope="col">Dec</th>
						<th scope="col">DMhist</th>
						<th scope="col">SNR</th>
						<th scope="col">Time</th>
						<th scope="col">Score</th>
						<th scope="col">Known Pulsar</th>
						<th scope="col">RFI</th>
                    </tr>

					<?php foreach( $this->fftdata as $item): if ($item['plot_type']==2):?>?>
					<tr>
						<td><a href='/psrsearch/plots/view/<?= $item['plot_id'] ?>'><?= $item['plot_id'] ?></a></td>
						<td><?= $item['mjd'] ?></td>
						<td><?= $item['RA_hr'] ?>h<?= $item['RA_min'] ?>m</td>
						<td><?= $item['Dec_deg'] ?>d<?= $item['Dec_min'] ?>m</td>
						<td><?= $item['profile'] ?></td>
						<td><?= $item['subints'] ?></td>
						<td><?= $item['subbands'] ?></td>
						<td><?= $item['score'] ?></td>
						<td><?= $item['known'] ?></td>
						<td><?= $item['rfi'] ?></td>
					</tr>
					<?php endif ?>
					<?php endforeach ?>

		        </table>
			</section>
			<?php endif ?>

			<?php if (!$this->fftdata && !$this->spdata): ?>
			<section class="flex light column last">
				<div class="row space-between">
					<h2>No Matches</h2>
				</div>

				<div class="divider"></div>

				<div>
					<p>There were no matches to your search query in any survey you specified (or any survey you have access to if you didn't specify).
					</p>
				</div>
			</section>
			<?php endif ?>
	</div>
</div>

