<?php
// db.php
$DB_HOST = '127.0.0.1';   // WAMP default localhost
$DB_USER = 'root';        // WAMP default username
$DB_PASS = '';            // WAMP default password (blank)
$DB_NAME = 'student_portal'; // neenga import panniruntha DB name

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($mysqli->connect_errno) {
    die("DB connect failed: " . $mysqli->connect_error);
}

// UTF8 charset set pannitu queries proper-a work aagum
$mysqli->set_charset('utf8mb4');
?>
