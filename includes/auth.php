<?php
/**
 * Login checks and account creation.
 */
// The logged-in user, or null
function me(): ?array {
    if (empty($_SESSION['uid'])) return null;
    return q('SELECT * FROM users WHERE id=?', [$_SESSION['uid']])->fetch() ?: null;
}
// Allow only the listed roles on a page
function need(array $roles): array {
    $u = me();
    if (!$u || !in_array($u['role'], $roles, true)) go('index.php');
    return $u;
}
// Validate and save a new account (password is hashed)
function add_user(string $name, string $email, string $pass, string $role, $dept = null, $project = null): bool {
    $email = strtolower($email);
    if ($name === '' || !preg_match('/^[^@\s]+@gmail\.com$/', $email) || strlen($pass) < 6) {
        flash('Enter a name, a @gmail.com address and a password of 6 or more characters.'); return false;
    }
    if (q('SELECT 1 FROM users WHERE email=?', [$email])->fetch()) { flash('That email is already registered.'); return false; }
    q('INSERT INTO users(name,email,pass,role,dept_id,project_id) VALUES(?,?,?,?,?,?)',
        [$name, $email, password_hash($pass, PASSWORD_DEFAULT), $role, $dept, $project]);
    return true;
}

// Change name, Gmail and (only if typed) password
function update_user(int $id, string $name, string $email, string $pass): bool {
    $email = strtolower($email);
    if ($name === '' || !preg_match('/^[^@\s]+@gmail\.com$/', $email) || ($pass !== '' && strlen($pass) < 6)) {
        flash('Enter a name and a @gmail.com address. A new password needs 6 or more characters.'); return false;
    }
    if (q('SELECT 1 FROM users WHERE email=? AND id<>?', [$email, $id])->fetch()) { flash('That email is used by another account.'); return false; }
    q('UPDATE users SET name=?, email=? WHERE id=?', [$name, $email, $id]);
    if ($pass !== '') q('UPDATE users SET pass=? WHERE id=?', [password_hash($pass, PASSWORD_DEFAULT), $id]);
    return true;
}
