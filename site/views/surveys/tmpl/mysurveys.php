<?php
use \Components\Psrsearch\Helpers;

$this->css()->css('jquery.ui.css','system')->css('dataTables.jqueryui.min.css');
$this->js('jquery.dataTables.js')->js('dataTables.jqueryui.min.js')->js('surveys.js'); 

$this->mysurvey_memberships = array();
$this->mysurvey_requests = array();

foreach($this->mysurveys_acl as $survey)
{
        if ($survey['member_req'] || $survey['manager_req'] || $survey['owner_req'])
        {
                $this->mysurvey_requests[$survey['survey_id']] = $survey;
        }
        else
        {
                $this->mysurvey_memberships[$survey['survey_id']] = $survey;
        }
}

?>

<?php Helpers\Html::psrsearch_navbar('surveys'); ?>

<div class="contentpane">
   
     <header id="content-header">
          <h2>My Surveys</h2>

		<div id="content-header-extra">
			<p>
                    <a class="icon-add add btn" href="/psrsearch/surveys/join">Join Survey</a>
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

          <?php if (count($this->mysurvey_requests) > 0): ?>
          <section class="flex light column">
               <div class="row space-between">
                         <h2>Pending Survey Requests</h2>
               </div>

               <div class="divider"></div>

               <?php foreach($this->mysurveys_acl as $survey): ?>

                         <?php if ($survey['member_req']): ?>
                              <div class="flex row space-between align-center">
                                        <div><p>Your request to join survey <a href="/psrsearch/surveys/<?= $survey['survey_id'] ?>">[<?=$survey['title']?></a> as a survey member is still pending.</p></div>
                                        <form method="POST" action="/psrsearch/surveys/<?= $survey['survey_id'] ?>">
                                             <div class="flex row space-around align-center">
                                                       <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                                       <input type="hidden" name="role" value="member">
                                                       <button type="submit" name="action" value="cancel_request">Cancel Request</button>
                                             </div>

                                             <?php echo Html::input('token'); ?>
                                        </form>
                              </div>
                         <?php endif ?>

                         <?php if ($survey['manager_req']): ?>
                              <div class="flex row space-between align-center">
                                        <div><p>Your request to join survey <a href="/psrsearch/surveys/<?= $survey['survey_id'] ?>">[<?=$survey['title']?></a> as a survey manager is still pending.</p></div>
                                        <form method="POST" action="/psrsearch/surveys/<?= $survey['survey_id'] ?>">
                                        <div class="flex row space-around align-center">
                                                  <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                                  <input type="hidden" name="role" value="manager">
                                                  <button type="submit" name="action" value="cancel_request">Cancel Request</button>
                                        </div>

                                        <?php echo Html::input('token'); ?>
                                        </form>
                              </div>
                         <?php endif ?>

                         <?php if ($survey['owner_req']): ?>
                              <div class="flex row space-between align-center">
                                        <div><p>Your survey membership request to <a href="/psrsearch/surveys/<?= $survey['survey_id'] ?>"><?=$survey['title']?></a> as OWNER is still pending.</p></div>
                                        <form method="POST" action="/psrsearch/surveys/<?= $survey['survey_id'] ?>">
                                        <div class="flex row space-around align-center">
                                                  <input type="hidden" name="return" value=<?= base64_encode(Request::getString("REQUEST_URI", "", "server")) ?>>
                                                  <input type="hidden" name="role" value="owner">
                                                  <button type="submit" name="action" value="cancel_request">Cancel Request</button>
                                        </div>

                                        <?php echo Html::input('token'); ?>
                                        </form>
                              </div>
                         <?php endif ?>

               <?php endforeach ?>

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
