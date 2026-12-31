<?php
/**
 * Shared page top (head) and bottom (foot).
 */
function head(string $title, ?array $u = null): void {
    $admin = $u && $u['role'] !== 'employee';
    $menu = ['index.php'=>'Dashboard', 'departments.php'=>'Departments', 'projects.php'=>'Projects',
             'employees.php'=>'Employees', 'add-employee.php'=>'Add employee'];
    if ($admin && $u['role'] === 'super') $menu += ['admins.php'=>'Admins', 'add-admin.php'=>'Add admin'];
    $page = basename($_SERVER['SCRIPT_NAME']); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#0b2f25"><title><?= e($title) ?></title>
<link rel="manifest" href="<?= BASE ?>manifest.json">
<link rel="stylesheet" href="<?= BASE ?>assets/css/style.css"></head><body class="<?= $admin ? 'admin' : '' ?>">
<header><div class="brand"><img src="<?= BASE ?>assets/images/logo.jpg" alt="Company logo"><b>Employee Tracking</b></div>
<?php if ($admin): ?><nav><?php foreach ($menu as $file => $label): ?>
<a href="<?= $file ?>"<?= $page === $file ? ' aria-current="page"' : '' ?>><?= $label ?></a><?php endforeach ?></nav><?php endif ?>
<?php if ($u): ?><form class="who" method="post" action="<?= BASE ?>index.php"><?= token() ?><?php if ($admin): ?><a href="edit-user.php?id=<?= $u['id'] ?>" title="Edit my account"><?= e($u['name']) ?></a><?php else: ?><span><?= e($u['name']) ?></span><?php endif ?><button name="logout" value="1">Log out</button></form><?php endif ?>
</header><main>
<?php if ($admin) echo '<h1>' . e($title) . '</h1>';
    if (!empty($_SESSION['flash'])) { echo '<p class="flash">' . e($_SESSION['flash']) . '</p>'; unset($_SESSION['flash']); }
}

// Page bottom
function foot(): void { echo '</main><script src="' . BASE . 'assets/js/app.js"></script></body></html>'; }
