<?php
/**
 * Handles every admin form submission.
 */
check_csrf();
$a = post('action'); $id = (int)post('id');
// Departments and projects
if ($a === 'dept' && post('name') !== '') q('INSERT IGNORE INTO departments(name) VALUES(?)', [post('name')]);
if ($a === 'project' && post('name') !== '') q('INSERT INTO projects(name,dept_id) VALUES(?,?)', [post('name'), (int)post('dept')]);
// New employee
if ($a === 'employee') {
    // "place" is department:project, project 0 = not assigned
    [$d, $p] = array_pad(explode(':', post('place')), 2, 0);
    $ok = (int)$p ? q('SELECT 1 FROM projects WHERE id=? AND dept_id=?', [(int)$p, (int)$d])->fetch() : true;
    if ($ok && add_user(post('name'), post('email'), post('password'), 'employee', (int)$d, (int)$p ?: null)) flash('Employee added.');
}
// Send tasks: each new line (Enter) becomes one task
if ($a === 'tasks') {
    $n = 0;
    foreach (preg_split('/\R/', post('text')) as $line) {
        if (($line = trim($line)) !== '') { q('INSERT INTO tasks(user_id,title,day) VALUES(?,?,?)', [$emp, $line, post('day') ?: date('Y-m-d')]); $n++; }
    }
    flash("$n task(s) sent.");
}
// Edit or delete a task
if ($a === 'edit' && post('title') !== '') q('UPDATE tasks SET title=? WHERE id=?', [post('title'), $id]);
if ($a === 'delete') q('DELETE FROM tasks WHERE id=?', [$id]);
// Rename or delete departments and projects
$name = post('name');
if (($a === 'dept_edit' || $a === 'project_edit') && $name !== '') {
    $table = $a === 'dept_edit' ? 'departments' : 'projects';
    if ($table === 'departments' && q('SELECT 1 FROM departments WHERE name=? AND id<>?', [$name, $id])->fetch()) flash('That department name already exists.');
    else { q("UPDATE $table SET name=? WHERE id=?", [$name, $id]); flash('Saved.'); }
}
if ($a === 'dept_del') {
    // A department that is still in use cannot be deleted
    if (q('SELECT 1 FROM users WHERE dept_id=? UNION SELECT 1 FROM projects WHERE dept_id=?', [$id, $id])->fetch())
        flash('Move its employees and delete its projects first.');
    else { q('DELETE FROM departments WHERE id=?', [$id]); flash('Department deleted.'); }
}
if ($a === 'project_del') {
    q('UPDATE users SET project_id=NULL WHERE project_id=?', [$id]);
    q('DELETE FROM projects WHERE id=?', [$id]);
    flash('Project deleted. Its employees are now not assigned.');
}
if ($a === 'fire') { q("DELETE FROM users WHERE id=? AND role='employee'", [$id]); flash('Employee deleted.'); }

// Edit an account. Admin accounts: only a super admin, or the owner
if ($a === 'user_edit') {
    $t = q('SELECT * FROM users WHERE id=?', [$id])->fetch();
    if ($t && ($t['role'] === 'employee' || $super || $id === (int)$u['id']) && update_user($id, $name, post('email'), post('password'))) {
        if ($t['role'] === 'employee') {
            [$d, $p] = array_map('intval', array_pad(explode(':', post('place')), 2, 0));
            $ok = $p ? q('SELECT 1 FROM projects WHERE id=? AND dept_id=?', [$p, $d])->fetch() : q('SELECT 1 FROM departments WHERE id=?', [$d])->fetch();
            if ($ok) q('UPDATE users SET dept_id=?, project_id=? WHERE id=?', [$d, $p ?: null, $id]);
        }
        flash('Changes saved.');
    }
}

// Super admin only
if ($super) {
    if ($a === 'admin' && add_user($name, post('email'), post('password'), 'admin')) flash('Admin added.');
    if ($id !== (int)$u['id']) {
        if ($a === 'promote') q("UPDATE users SET role='super' WHERE id=? AND role='admin'", [$id]);
        if ($a === 'demote') q("UPDATE users SET role='admin' WHERE id=? AND role='super'", [$id]);
        if ($a === 'remove') q("DELETE FROM users WHERE id=? AND role<>'employee'", [$id]);
    }
}

// Go back to the same page, or to the list after deleting a person
$back = basename($_SERVER['SCRIPT_NAME']) . (empty($_SERVER['QUERY_STRING']) ? '' : '?' . $_SERVER['QUERY_STRING']);
if ($a === 'fire' && basename($_SERVER['SCRIPT_NAME']) !== 'department.php') $back = 'employees.php';
if ($a === 'remove') $back = 'admins.php';
go("admin/$back");
