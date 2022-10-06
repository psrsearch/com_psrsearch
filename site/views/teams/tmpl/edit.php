<?php

$this->css();
$this->js('teams.js');

?>

<div class="contentpane">

        <header id="content-header">
		<h2 class="light">Edit Team: <u><?= $this->team_name ?></u></h2>

		<div id="content-header-extra">
			<p>
					<a class="icon-add add btn" title="Edit Team" href="/psrsearch/teams/<?= $this->team_id ?>/manage">Manage Members</a>
					<a class="icon-add add btn" title="View Team" href="/psrsearch/teams/<?= $this->team_id ?>">View Team</a>
			</p>
		</div>

	</header>

        <div class="contentpaneopen">

                <?php if ($this->getError()): ?>
                        <p class="error"><?php echo $this->getError() ?></p>
                <?php endif ?>

		<section class="light">
                        <form method="POST">
                                <div class="row">
                                        <fieldset id="teaminfo">
                                                <legend>Team Information</legend>
                                        
                                                <div class="column">
                                                        <div class="column">
                                                                <p>
                                                                Specifiy a name for the team.
                                                                </p>
                                                        </div>

                                                        <div class="column">
                                                                <label for="name">Team name</label>
                                                                <textarea id="name" name="team_name" cols="40" rows="1" required><?=$this->team_name?></textarea>
                                                        </div>

                                                        <div class="column">
                                                                <p>
                                                                Specifiy an alias for this team. This should be a one word name consisting of lowercase 
                                                                letters and digits only. It is used as a short identifier for the team and in URLs.
                                                                </p>
                                                        </div>

                                                        <div class="column">
                                                                <label for="alias">Alias</label>
                                                                <textarea id="alias" name="alias" cols="40" rows="1" required><?=$this->alias?></textarea>
                                                        </div>

                                                        <div class="column">
                                                                <p>
                                                                Specifiy a description for this team. This might be a short paragraph describing this 
                                                                team. It will appear on the team dashboard and team selection pages of this application.
                                                                </p>
                                                        </div>

                                                        <div class="column">
                                                                <label for="description">Description</label>
                                                                <textarea id="description" name="description" cols="40" rows="5" required><?=$this->description?></textarea>
                                                        </div>

                                                </div> 
                                        </fieldset>
                                        
                                        <div class="column">
                                                <fieldset>
                                                        <legend>Organization Information</legend>

                                                        <label for="school-select">Organization Name</label>
                                                        <select required name="school_id" id="school-select" onChange="selectschool(event)">
                                                                <option value="" disabled selected>--Please choose an option--</option>
                                                                <option value="other">-OTHER-</option>
                                                                <?php foreach ($this->schools as $item): ?>
                                                                        <option value="<?= $item['school_id'] ?>" <?php if ($this->school_id == $item['school_id']): ?>selected<?php endif?>><?= $item['schoolname'] ?></option>
                                                                <?php endforeach; ?>
                                                        </select>

                                                        <p>Can't find your organization in the list? <a href="#schoolinfo" onClick="return newschool(event)">Add a new organization.</a></p>

                                                        <div id="schoolinfo" hidden>
                                                                <label for="school-name">Your organization name</label>
                                                                <textarea name="school_name" id="school-name" rows="1" cols="40"><?= $this->school_name ?></textarea>
                                                                <label for="school-address">Your Organization Address</label>
                                                                <textarea name="school_address" id="school-address" rows="3" cols="40""><?= $this->school_address ?></textarea>
                                                        </div>

                                                </fieldset>

                                                <div class="row space-around">
                                                        <fieldset>
                                                                <legend>Select a permission model</legend>

                                                                <div class="row">
                                                                        <input type="radio" id="public" name="discoverability" value="0" <?php if ($this->discoverability == 0): ?>checked<?php endif?>>
                                                                        <label for="public">Public Survey</label>
                                                                </div>

                                                                <div class="row">
                                                                        <input type="radio" id="private" name="discoverability" value="1" <?php if ($this->discoverability == 1): ?>checked<?php endif?>>
                                                                        <label for="private">Private Survey</label>
                                                                </div>
                                                        </fieldset>                                        

                                                        <fieldset>
                                                                <legend>Join Policy</legend>

                                                                <div class="row">
                                                                        <input type="radio" id="public" name="join_policy" value="0" <?php if ($this->join_policy == 0): ?>checked<?php endif?>>
                                                                        <label for="public">Open</label>
                                                                </div>

                                                                <div class="row">
                                                                        <input type="radio" id="public" name="join_policy" value="1" <?php if ($this->join_policy == 1): ?>checked<?php endif?>>
                                                                        <label for="public">Restricted</label>
                                                                </div>

                                                                <div class="row">
                                                                        <input type="radio" id="public" name="join_policy" value="2" <?php if ($this->join_policy == 2): ?>checked<?php endif?>>
                                                                        <label for="public">Invite Only</label>
                                                                </div>

                                                                <div class="row">
                                                                        <input type="radio" id="public" name="join_policy" value="3" <?php if ($this->join_policy == 3): ?>checked<?php endif?>>
                                                                        <label for="public">Closed</label>
                                                                </div>
                                                        </fieldset>
                                                </div>
                                        </div>
                                </div>

                                <div class="row" id="buttons">
                                        <button name="action" value="edit">Submit</button>
                                        <button name="action" value="cancel" formnovalidate>Cancel</button>
				</div>

                                <?php echo Html::input('token'); ?>
                        </form>
                </section>
        </div>
</div>
