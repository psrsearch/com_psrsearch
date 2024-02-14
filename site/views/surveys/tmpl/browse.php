<?php
$this->css()->css('jquery.ui.css','system')->css('surveys.css');
$this->js('surveys.js'); 
?>

<div class="contentpane">

     <header id="content-header">
     	<h2>Browse Surveys</h2>

		<div id="content-header-extra">
        		<p>
                    <a class="icon-add add btn" href="/psrsearch/surveys/join">Join Survey</a>
                    <a class="icon-add add btn" href="/psrsearch/surveys">My Surveys</a>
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

          <section class="articles <? if (!$this->getError()): ?> first <? endif ?> last">
               <?php foreach($this->surveys as $survey): ?>
               <article>
                    <div class="article-wrapper">
                         <figure>
                              <img src="https://pulsars.nanograv.org/app/components/com_psrsearch/site/assets/img/psc_pulsar_red.png" alt="" />
                         </figure>
                         <div class="article-body">
                              <h2><?=$survey['title']?></h2>
                              <p>
                              <?=$survey['description']?>
                              </p>
                              <?php if ($survey['join_policy'] == 0): ?>
                              <p>[Open to all]</p>
                              <?php endif ?>
                              <a href="/psrsearch/surveys/<?=$survey['survey_id']?>" class="read-more">
                                   Go to survey <span class="sr-only">Go to survey</span>
                                   <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                   </svg>
                              </a>
                         </div>
                    </div>
               </article>
               <?php endforeach ?>

          </section>
     </div>
</div>
