<?php

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css')->css('jquery.sweet-dropdown.min.css');
$this->js('jquery-ui.js')->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('jquery.sweet-dropdown.min.js')->js('surveys.js');

$this->last_activity_date = 'unkown';
?>

<div class="contentpane">

     <header class="content-header">
          <h2>Survey: <u><?= $this->survey['title'] ?></u></h2>

          <div id="content-header-extra">
               <p>
                         <a class="icon-add add btn" href="/psrsearch/surveys/">My Surveys</a>
                         <?php if ($this->canManage): ?>
                  		<a class="icon-add add btn" title="Manage Members" href="/psrsearch/surveys/<?= $this->survey['alias'] ?>/manage" >Manage Members</a>
        	          	<a class="icon-add add btn" title="Edit Survey" href="/psrsearch/surveys/<?= $this->survey['alias'] ?>/edit">Edit Survey</a>
				     <?php endif ?>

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
                    <h2>Available Actions</h2>
               </div>

               <div class="divider"></div>

               <?php if (!$this->myrequest && !$this->myacl): ?>
               <div class="flex row space-between align-center">
                    <div>
                         <p>Request access to this survey</p>
                    </div>
     	          <div class="flex row space-around align-center">
                         <div class="button" id="d-join-survey">
                              <a href='/psrsearch/surveys/<?= $this->survey['alias']?>/request'>Request Access</a>
                         </div>
		          </div>
        	     </div>
               <?php endif ?>

               <?php if ($this->myrequest): ?>
               <div class="flex row space-between align-center">
                    <div>
                         <p>Your request to join this survey is still pending</p>
                    </div>
     	          <div class="flex row space-around align-center">
                         <div class="button" id="d-join-survey">
                              <form method="POST" action="/psrsearch/surveys/<?= $this->survey['alias']?>/cancel" style="display:inline">
                                   <?php echo Html::input('token'); ?>
                                   <button type="submit">Cancel Request</button>
                              </form>
                         </div>
		          </div>
        	     </div>
               <?php endif ?>

               <?php if ((!isset($this->team_id) || !$this->team_id) && (isset($this->membership_pending) && !$this->membership_pending)): ?>
               <div class="flex row space-between align-center">
                    <div><p>Please join a pulsar search team in order to analyze pulsar candidate data.</p></div>
                    <div class="flex row space-around align-center">
                         <div class="button" id="d-cert"><a href='/psrsearch/teams/join'>Join a team</a></div>
                    </div>
               </div>
               <?php endif ?>

               <?php if (!in_array('psc-certified', $this->roles) && $this->survey["cert_required"]): ?>
               <div class="flex row space-between align-center">
                    <div><p>You need to get certified before you can analyze pulsar candidate data.</p></div>
                    <div class="flex row space-around align-center">
                         <div class="button" id="d-cert"><a href='/psrsearch/certification'>Get Certified</a></div>
                    </div>
               </div>
               <?php else: ?>
               <?php if ($this->canGrade): ?>
               <div class="flex row space-between align-center">
                    <div>
                         <p>Analyze data in this survey</p>
                    </div>
     	          <div class="flex row space-around align-center">
                         <div class="button" id="d-join-survey">
                              <a href="/psrsearch/plots/grade/psc-survey/<?= $this->survey['alias']?>">Grade next available plot</a>
                         </div>
		          </div>
        	     </div>
               <?php endif ?>
               <?php endif ?>

               <div class="flex row space-between align-center">
                    <div>
                         <p>Go to survey forum</p>
                    </div>
     	          <div class="flex row space-around align-center">
                         <div class="button" id="d-join-survey">
                              <a href="/psrsearch/forum/survey-<?= $this->survey['alias']?>/plots">Forum</a>
                         </div>
		          </div>
        	     </div>


               <?php if ($this->canManage): ?>
               <div class="flex row space-between align-center">
                    <div>
                         <p>Reload PSC unfinished plots cache</p>
                    </div>
     	          <div class="flex row space-around align-center">
                         <div class="button" id="d-join-survey">
                              <form method="POST" action="/psrsearch/surveys/<?= $this->survey['alias']?>/reload" style="display:inline">
                                   <?php echo Html::input('token'); ?>
                                   <button type="submit">Reload</button>
                              </form>
                         </div>
		          </div>
        	     </div>
               <?php endif ?>


          </section>

          <section class="flex light column last">
               <div class="row space-between">
                    <h2>Summary</h2>
			     <div>Last activity: <?= $this->last_activity_date ?></div>
               </div>

               <div class="divider"></div>

               <table>
                        <tr>
                                <th class="l-cell summary-hdr" scope="col" align="center">Plots</th>
                                <th class="l-cell summary-hdr" scope="col" align="center">Ungraded</th>
                                <th class="m-cell summary-hdr" scope="col" align="center">New Pulsars</th>
                                <th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars</th>
                                <th class="m-cell summary-hdr" scope="col" align="center">Maybe A Pulsar</th>
                                <th class="r-cell summary-hdr" scope="col" align="center">RFI</th>
                                <th class="r-cell summary-hdr" scope="col" align="center">Noise</th>
                        </tr>
                        <tr>
                                <td class="l-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/plots/all'><?= $this->num_plots_reviewed ?></a></td>
                                <td class="l-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/plots/ungraded'><?= $this->num_ungraded ?></a></td>
                                <td class="m-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/plots/newpulsars'><?= $this->num_new ?></a></td>
                                <td class="m-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/plots/knownpulsars'><?= $this->num_known ?></a></td>
                                <td class="m-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/plots/maybe'><?= $this->num_maybe ?></a></td>
                                <td class="r-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/plots/rfi'><?= $this->num_rfi ?></a></td>
                                <td class="r-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/plots/noise'><?= $this->num_noise ?></td>
                        </tr>
                </table>


		     <div class="psr-divider"></div>

	     </section>

     </div>

</div>

<script>
/* When the user clicks on the button, 
toggle between hiding and showing the dropdown content */
function myFunction() {
  document.getElementById("myDropdown").classList.toggle("show");
}

// Close the dropdown if the user clicks outside of it
window.onclick = function(event) {
  if (!event.target.matches('.dropbtn')) {
    var dropdowns = document.getElementsByClassName("dropdown-content");
    var i;
    for (i = 0; i < dropdowns.length; i++) {
      var openDropdown = dropdowns[i];
      if (openDropdown.classList.contains('show')) {
        openDropdown.classList.remove('show');
      }
    }
  }
}
</script>
