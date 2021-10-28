<?php

use \Components\Psrsearch\Helpers;

$this->css();

$pageNav = $this->pagination( $this->total, $this->filters['offset'], $this->filters['limit']);
$pageNav->setAdditionalUrlParam('sortby', $this->filters['sortby']);
$pageNav->setAdditionalUrlParam('search', $this->filters['search']);

?>

<?php Helpers\Html::psrsearch_navbar('admin'); ?>

<div class="contentpane">
        <div class="content-header">
                <h2>Admin</h2>
		<?php Helpers\Html::admin_navbar('members') ?>
        </div>

        <div class="contentpaneopen">

		<section class="flex light column">
			<div class="row space-between">
				<h3><?= $this->total ?> Members</h3>
			</div>

			<div class="divider"></div>

			<div class="flex row space-between">
				<form method="GET">
				<div>
					<label for="search">Name: </label>
					<input type="text" id="search" name="q" value="<?= $this->filters['search']?>">
					<button>Search</button>
				</div>
				</form>
				<button><a href="/psrsearch/admin/members/create">Create Member</a></button>
			</div>
		</section>

		<section class="flex light column">
			<div class="row space-between">
				<h3>Members</h3>
			</div>

			<div class="divider"></div>

			<div class="flex column">
				<form> <?= $pageNav->render() ?> </form>

				<table class="admin">
					<tr>
						<th class="<?= ($this->filters['sortby'] == 'name') ? "sortby" : "" ?>">Name</th>
						<th class="<?= ($this->filters['sortby'] == 'lastname') ? "sortby" : "" ?>">Last Name</th>
						<th class="<?= ($this->filters['sortby'] == 'firstname') ? "sortby" : "" ?>">First Name</th>
						<th class="<?= ($this->filters['sortby'] == 'email') ? "sortby" : "" ?>">E-mail</th>
						<th>Action</th>
					</tr>
					<?php foreach($this->members as $item): ?>
					<tr>
						<td><a href="/psrsearch/admin/members/<?= $item['member_id']?>"><?= $item['firstname'] ?> <?= $item['lastname'] ?></a></td>
						<td><?= $item['lastname'] ?></td>
						<td><?= $item['firstname'] ?> </td>
						<td><?= $item['email'] ?></td>
	
						<?php if ($item['user_id']): ?>
						<td><a href="">Unlink</a></td>
						<?php else: ?>
						<td><a href="">Link</a></td>
						<?php endif ?>
					</tr>
					<?php endforeach ?>
				</table>

				<form> <?= $pageNav->render() ?> </form>
			</div>
		</section>
	</div>
</div>

