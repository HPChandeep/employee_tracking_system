<?php
/**
 * Database connection (MySQL).
 */
try {
    $db = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    try {
        $db->exec('USE `' . DB_NAME . '`');
    } catch (PDOException $x) {
        // First run: create the database and tables from the .sql file
        $sql = preg_replace('/^--.*$/m', '', file_get_contents(__DIR__ . '/../database/employee_tracker.sql'));
        $sql = str_replace('employee_tracker', DB_NAME, $sql);
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) $db->exec($statement);
    }
} catch (PDOException $x) {
    exit('Cannot connect to MySQL. Start MySQL and check the settings in config/config.php.');
}

// Run a prepared query (protects against SQL injection)
function q(string $sql, array $p = []): PDOStatement { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
