<?php
header('Content-Type: application/json');

$servidor = "45.90.116.137";
$usuario_db = "website_user";
$senha_db = "152469";
$nome_banco = "player";

$conexao = new mysqli($servidor, $usuario_db, $senha_db, $nome_banco);
if ($conexao->connect_error) {
    echo json_encode([]);
    exit;
}

$mapa_eventos = [
    'DOUBLE_BOSS_LOOT_EVENT'    => ['nome' => 'Saque Duplo de Chefes', 'img' => 'double_boss_loot_event'],
    'DOUBLE_METIN_LOOT_EVENT'   => ['nome' => 'Saque Duplo de Pedras Metin', 'img' => 'double_metin_loot_event'],
    'DOUBLE_MISSION_BOOK_EVENT' => ['nome' => 'Saque Duplo de Livros de Missao', 'img' => 'double_mission_book_event'],
    'DUNGEON_COOLDOWN_EVENT'    => ['nome' => 'Reducao no Tempo de Calaboucos', 'img' => 'dungeon_cooldown_event'],
    'DUNGEON_TICKET_LOOT_EVENT' => ['nome' => 'Drop de Ingresso de Calabouco', 'img' => 'dungeon_ticket_loot_event'],
    'PERG_PAZ_DROP_EVENT'       => ['nome' => 'Drop de Pergaminho da Paz', 'img' => 'bonus_event'],
    'APRIMORAMENTO_DROP_EVENT'  => ['nome' => 'Drop de Pergam. do Aprimoramento', 'img' => 'bonus_event'],
    'NOVO_APP_DROP_EVENT'       => ['nome' => 'Drop de Pergam. Novo Aprim.', 'img' => 'bonus_event'],
    'JOLLA_APP_DROP_EVENT'      => ['nome' => 'Drop de Leitura de Jolla', 'img' => 'bonus_event'],
    'ARUMAKA_DROP_EVENT'        => ['nome' => 'Drop de Leitura de Arumaka', 'img' => 'bonus_event'],
    'ESFERA_DROP_EVENT'         => ['nome' => 'Drop de Esfera da Bencao', 'img' => 'bonus_event'],
    'ANEL_EXP_DROP_EVENT'       => ['nome' => 'Drop de Anel da Experiencia', 'img' => 'bonus_event'],
    'EMPIRE_WAR_EVENT'          => ['nome' => 'Guerra de Imperios', 'img' => 'empire_war_event'],
    'MOONLIGHT_EVENT'           => ['nome' => 'Baus do Luar', 'img' => 'moonlight_event'],
    'TOURNAMENT_EVENT'          => ['nome' => 'Torneio PvP', 'img' => 'tournament_event'],
    'WHELL_OF_FORTUNE_EVENT'    => ['nome' => 'Roda da Fortuna', 'img' => 'whell_of_fortune_event'],
    'HALLOWEEN_EVENT'           => ['nome' => 'Evento de Halloween', 'img' => 'halloween_event'],
    'ITEM_DROP_EVENT'           => ['nome' => 'Evento de Drop de Item', 'img' => 'item_drop_event'],
    'YANG_DROP_EVENT'           => ['nome' => 'Evento de Drop de Yang', 'img' => 'money_drop_event'],
    'EXP_EVENT'                 => ['nome' => 'Evento de EXP', 'img' => 'exp_event'],
];

$sql = "SELECT eventIndex, startTime, endTime FROM event_table ORDER BY startTime ASC";
$resultado = $conexao->query($sql);

$eventos_formatados = [];

if ($resultado && $resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $idx = $row['eventIndex'];

        $nome = isset($mapa_eventos[$idx]) ? $mapa_eventos[$idx]['nome'] : $idx;
        $imagem = isset($mapa_eventos[$idx]) ? $mapa_eventos[$idx]['img'] : 'bonus_event';

        $start = new DateTime($row['startTime']);
        $end = new DateTime($row['endTime']);

        $eventos_formatados[] = [
            "image" => $imagem,
            "name" => $nome,
            "start_time" => $start->format('H:i'),
            "end_time" => $end->format('H:i'),
            "date_filter" => $start->format('Y-m-d'),
            "status" => "upcoming"
        ];
    }
}

echo json_encode($eventos_formatados);
$conexao->close();
