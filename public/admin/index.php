<?php
/** Dashboard: totals and what each employee did today. */
require __DIR__ . '/../../includes/admin/start.php';
$rows = q("SELECT u.id, u.name, COALESCE(t.active,0) active, COALESCE(t.rest,0) rest,
  (SELECT COUNT(*) FROM tasks k WHERE k.user_id=u.id AND k.day=CURDATE()) total,
  (SELECT COUNT(*) FROM tasks k WHERE k.user_id=u.id AND k.day=CURDATE() AND k.status='done') done
  FROM users u LEFT JOIN time_log t ON t.user_id=u.id AND t.day=? WHERE u.role='employee' ORDER BY u.name", [date('Y-m-d')])->fetchAll();
head('Dashboard', $u); ?>
<div class="cards">
<a href="departments.php"><b><?= count($depts) ?></b>Departments</a>
<a href="projects.php"><b><?= count($projects) ?></b>Projects</a>
<a href="employees.php"><b><?= count($emps) ?></b>Employees</a>
<a href="employees.php"><b><?= money(array_sum(array_column($rows, 'active'))) ?></b>Earned today</a></div>
<section><h2>Today</h2><div class="scroll"><table><tr><th>Employee</th><th>Worked</th><th>Rest</th><th>Earned</th><th>Tasks done</th></tr>
<?php foreach ($rows as $r): ?><tr><td><a href="employee.php?emp=<?= $r['id'] ?>"><?= e($r['name']) ?></a></td><td><?= hm($r['active']) ?></td><td><?= hm($r['rest']) ?></td>
<td><?= money($r['active']) ?></td><td><?= $r['done'] ?> of <?= $r['total'] ?></td></tr><?php endforeach ?></table></div>
<?php if (!$rows) echo '<p>No employees yet. Add a department first, then an employee.</p>'; ?></section>
<?php foot();
