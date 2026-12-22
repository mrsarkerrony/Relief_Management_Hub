<?php
// XAMPP MySQL defaults. Change these if your group uses other settings.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli('127.0.0.1', 'root', '', 'relief_regi_db', 3306);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(503);
    exit('Database unavailable. Start MySQL in XAMPP and import victim.sql in phpMyAdmin. Check victim_db.php if your port or password differs.');
}
