<?php
/** Searchable employee list. */
require __DIR__ . '/../../includes/admin/start.php';
head('Employees', $u); ?>
<section><input data-search type="search" placeholder="Search name, department or project" aria-label="Search employees">
<div class="scroll"><table data-list><tr><th>Name</th><th>Department</th><th>Project</th><th></th></tr>
<?php foreach ($emps as $x): ?><tr><td><a href="edit-user.php?id=<?= $x['id'] ?>"><?= e($x['name']) ?></a><small><?= e($x['email']) ?></small></td><td><?= e($x['dept']) ?></td>
<td><?= e($x['project'] ?: 'Not assigned') ?></td><td><a class="chip" href="employee.php?emp=<?= $x['id'] ?>">Tasks and progress</a>
<a class="chip" href="edit-user.php?id=<?= $x['id'] ?>">Edit</a>
<?php act('fire', $x['id'], 'Delete', 'Delete this employee and all their tasks and time records?'); ?></td></tr><?php endforeach ?></table></div>
<?php if (!$emps) echo '<p><a href="add-employee.php">Add your first employee.</a></p>'; ?></section>
<?php foot();
