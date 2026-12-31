<?php
/** Edit one account: employee, admin or your own. */
require __DIR__ . '/../../includes/admin/start.php';
$id = (int)($_GET['id'] ?? 0);
$t = q('SELECT * FROM users WHERE id=?', [$id])->fetch();
$self = $id === (int)$u['id'];
if (!$t || ($t['role'] !== 'employee' && !$super && !$self)) go('admin/');
head('Edit ' . $t['name'], $u); ?>
<p><a href="<?= $t['role'] === 'employee' ? 'employees.php' : ($super ? 'admins.php' : 'index.php') ?>">Back</a></p>
<section class="narrow"><form method="post" class="stack"><?= token() ?><input type="hidden" name="action" value="user_edit"><input type="hidden" name="id" value="<?= $id ?>">
<label for="n">Full name</label><input id="n" name="name" value="<?= e($t['name']) ?>" required>
<label for="m">Gmail address</label><input id="m" type="email" name="email" value="<?= e($t['email']) ?>" required>
<label for="pw">New password (leave empty to keep the current one)</label><input id="pw" type="password" name="password" minlength="6" autocomplete="new-password">
<label><input type="checkbox" data-show="pw"> Show password</label>
<?php if ($t['role'] === 'employee') place_select($depts, $projects, $t['dept_id'] . ':' . (int)$t['project_id']); ?>
<button>Save changes</button></form></section>
<?php if ($t['role'] === 'employee') act('fire', $id, 'Delete employee', 'Delete this employee and all their tasks and time records?');
elseif ($super && !$self) {
    if ($t['role'] === 'admin') act('promote', $id, 'Make super admin', 'Give this person full control?');
    else act('demote', $id, 'Change to normal admin', 'Remove super admin rights?');
    act('remove', $id, 'Remove admin', 'Remove this admin account?');
}
foot();
