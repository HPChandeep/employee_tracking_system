<?php
/** Add and list projects. */
require __DIR__ . '/../../includes/admin/start.php';
head('Projects', $u); ?>
<section><?php if ($depts): ?><form method="post" class="row"><?= token() ?><input type="hidden" name="action" value="project">
<select name="dept"><?php foreach ($depts as $d) echo '<option value="' . $d['id'] . '">' . e($d['name']) . '</option>'; ?></select>
<input class="grow" name="name" placeholder="New project name" required><button>Add project</button></form>
<?php else: ?><p><a href="departments.php">Add a department first.</a></p><?php endif ?></section>
<section><?php foreach ($projects as $r): ?><div class="row">
<span><b><?= e($r['name']) ?></b><small><?= e($r['dept']) ?>, <?= count(array_filter($emps, fn($x) => $x['project_id'] == $r['id'])) ?> employees</small></span>
<details><summary>Edit</summary><form method="post" class="row"><?= token() ?><input type="hidden" name="action" value="project_edit"><input type="hidden" name="id" value="<?= $r['id'] ?>">
<input name="name" value="<?= e($r['name']) ?>" aria-label="New name" required><button>Save</button></form></details>
<?php act('project_del', $r['id'], 'Delete', 'Delete this project? Its employees become not assigned.'); ?></div><?php endforeach; if (!$projects) echo '<p>No projects yet.</p>'; ?></section>
<?php foot();
