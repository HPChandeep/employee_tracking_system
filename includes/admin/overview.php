<?php /** Admin home: departments, projects, employees and admins. */ ?>
<section><h2>Departments, projects and employees</h2>
<?php foreach ($depts as $d): ?><h3><?= e($d['name']) ?></h3>
<?php $groups = [0 => 'Not assigned to a project'];
foreach ($projects as $p) if ($p['dept_id'] == $d['id']) $groups[$p['id']] = $p['name'];
foreach ($groups as $pid => $pname): ?><p class="row"><span><?= e($pname) ?></span>
<?php foreach ($emps as $x) if ($x['dept_id'] == $d['id'] && (int)$x['project_id'] === $pid) echo '<a class="chip" href="index.php?emp=' . $x['id'] . '">' . e($x['name']) . '</a>'; ?>
</p><?php endforeach; endforeach; if (!$depts) echo '<p>Start by adding a department below.</p>'; ?></section>
<section><h2>Add department</h2><form method="post" class="stack"><?= token() ?><input type="hidden" name="action" value="dept">
<input name="name" placeholder="Department name" required><button>Add department</button></form></section>
<?php if ($depts): ?>
<section><h2>Add project</h2><form method="post" class="stack"><?= token() ?><input type="hidden" name="action" value="project">
<select name="dept"><?php foreach ($depts as $d) echo '<option value="' . $d['id'] . '">' . e($d['name']) . '</option>'; ?></select>
<input name="name" placeholder="Project name" required><button>Add project</button></form></section>
<section><h2>Add employee</h2><form method="post" class="stack"><?= token() ?><input type="hidden" name="action" value="employee">
<select name="place"><?php foreach ($depts as $d) { echo '<option value="' . $d['id'] . ':0">' . e($d['name']) . ' (no project)</option>';
foreach ($projects as $p) if ($p['dept_id'] == $d['id']) echo '<option value="' . $d['id'] . ':' . $p['id'] . '">' . e($d['name'] . ' / ' . $p['name']) . '</option>'; } ?></select>
<input name="name" placeholder="Name" required><input type="email" name="email" placeholder="Gmail address" required>
<input type="password" name="password" placeholder="Password" minlength="6" required autocomplete="new-password"><button>Add employee</button></form></section>
<?php endif; if ($super): ?>
<section><h2>Admins</h2>
<?php foreach (q("SELECT * FROM users WHERE role!='employee' ORDER BY name") as $x): ?>
<div class="row"><span><?= e($x['name']) ?><small><?= e($x['email']) ?>, <?= $x['role'] === 'super' ? 'super admin' : 'admin' ?></small></span>
<?php if ($x['id'] != $u['id']) { if ($x['role'] === 'admin') act('promote', $x['id'], 'Make super admin', true); act('remove', $x['id'], 'Remove', true); } ?></div>
<?php endforeach ?>
<form method="post" class="stack"><?= token() ?><input type="hidden" name="action" value="admin">
<input name="name" placeholder="Name" required><input type="email" name="email" placeholder="Gmail address" required>
<input type="password" name="password" placeholder="Password" minlength="6" required autocomplete="new-password"><button>Add admin</button></form></section>
<?php endif; ?>
