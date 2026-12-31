<?php /** Admin view of one employee: progress, send tasks, task list. */ ?>
<p><a href="index.php">Back to all employees</a></p>
<h1><?= e($sel['name']) ?></h1><p><?= e($sel['email']) ?>, <?= e($sel['project'] ?: 'no project') ?></p>
<?php progress($emp) ?>
<section><h2>Send tasks</h2>
<form method="post" class="stack"><?= token() ?><input type="hidden" name="action" value="tasks">
<textarea name="text" rows="5" placeholder="One task per line. Press Enter to start the next task." required></textarea>
<input type="date" name="day" value="<?= date('Y-m-d') ?>" required><button>Send tasks</button></form></section>
<section><h2>Tasks</h2>
<?php foreach (q('SELECT * FROM tasks WHERE user_id=? ORDER BY day DESC,id DESC LIMIT 100', [$emp]) as $t): ?>
<div class="row"><form method="post" class="row grow"><?= token() ?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?= $t['id'] ?>">
<input name="title" value="<?= e($t['title']) ?>" required><button>Save</button></form>
<small><?= e($t['day'] . ', ' . $t['status']) ?></small><?php act('delete', $t['id'], 'Delete', true) ?></div>
<?php endforeach ?></section>
<section><h2>Extra work reported</h2>
<?php foreach (q('SELECT * FROM extras WHERE user_id=? ORDER BY day DESC,start LIMIT 50', [$emp]) as $x): ?>
<p class="row"><span><?= e($x['title']) ?></span><?= e($x['day'] . ', ' . $x['start'] . ' to ' . $x['finish']) ?></p><?php endforeach ?></section>
<?php if ($super): act('fire', $emp, 'Delete this employee', true); endif;
