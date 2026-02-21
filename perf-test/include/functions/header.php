<?php
session_start();

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../../include/classes/user.php';
require_once __DIR__ . '/basic.php';

$database = new USER($host, $user, $password);

$page = isset($_GET['p']) ? $_GET['p'] : 'news';
if (!in_array($page, array('news', 'players'), true)) {
	$page = 'news';
}
