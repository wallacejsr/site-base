<?php
if (!function_exists('get_db_connection')) {
    function get_db_connection($dbName) {
        static $pool = array();
        global $DB_HOST, $DB_USER, $DB_PASS;

        if (isset($pool[$dbName])) {
            return $pool[$dbName];
        }

        $dsn = "mysql:host=" . $DB_HOST . ";dbname=" . $dbName . ";charset=utf8";
        $pdo = new PDO($dsn, $DB_USER, $DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pool[$dbName] = $pdo;
        return $pdo;
    }
}
