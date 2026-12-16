<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

require_once ROOT . '/db/database.php';

require_once ROOT . '/authentication.php';

$dbh = new DatabaseHelper(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);  //cambia DB_PASSWORD in config con la tua password

require_once ROOT . '/data.php';