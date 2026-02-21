<?php
require_once __DIR__ . '/include/functions/header.php';
?>
<!doctype html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Perf Test</title>
	<style>
		body { font-family: Arial, sans-serif; margin: 20px; }
		nav a { margin-right: 10px; }
		.card { border: 1px solid #ddd; padding: 12px; margin: 12px 0; }
		table { width: 100%; border-collapse: collapse; }
		th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
	</style>
</head>
<body>
	<nav>
		<a href="?p=news">News</a>
		<a href="?p=players">Players</a>
	</nav>
	<?php include __DIR__ . '/pages/' . $page . '.php'; ?>
</body>
</html>
