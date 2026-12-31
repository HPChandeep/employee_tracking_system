<?php
/** Add and list departments. */
require __DIR__ . '/../../includes/admin/start.php';
head('Departments', $u); ?>
<section><form method="post" class="row"><?= token() ?><input type="hidden" name="action" value="dept">
<input class="grow" name="name" placeholder="New department name" required><button>Add department</button></form></section>
<section><?php foreach ($depts as $r): ?><div class="row">
<span><b><a href="department.php?id=<?= $r['id'] ?>"><?= e($r['name']) ?></a></b><small><?= count(array_filter($emps, fn($x) => $x['dept_id'] == $r['id'])) ?> employees</small></span>
<details><summary>Edit</summary><form method="post" class="row"><?= token() ?><input type="hidden" name="action" value="dept_edit"><input type="hidden" name="id" value="<?= $r['id'] ?>">
<input name="name" value="<?= e($r['name']) ?>" aria-label="New name" required><button>Save</button></form></details>
<?php act('dept_del', $r['id'], 'Delete', 'Delete this department?'); ?></div><?php endforeach; if (!$depts) echo '<p>No departments yet.</p>'; ?></section>
<?php foot();
