<?php
use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('surveys.js'); 
?>

<?php Helpers\Html::psrsearch_navbar('surveys'); ?>

<div class="contentpane">
   
     <header id="content-header">
          <h2>My Surveys</h2>

		<div id="content-header-extra">
			<p>
				<a class="icon-add add btn" href="/psrsearch/surveys/browse"><span>Browse All Surveys</span></a>
				<a class="icon-add add btn" href="/psrsearch/surveys/?task=create"><span>Create New Survey</span></a>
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

		<section class="flex light column <? if (!$this->getError()): ?> first <? endif ?>">

               <table id='survey_list'>
                    <thead>
                         <tr>
                              <th></th>
                              <th>Alias</th>
                         </tr>
                    </thead>
                    <tbody>
                         <?php foreach($this->surveys as $survey): ?>
                         <tr>
                              <td><a href="/psrsearch/surveys/<?=$survey['alias']?>"><?=$survey['title']?></a></td>
                              <td><a href="/psrsearch/surveys/<?=$survey['alias']?>"><?=$survey['alias']?></a></td>
                         </tr>
                         <?php endforeach ?>
                    </tbody>
               </table>

          </section>

     </div>

</div>
