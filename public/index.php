<?php
/**
 * Employee dashboard: today's tasks, extra work and progress.
 */
const BASE = '../';
require __DIR__ . '/../../includes/bootstrap.php';
$u = need(['employee']);
$today = date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    // Mark a task, or save extra work
    if (isset($_POST['status']) && in_array($_POST['status'], ['done','not done','ignored'], true)) {
        q('UPDATE tasks SET status=? WHERE id=? AND user_id=?', [$_POST['status'], (int)post('task'), $u['id']]);
    } elseif (isset($_POST['extra'])) {
        if (post('title') !== '' && post('start') !== '' && post('finish') > post('start')) {
            q('INSERT INTO extras(user_id,title,day,start,finish) VALUES(?,?,?,?,?)', [$u['id'], post('title'), $today, post('start'), post('finish')]);
            flash('Extra task added.');
        } else flash('The end time must be later than the start time.');
    }
    go('employee/');
}
// Today's tasks plus older unfinished ones
$tasks = q("SELECT * FROM tasks WHERE user_id=? AND (day=? OR (day<? AND status IN ('pending','not done'))) ORDER BY day,id", [$u['id'], $today, $today])->fetchAll();
$extras = q('SELECT * FROM extras WHERE user_id=? AND day=? ORDER BY start', [$u['id'], $today])->fetchAll();

head('My tasks', $u); ?>
<!-- Task list. data-signal switches on activity tracking -->
<section data-signal="<?= csrf() ?>"><h2>Today’s tasks</h2>
<?php if (!$tasks) echo '<p>No tasks yet. Reload to check for new ones.</p>'; foreach ($tasks as $t): ?>
<form method="post" class="row"><?= token() ?><input type="hidden" name="task" value="<?= $t['id'] ?>">
<span><?= e($t['title']) ?><small><?= e($t['day']) ?>, <?= e($t['status']) ?></small></span>
<?php foreach (['done'=>'Done','not done'=>'Not done','ignored'=>'Ignore'] as $v=>$label): ?>
<button name="status" value="<?= $v ?>" class="<?= $t['status'] === $v ? 'on' : '' ?>"><?= $label ?></button><?php endforeach ?>
</form><?php endforeach ?>
</section>
<!-- Extra tasks added with the + button -->
<section><h2>Extra work <button type="button" data-toggle="extra" aria-label="Add extra task">+</button></h2>
<form method="post" id="extra" class="stack" hidden><?= token() ?>
<textarea name="title" placeholder="Note or additional task" required></textarea>
<label>Start <input type="time" name="start" required></label><label>End <input type="time" name="finish" required></label>
<button name="extra" value="1">Save task</button></form>
<?php foreach ($extras as $x): ?><p class="row"><span><?= e($x['title']) ?></span><?= e($x['start'] . ' to ' . $x['finish']) ?></p><?php endforeach ?>
</section>
<p><button type="button" data-toggle="progress">See my daily progress</button></p>
<div id="progress" hidden><?php progress($u['id']) ?></div>
<?php foot();
