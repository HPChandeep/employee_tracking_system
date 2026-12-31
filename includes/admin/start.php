<?php
/** Loaded first by every admin page: login check, form handling, shared data. */
const BASE = '../';
require __DIR__ . '/../bootstrap.php';
$u = need(['admin','super']);
$super = $u['role'] === 'super';
$emp = (int)($_GET['emp'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') require __DIR__ . '/actions.php';

$depts = q('SELECT * FROM departments ORDER BY name')->fetchAll();
$projects = q('SELECT p.*, d.name dept FROM projects p JOIN departments d ON d.id=p.dept_id ORDER BY d.name, p.name')->fetchAll();
$emps = q("SELECT u.*, d.name dept, p.name project FROM users u JOIN departments d ON d.id=u.dept_id
           LEFT JOIN projects p ON p.id=u.project_id WHERE u.role='employee' ORDER BY u.name")->fetchAll();

// Department/project dropdown, with the current choice selected
function place_select(array $depts, array $projects, string $current = ''): void {
    echo '<label for="place">Department and project</label><select id="place" name="place">';
    foreach ($depts as $d) {
        $list = [$d['id'] . ':0' => $d['name'] . ' (no project)'];
        foreach ($projects as $p) if ($p['dept_id'] == $d['id']) $list[$d['id'] . ':' . $p['id']] = $d['name'] . ' / ' . $p['name'];
        foreach ($list as $v => $label) echo '<option value="' . $v . '"' . ($v === $current ? ' selected' : '') . '>' . e($label) . '</option>';
    }
    echo '</select>';
}

// A button that posts one action
function act(string $action, int $id, string $label, string $confirm = ''): void {
    echo '<form method="post"' . ($confirm ? ' data-confirm="' . e($confirm) . '"' : '') . '>' . token()
       . '<input type="hidden" name="action" value="' . $action . '"><input type="hidden" name="id" value="' . $id . '"><button class="btn-' . $action . '">' . $label . '</button></form>';
}
