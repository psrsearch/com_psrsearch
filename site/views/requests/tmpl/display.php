<?php

use \Components\Psrsearch\Helpers;

$this->css();
?>

<?php Helpers\Html::psrsearch_navbar('requests'); ?>

<div class="contentpane">
    <div class="content-header">
        <h2>Request</h2>
    </div>


    <div class="contentpaneopen">

        <?php if ($this->request['category'] == 'role'): ?>

        <div class="column" id="request-container">

            <div class="card card-5" id="request-card">

                <div id="title">PSRsearch Role Request (#<?= $this->request['id']?>)</div>

                <div class="column">

                    <div id="request-text">
                        <a href="/psrsearch/admin/members/<?= $this->request['member_id']?>"><?= $this->request['name'] ?></a> &lt;<?= $this->request['email']?>&gt;
                        would like the role of:
                    </div>

                    <div class="row center">
                        <div id="role-type">
                            <?= $this->request['type'] ?>
                        </div>
                    </div>

                    <?php if ($this->request['comment']): ?>
                    <div id="request-comment"><?= $this->request['comment'] ?></div>
                    <?php else: ?>
                    <?php endif ?>

                </div>

            </div>

            <div class="card card-5" id="response-card">

                <div id="title">Response</div>


                <div class="column">

                    <div id="response-text">
                        <?php if ($this->request['modified_by']): ?>
                        <a href="/psrsearch/admin/members/<?= $this->request['modified_by']?>"><?= $this->request['mb_name'] ?></a> &lt;<?= $this->request['mb_email']?>&gt;
                        responded on <?= $this->request['modified'] ?>.
                        <?php else: ?>
                        This request was responded to by &lt;unknown&gt; on <?= $this->request['modified'] ?> as:
                        <?php endif ?>
                    </div>

                    <div class="row center">
                    <?php if ($this->request['action'] == 'accepted'): ?>
                    <div class="flex align-center action-accepted" id="action"><?= $this->request['action']?></div>
                    <?php elseif ($this->request['action'] == 'rejected'): ?>
                    <div class="align-center action-rejected" id="action"><?= $this->request['action']?></div>
                    <?php else: ?>
                    <div class="align-center action-cancelled" id="action"><?= $this->request['action']?></div>
                    <?php endif ?>
                    </div>

                    <?php if ($this->request['response']): ?>
                    <div id="response-comment"><?= $this->request['response'] ?></div>
                    <?php else: ?>
                    <?php endif ?>

                    <?php if ($this->request['state'] == 1): ?> 
                    <div id="actions">
                        <button name="action" value="accept-<?= $this->request['member_id'] ?>">Accept</button>
                        <button name="action" value="reject-<?= $this->request['member_id'] ?>">Reject</button> 
                    </div>
                    <?php endif ?>

                </div>

            </div>

        </div>
        <?php endif ?>


        <?php if ($this->request['category'] == 'team'): ?>
        <div class="column" id="request-container">

            <div class="card card-5" id="request-card">

                <div id="title">PSRsearch Role Request (#<?= $this->request['id']?>)</div>

                <div class="column">

                    <div id="request-text">
                        <a href="/psrsearch/admin/members/<?= $this->request['member_id']?>"><?= $this->request['name'] ?></a> &lt;<?= $this->request['email']?>&gt;
                        would like the role of:
                    </div>

                    <div class="row center">
                        <div id="role-type">
                            <?= $this->request['type'] ?>
                        </div>
                    </div>

                    <?php if ($this->request['comment']): ?>
                    <div id="request-comment"><?= $this->request['comment'] ?></div>
                    <?php else: ?>
                    <?php endif ?>

                </div>

            </div>

            <div class="card card-5" id="response-card">

                <div id="title">Response</div>


                <div class="column">

                    <div id="response-text">
                        <?php if ($this->request['modified_by']): ?>
                        <a href="/psrsearch/admin/members/<?= $this->request['modified_by']?>"><?= $this->request['mb_name'] ?></a> &lt;<?= $this->request['mb_email']?>&gt;
                        responded on <?= $this->request['modified'] ?>.
                        <?php else: ?>
                        This request was responded to by &lt;unknown&gt; on <?= $this->request['modified'] ?> as:
                        <?php endif ?>
                    </div>

                    <div class="row center">
                    <?php if ($this->request['action'] == 'accepted'): ?>
                    <div class="flex align-center action-accepted" id="action"><?= $this->request['action']?></div>
                    <?php elseif ($this->request['action'] == 'rejected'): ?>
                    <div class="align-center action-rejected" id="action"><?= $this->request['action']?></div>
                    <?php else: ?>
                    <div class="align-center action-cancelled" id="action"><?= $this->request['action']?></div>
                    <?php endif ?>
                    </div>

                    <?php if ($this->request['response']): ?>
                    <div id="response-comment"><?= $this->request['response'] ?></div>
                    <?php else: ?>
                    <?php endif ?>

                    <?php if ($this->request['state'] == 1): ?> 
                    <div id="actions">
                        <button name="action" value="accept-<?= $this->request['member_id'] ?>">Accept</button>
                        <button name="action" value="reject-<?= $this->request['member_id'] ?>">Reject</button> 
                    </div>
                    <?php endif ?>

                </div>

            </div>

        </div>
        <?php endif ?>

        <?php if ($this->request['category'] == 'survey'): ?>
        <div class="column" id="request-container">

            <div class="card card-5" id="request-card">

                <div id="title">Survey Role Request (#<?= $this->request['id']?>)</div>

                <div class="column">

                    <div id="request-text">
                        <a href="/psrsearch/surveys/<?=$this->request['target_id']?>/members/<?= $this->request['member_id']?>"><?= $this->request['name'] ?></a> &lt;<?= $this->request['email']?>&gt;
                        would like the role of:
                    </div>

                    <div class="row center">
                        <div id="role-type">
                            <?= $this->request['type'] ?>
                        </div>
                    </div>

                    <?php if ($this->request['comment']): ?>
                    <div id="request-comment"><?= $this->request['comment'] ?></div>
                    <?php else: ?>
                    <?php endif ?>

                </div>

            </div>

            <div class="card card-5" id="response-card">

                <div id="title">Response</div>


                <div class="column">

                    <div id="response-text">
                        <?php if ($this->request['modified_by']): ?>
                        <a href="/psrsearch/admin/members/<?= $this->request['modified_by']?>"><?= $this->request['mb_name'] ?></a> &lt;<?= $this->request['mb_email']?>&gt;
                        responded on <?= $this->request['modified'] ?>.
                        <?php else: ?>
                        This request was responded to by &lt;unknown&gt; on <?= $this->request['modified'] ?> as:
                        <?php endif ?>
                    </div>

                    <div class="row center">
                    <?php if ($this->request['action'] == 'accepted'): ?>
                    <div class="flex align-center action-accepted" id="action"><?= $this->request['action']?></div>
                    <?php elseif ($this->request['action'] == 'rejected'): ?>
                    <div class="align-center action-rejected" id="action"><?= $this->request['action']?></div>
                    <?php else: ?>
                    <div class="align-center action-cancelled" id="action"><?= $this->request['action']?></div>
                    <?php endif ?>
                    </div>

                    <?php if ($this->request['response']): ?>
                    <div id="response-comment"><?= $this->request['response'] ?></div>
                    <?php else: ?>
                    <?php endif ?>

                    <?php if ($this->request['state'] == 1): ?> 
                    <div id="actions">
                        <button name="action" value="accept-<?= $this->request['member_id'] ?>">Accept</button>
                        <button name="action" value="reject-<?= $this->request['member_id'] ?>">Reject</button> 
                    </div>
                    <?php endif ?>

                </div>

            </div>

        </div>
        <?php endif ?>
     
    </div>
</div>