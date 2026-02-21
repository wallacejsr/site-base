<?php
function countOnlinePlayers_minute($m)
{
	global $database;
	$stmt = $database->runQueryPlayer("SELECT count(*) FROM player WHERE DATE_SUB(NOW(), INTERVAL ? MINUTE) < last_play");
	$stmt->bindParam(1, $m, PDO::PARAM_INT);
	$stmt->execute();
	return (int)$stmt->fetchColumn();
}

function countOnlinePlayers_days($d)
{
	global $database;
	$stmt = $database->runQueryPlayer("SELECT count(*) FROM player WHERE DATE_SUB(NOW(), INTERVAL ? DAY) < last_play");
	$stmt->bindParam(1, $d, PDO::PARAM_INT);
	$stmt->execute();
	return (int)$stmt->fetchColumn();
}

function getAccountsTotalNumber()
{
	global $database;
	$stmt = $database->runQueryAccount("SELECT count(*) FROM account");
	$stmt->execute();
	return (int)$stmt->fetchColumn();
}

function getCharsTotalNumber()
{
	global $database;
	$stmt = $database->runQueryPlayer("SELECT count(*) FROM player");
	$stmt->execute();
	return (int)$stmt->fetchColumn();
}

function getGuildsTotalNumber()
{
	global $database;
	$stmt = $database->runQueryPlayer("SELECT count(*) FROM guild");
	$stmt->execute();
	return (int)$stmt->fetchColumn();
}

function getStatsLite()
{
	return array(
		'players_online' => countOnlinePlayers_minute(10),
		'players_online_24h' => countOnlinePlayers_days(1),
		'accounts_created' => getAccountsTotalNumber(),
		'chars_created' => getCharsTotalNumber(),
		'guilds_created' => getGuildsTotalNumber(),
	);
}

function getTopPlayerByJob($a, $b)
{
	global $database;
	$stmt = $database->runQueryPlayer(
		"SELECT id, name, account_id, level, job FROM player " .
		"WHERE name NOT LIKE '[%]%' AND (job = :a OR job = :b) " .
		"ORDER BY level DESC, exp DESC, playtime DESC, name ASC LIMIT 1"
	);
	$stmt->bindParam(':a', $a, PDO::PARAM_INT);
	$stmt->bindParam(':b', $b, PDO::PARAM_INT);
	$stmt->execute();
	return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getTopPlayers($limit = 10)
{
	global $database;
	$limit = (int)$limit;
	$stmt = $database->runQueryPlayer(
		"SELECT id, name, account_id, level, exp FROM player " .
		"WHERE name NOT LIKE '[%]%' " .
		"ORDER BY level DESC, exp DESC, playtime DESC, name ASC LIMIT {$limit}"
	);
	$stmt->execute();
	return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLatestNews($limit = 5)
{
	global $database;
	$limit = (int)$limit;
	try {
		$stmt = $database->runQueryCommon(
			"SELECT id, title, content, time FROM news ORDER BY id DESC LIMIT {$limit}"
		);
		if(!$stmt)
			return array();
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	} catch (Exception $e) {
		return array();
	}
}
