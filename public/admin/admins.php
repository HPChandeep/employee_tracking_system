<?php
/** Super admin: list, promote and remove admins. */
require __DIR__ . '/../../includes/admin/start.php';
if (!$super) go('admin/');
head('Admins', $u); ?>
<p><a class="chip" href="add-admin.php">Add admin</a></p>
<section><p>Click a name to change its details or password, or to remove it.</p>
<?php foreach (q("SELECT * FROM users WHERE role<>'employee' ORDER BY name") as $x): ?>
<p class="row"><span><a href="edit-user.php?id=<?= $x['id'] ?>"><?= e($x['name']) ?></a><small><?= e($x['email']) ?></small></span>
<?= $x['role'] === 'super' ? 'Super admin' : 'Admin' ?></p><?php endforeach ?></section>
<?php foot();
