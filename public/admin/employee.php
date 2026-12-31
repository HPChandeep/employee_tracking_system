<?php
/** One employee: progress, send, edit and delete tasks. */
require __DIR__ . '/../../includes/admin/start.php';
$sel = null;
foreach ($emps as $x) if ((int)$x['id'] === $emp) $sel = $x;
if (!$sel) go('admin/employees.php');
head($sel['name'], $u); ?>
<p><a href="employees.php">Back to employees</a> | <a href="edit-user.php?id=<?= $emp ?>">Edit name, Gmail or password</a></p>
<p><?= e($sel['email'] . ', ' . $sel['dept'] . ', ' . ($sel['project'] ?: 'no project')) ?></p>
<?php progress($emp) ?>
<section><h2>Send tasks</h2>
<form method="post" class="stack"><?= token() ?><input type="hidden" name="action" value="tasks">
<textarea name="text" rows="5" placeholder="One task per line. Press Enter to start the next task." required></textarea>
<input type="date" name="day" value="<?= date('Y-m-d') ?>" required><button>Send tasks</button></form></section>
<section><h2>Tasks</h2>
<?php foreach (q('SELECT * FROM tasks WHERE user_id=? ORDER BY day DESC,id DESC LIMIT 100', [$emp]) as $t): ?>
<div class="row"><form method="post" class="row grow"><?= token() ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?= $t['id'] ?>">
<input name="title" value="<?= e($t['title']) ?>" required><button>Save</button></form>
<small><?= e($t['day'] . ', ' . $t['status']) ?></small><?php act('delete', $t['id'], 'Delete', 'Delete this task?') ?></div>
<?php endforeach ?></section>
<section><h2>Extra work reported</h2>
<?php foreach (q('SELECT * FROM extras WHERE user_id=? ORDER BY day DESC,start LIMIT 50', [$emp]) as $x): ?>
<p class="row"><span><?= e($x['title']) ?></span><?= e($x['day'] . ', ' . $x['start'] . ' to ' . $x['finish']) ?></p><?php endforeach ?></section>
<?php act('fire', $emp, 'Delete this employee', 'Delete this employee and all their tasks and time records?');
foot();
