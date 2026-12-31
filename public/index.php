<?php
/**
 * Login, logout and first-time super admin setup.
 */
const BASE = '';
require __DIR__ . '/../includes/bootstrap.php';
$setup = !q("SELECT 1 FROM users WHERE role='super'")->fetch();
$admin = isset($_GET['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    if (isset($_POST['logout'])) {
        if (!empty($_SESSION['uid'])) q('UPDATE time_log SET last=NULL WHERE user_id=?', [$_SESSION['uid']]);
        $_SESSION = []; session_destroy(); go('index.php');
    }
    // First run: create the super admin
    if ($setup) {
        if (add_user(post('name'), post('email'), post('password'), 'super')) flash('Super admin created. Log in now.');
        go('index.php?admin=1');
    }
    // Employees and admins each use their own login form
    $u = q('SELECT * FROM users WHERE email=?', [strtolower(post('email'))])->fetch();
    if ($u && password_verify(post('password'), $u['pass']) && ($admin ? $u['role'] !== 'employee' : $u['role'] === 'employee')) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id'];
        q('UPDATE time_log SET last=NULL WHERE user_id=?', [$u['id']]);
        go($admin ? 'admin/' : 'employee/');
    }
    flash('Wrong email or password for this login.');
    go('index.php' . ($admin ? '?admin=1' : ''));
}
if ($u = me()) go($u['role'] === 'employee' ? 'employee/' : 'admin/');

head('Log in'); ?>
<section class="login">
<img src="assets/images/logo.jpg" alt="Logo">
<h1><?= $setup ? 'Create the super admin' : ($admin ? 'Admin login' : 'Employee login') ?></h1>
<form method="post" class="stack"><?= token() ?>
<?php if ($setup): ?><input name="name" placeholder="Your name" required><?php endif ?>
<input type="email" name="email" placeholder="Gmail address" required>
<input type="password" name="password" placeholder="Password" minlength="6" required>
<button><?= $setup ? 'Create account' : 'Log in' ?></button></form>
<?php if (!$setup): ?><p><a href="index.php<?= $admin ? '' : '?admin=1' ?>"><?= $admin ? 'Employee login' : 'Admin login' ?></a></p><?php endif ?>
</section>
<?php foot();
