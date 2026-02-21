<?php
$t0 = microtime(true);
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';

function job_name_simple($job) {
    $map = array(
        0 => 'Guerreiro',
        1 => 'Ninja',
        2 => 'Sura',
        3 => 'Shaman',
        4 => 'Guerreiro',
        5 => 'Ninja',
        6 => 'Sura',
        7 => 'Shaman',
        8 => 'Lycan'
    );
    return isset($map[$job]) ? $map[$job] : 'Desconhecido';
}

$rows = array();
$error = null;
$db_ms = -1;

try {
    $pdo = get_db_connection($DB_PLAYER);
    $sql = "SELECT p.name, p.level, p.job, p.exp, p.playtime, pi.empire\n            FROM player p\n            LEFT JOIN player_index pi ON pi.id = p.account_id\n            WHERE p.name NOT LIKE '[%]%'\n            ORDER BY p.level DESC, p.exp DESC, p.playtime DESC, p.name ASC\n            LIMIT 10";
    $q0 = microtime(true);
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $db_ms = (int)((microtime(true) - $q0) * 1000);
} catch (Exception $e) {
    $error = 'Falha ao conectar no banco.';
}
$_total_ms = (int)((microtime(true) - $t0) * 1000);
error_log('simple_ranking db_ms=' . $db_ms . ' total_ms=' . $_total_ms);
?>

<section class="card">
    <h1>Ranking</h1>
    <p><strong>Tempo DB:</strong> <?php echo $db_ms; ?> ms | <strong>Total:</strong> <?php echo $_total_ms; ?> ms</p>
    <?php if ($error) { ?>
        <p><?php echo $error; ?></p>
    <?php } else { ?>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Nivel</th>
                <th>Classe</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$rows) { ?>
                <tr><td colspan="4">Sem dados</td></tr>
            <?php } else { ?>
                <?php $i = 1; foreach ($rows as $row) { ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo (int)$row['level']; ?></td>
                        <td><?php echo job_name_simple((int)$row['job']); ?></td>
                    </tr>
                <?php } ?>
            <?php } ?>
        </tbody>
    </table>
    <?php } ?>
</section>
