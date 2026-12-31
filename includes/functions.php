<?php
/**
 * Small helper functions.
 */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
// Redirect. BASE is the path from the current page back to public/
function go(string $url): void { header('Location: ' . BASE . $url); exit; }
function post(string $k): string { return trim((string)($_POST[$k] ?? '')); }
// One-time message shown on the next page
function flash(string $m): void { $_SESSION['flash'] = $m; }
// CSRF token: stops other websites submitting our forms
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function token(): string { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }
function check_csrf(): void {
    if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) { http_response_code(403); exit('Session expired. Go back and reload the page.'); }
}
// Seconds to '2h 5m', and seconds to money
function hm(int $s): string { return intdiv($s, 3600) . 'h ' . intdiv($s % 3600, 60) . 'm'; }
function money(int $s): string { return '$' . number_format($s / 3600 * RATE, 2); }
