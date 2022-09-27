<?php
$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('surveys.js'); 
?>

<div class="contentpane">

     <header id="content-header">
     	<h2>Browse Surveys</h2>

		<div id="content-header-extra">
        		<p>
	        		<a class="icon-add add btn" href="/psrsearch/surveys">My Surveys</a>
	        		<a class="icon-add add btn" href="/psrsearch/surveys/?task=create">Create New Survey</a>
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

          <section class="flex light column <? if (!$this->getError()): ?> first <? endif ?> last">
          
               <table id='survey_list'>
                    <thead>
                         <tr>
                              <th>Name</th>
                         </tr>
                    </thead>
                    <tbody>
                         <?php foreach($this->surveys as $survey): ?>
                         <tr>
                              <td><a href="/psrsearch/surveys/<?=$survey['alias']?>"><?=$survey['title']?></a></td>
                         </tr>
                         <?php endforeach ?>
                    </tbody>
               </table>
          </section>

     </div>

</div>
