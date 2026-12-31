<?php
/** One department: its projects, employees and task links. */
require __DIR__ . '/../../includes/admin/start.php';
$id = (int)($_GET['id'] ?? 0);
$dept = null;
foreach ($depts as $d) if ((int)$d['id'] === $id) $dept = $d;
if (!$dept) go('admin/departments.php');

// Group 0 holds employees who are not assigned to a project
$groups = [0 => 'Not assigned to a project'];
foreach ($projects as $p) if ((int)$p['dept_id'] === $id) $groups[(int)$p['id']] = $p['name'];
head($dept['name'], $u); ?>
<p><a href="departments.php">Back to departments</a></p>
<section><h2>Add project</h2><form method="post" class="row"><?= token() ?><input type="hidden" name="action" value="project"><input type="hidden" name="dept" value="<?= $id ?>">
<input class="grow" name="name" placeholder="Project name" required><button>Add project</button></form></section>

<?php foreach ($groups as $pid => $pname): ?>
<section><h2><?= e($pname) ?></h2>
<?php if ($pid): ?><div class="row">
<details><summary>Edit project</summary><form method="post" class="row"><?= token() ?><input type="hidden" name="action" value="project_edit"><input type="hidden" name="id" value="<?= $pid ?>">
<input name="name" value="<?= e($pname) ?>" aria-label="Project name" required><button>Save</button></form></details>
<?php act('project_del', $pid, 'Delete project', 'Delete this project? Its employees become not assigned.'); ?></div><?php endif ?>

<?php foreach ($emps as $x): if ((int)$x['dept_id'] !== $id || (int)$x['project_id'] !== $pid) continue; ?>
<div class="row"><span><?= e($x['name']) ?><small><?= e($x['email']) ?></small></span>
<a class="chip" href="employee.php?emp=<?= $x['id'] ?>">Tasks and progress</a> <a href="edit-user.php?id=<?= $x['id'] ?>">Edit</a>
<?php act('fire', $x['id'], 'Delete', 'Delete this employee and all their tasks and time records?'); ?></div>
<?php endforeach ?>

<details><summary>Add employee here</summary><form method="post" class="stack"><?= token() ?><input type="hidden" name="action" value="employee">
<input type="hidden" name="place" value="<?= $id . ':' . $pid ?>">
<input name="name" placeholder="Full name" required><input type="email" name="email" placeholder="Gmail address" required>
<input type="password" name="password" placeholder="Password (6 or more characters)" minlength="6" required autocomplete="new-password"><button>Add employee</button></form></details>
</section>
<?php endforeach; foot();
