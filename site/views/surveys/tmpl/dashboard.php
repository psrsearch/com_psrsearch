<?php


$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css')->css('jquery.sweet-dropdown.min.css');
$this->js('jquery-ui.js')->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('jquery.sweet-dropdown.min.js')->js('surveys.js');

$this->last_activity_date = 'unkown';
?>
<style>
     .page-search {
		position: relative;
	}
	.page-search-form {
		position: absolute;
		right: 9999px;
		top: 99%;
		margin: 0;
		width: 220px;
		padding: 5px 0 0 0;
		z-index: 666;
	}

	.page-search:hover .page-search-form {
		right: -120px;
	}
</style>

<header class="content-header">
     <h2>Survey: <?= $this->survey['title'] ?></h2>

     <!--
     <div id="acontent-header-extra" data-dropdown="#dropdown-standard">
          <a class="icon-add add btn">Joined</a>
     </div>
     <div id="acontent-header-extra" data-dropdown="#dropdown-manage">
          <a class="icon-add add btn">Manage</a>
     </div>
     <div class="dropdown-menu dropdown-anchor-top-left dropdown-has-anchor" id="dropdown-standard">
    <ul>
               <li><a href="#">Item 1</a></li>
               <li><a href="#">Item 2</a></li>
               <li class="divider"></li>
               <li><a href="#">Item 3</a></li>
        </ul>
     </div>     
     <div class="dropdown-menu dropdown-anchor-top-left dropdown-has-anchor" id="dropdown-manage">
          <ul>
               <li><a href="#">Item 1</a></li>
               <li><a href="#">Item 2</a></li>
               <li class="divider"></li>
               <li><a href="#">Item 3</a></li>
          </ul>
     </div>     -->

</header>

<div id="content-header-extra">
	<ul>
          <li class="page-search">		     
               <a class="icon-list-ul index btn" title="Joined" href="#">Joined</a>
               <ul class="page-search-form">
                    <li>
     	     	     <a class="icon-list-ul  index btn" href="#" title="Leave">Leave Survey</a>
      </li>
    </ul>
          </li>
          <li class="page-search">		     
               <a class="icon-list-ul index btn" title="Manage" href="#">Manage</a>
               <ul class="page-search-form">
                    <li>
     	     	     <a class="icon-list-ul index btn" title="Manage Members" href="/psrsearch/surveys/<?= $this->survey['alias']?>/manage" >Manage Members</a>
                    </li>
                    <li>
	     	     	<a class="icon-add add btn" title="Edit Survey" href="/psrsearch/surveys/<?= $this->survey['alias']?>/edit">Edit Survey</a>
     	     	</li>
               </ul>
          </li>
	</ul>
</div><!-- / #content-header-extra -->


<div class="contentpane">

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

               <?php if ($this->myrequest && $this->myrequest['state'] == 1): ?>
               <div class="flex row space-between align-center">
                    <div>
                         <p>Your request to join this survey is still pending</p>
                    </div>
     	          <div class="flex row space-around align-center">
                         <div class="button" id="d-join-survey">
                              <a href='/psrsearch/surveys/<?= $this->survey['alias']?>/cancel'>Cancel Request</a>
                         </div>
		          </div>
        	     </div>
               <?php endif ?>

               <?php if (!$this->myrequest && $this->myacl && $this->myacl['member']): ?>
               <div class="flex row space-between align-center">
                    <div>
                         <p>Grade plot in this survey</p>
                    </div>
     	          <div class="flex row space-around align-center">
                         <div class="button" id="d-join-survey">
                              <a href="/psrsearch/plots/grade/<?= $this->survey['alias']?>">Grade next available plot</a>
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
                                <th class="m-cell summary-hdr" scope="col" align="center">New Pulsars</th>
                                <th class="m-cell summary-hdr" scope="col" align="center">Known Pulsars</th>
                                <th class="r-cell summary-hdr" scope="col" align="center">RFI</th>
                                <th class="r-cell summary-hdr" scope="col" align="center">Noise</th>
                        </tr>
                        <tr>
                                <td class="l-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/plots'><?= $this->num_plots_reviewed ?></a></td>
                                <td class="m-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/newpulsars'><?= $this->num_new ?></a></td>
                                <td class="m-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/knownpulsars'><?= $this->num_known ?></a></td>
                                <td class="r-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/rfi'><?= $this->num_rfi ?></a></td>
                                <td class="r-cell summary-data" align="center"><a href='/psrsearch/surveys/<?= $this->survey['alias'] ?>/noise'><?= $this->num_noise ?></td>
                        </tr>
                </table>


		     <div class="psr-divider"></div>

               <div class="row space-between">
			     <div><p><a href='/psrsearch/activity'>See activity details</a></p></div>
               </div>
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
