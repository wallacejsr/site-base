</section>

<?php
// Ranking Section (Top 10 por classe)
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../config.php';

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

$selected_job = isset($_GET['classe']) ? (int)$_GET['classe'] : 1; // Ninja por padrão
$jobs = [0,2,1,3]; // ordem: Guerreiro, Sura, Ninja, Shaman
$job_icons = [
    0 => 'fa-sword',
    2 => 'fa-fire',
    1 => 'fa-person-running',
    3 => 'fa-fan'
];
$job_labels = [
    0 => 'GUERREIRO',
    2 => 'SHURA',
    1 => 'NINJA',
    3 => 'SHAMAN'
];

$ranking = [];
$error_ranking = null;
try {
    $pdo = get_db_connection($DB_PLAYER);
    $sql = "SELECT p.name, p.level, p.job, pi.empire FROM player p LEFT JOIN player_index pi ON pi.id = p.account_id WHERE p.job = :job AND p.name NOT LIKE '[%]%' ORDER BY p.level DESC, p.exp DESC, p.playtime DESC, p.name ASC LIMIT 10";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['job' => $selected_job]);
    $ranking = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_ranking = 'Falha ao carregar ranking.';
}

// Top 1 para destaque
$top1 = $ranking ? $ranking[0] : null;
?>

<section class="section-ranking">
    <h2 class="ranking-title">Os melhores jogadores</h2>
    <div class="ranking-sub">Por classe</div>
    <div class="ranking-classes">
        <?php foreach ($jobs as $job): ?>
            <a href="?classe=<?php echo $job; ?>" class="ranking-class-btn<?php if ($selected_job === $job) echo ' active'; ?>">
                <i class="fa-solid <?php echo $job_icons[$job]; ?>"></i>
                <span><?php echo $job_labels[$job]; ?></span>
            </a>
        <?php endforeach; ?>
    </div>
    <div class="ranking-main">
        <div class="ranking-left">
            <?php if ($top1): ?>
                <div class="ranking-top1">
                    <img src="assets/images/empire/<?php echo (int)$top1['empire']; ?>.jpg" alt="Império" class="ranking-empire-flag">
                    <div class="ranking-top1-info">
                        <div class="ranking-top1-name"><?php echo htmlspecialchars($top1['name']); ?></div>
                        <div class="ranking-top1-empire"><?php echo ['Shinsoo','Chunjo','Jinno'][(int)$top1['empire']-1] ?? 'Desconhecido'; ?></div>
                        <div class="ranking-top1-level">Level: <?php echo (int)$top1['level']; ?></div>
                    </div>
                </div>
                <div class="ranking-top1-char">
                    <img src="assets/images/job/<?php echo (int)$top1['job']; ?>.png" alt="Classe" style="max-width:220px;">
                </div>
            <?php else: ?>
                <div class="ranking-top1-empty">Sem dados</div>
            <?php endif; ?>
        </div>
        <div class="ranking-right">
            <div class="ranking-table-box">
                <div class="ranking-table-title">Ranking Players</div>
                <table class="ranking-table">
                    <thead>
                        <tr><th>#</th><th>Nome</th><th>Império</th><th>Nível</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ranking as $i => $row): ?>
                        <tr>
                            <td><?php echo $i+1; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><img src="assets/images/empire/<?php echo (int)$row['empire']; ?>.jpg" alt="Império" class="ranking-empire-flag"></td>
                            <td><?php echo (int)$row['level']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <a href="?p=ranking" class="ranking-btn">Veja a classificação completa</a>
            </div>
        </div>
    </div>
</section>
<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../includes/db.php';

$rows = array();
$error = null;
$stats = array(
    'online' => '-',
    'online_24' => '-',
    'accounts' => '-',
    'characters' => '-'
);

try {
    $pdo = get_db_connection($DB_NEWS);
    $sql = "SELECT id, category, title, content, date, author, deleted\n            FROM " . $DB_NEWS_TABLE . "\n            WHERE deleted = 0\n            ORDER BY date DESC\n            LIMIT 5";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = 'Falha ao carregar noticias.';
}

try {
    $pdoPlayer = get_db_connection($DB_PLAYER);
    $pdoAccount = get_db_connection($DB_ACCOUNT);

    $stats['online'] = (int)$pdoPlayer->query("SELECT COUNT(*) FROM player WHERE DATE_SUB(NOW(), INTERVAL 5 MINUTE) < last_play")->fetchColumn();
    $stats['online_24'] = (int)$pdoPlayer->query("SELECT COUNT(*) FROM player WHERE DATE_SUB(NOW(), INTERVAL 1 DAY) < last_play")->fetchColumn();
    $stats['characters'] = (int)$pdoPlayer->query("SELECT COUNT(*) FROM player")->fetchColumn();
    $stats['accounts'] = (int)$pdoAccount->query("SELECT COUNT(*) FROM account")->fetchColumn();
} catch (Exception $e) {
}
?>

<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-inner">
        <div class="hero-text">
            <p class="hero-kicker">Bem-vindo, Guerreiro</p>
            <h1>O Retorno a Era de Ouro</h1>
            <p class="hero-lead">O mundo do Exodus esta cheio de desafios e recompensas. Monte sua equipe, conquiste seu lugar e alcance a gloria.</p>
            <div class="hero-actions">
                <a class="btn hero-download" href="?p=download"><i class="fa-solid fa-cloud-arrow-down"></i> Download</a>
            </div>
        </div>
        <div class="hero-badge">Metin2</div>
    </div>
</section>

<section class="stats-bar">
    <div class="container stats-grid">
        <div class="stats-item">
            <span>Jogadores online</span>
            <strong><?php echo $stats['online']; ?></strong>
        </div>
        <div class="stats-item">
            <span>Jogadores online (24h)</span>
            <strong><?php echo $stats['online_24']; ?></strong>
        </div>
        <div class="stats-item">
            <span>Contas criadas</span>
            <strong><?php echo $stats['accounts']; ?></strong>
        </div>
        <div class="stats-item">
            <span>Personagens criados</span>
            <strong><?php echo $stats['characters']; ?></strong>
        </div>
    </div>
</section>

<section class="news-section">
    <div class="container news-container">
        <div class="news-left">
            <div class="news-panel">
                <div class="panel-header">
                    <h2 class="panel-title"><i class="fa-solid fa-newspaper"></i> Mural de Avisos</h2>
                </div>
                <?php if ($error) { ?>
                    <p class="notice error"><?php echo $error; ?></p>
                <?php } else { ?>
                    <div class="news-list">
                        <?php if (!$rows) { ?>
                            <div class="news-item">
                                <div class="news-date">--</div>
                                <div class="news-text">
                                    <p>Sem noticias</p>
                                </div>
                            </div>
                        <?php } else { ?>
                            <?php foreach ($rows as $row) { ?>
                                <div class="news-item">
                                    <div class="news-item-header">
                                        <div class="news-date">
                                            <?php 
                                                $date = new DateTime($row['date']);
                                                echo $date->format('d.m');
                                            ?>
                                        </div>
                                        <span class="news-badge"><?php echo htmlspecialchars($row['category']); ?></span>
                                    </div>
                                    <div class="news-text">
                                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                <?php } ?>
                <div class="panel-actions">
                    <a href="?p=noticias" class="btn-outline"><i class="fa-solid fa-archive"></i> Ver Arquivo</a>
                </div>
            </div>
        </div>
        <div class="news-right">
            <div class="events-panel">
                <div class="panel-header">
                    <h2 class="panel-title"><i class="fa-solid fa-calendar"></i> Eventos</h2>
                </div>
                <div class="event-widget-box">
                    <div class="event-widget-header">
                        <button class="btn-nav-event" onclick="changeEventDate(-1)"><i class="bi bi-chevron-left"></i></button>
                        <div class="current-date-display">
                            <span id="displayDayName" class="fw-bold text-uppercase d-block">Hoje</span>
                            <span id="displayFullDate" class="small">...</span>
                        </div>
                        <button class="btn-nav-event" onclick="changeEventDate(1)"><i class="bi bi-chevron-right"></i></button>
                    </div>
                    <div class="event-widget-body">
                        <ul class="event-list-mini" id="eventListContainer"></ul>
                        <div id="noEventsMessage" class="text-center p-4 text-muted" style="display: none;">
                            <i class="bi bi-calendar2-range mb-2" style="font-size: 24px; opacity: 0.5;"></i><br>
                            <span>Nenhum evento agendado.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
var allEvents = [];
var currentCalendarDate = new Date();

async function loadEventsFromDB() {
    try {
        const response = await fetch('api_eventos.php');
        allEvents = await response.json();
        renderEvents();
    } catch (e) { console.error("Erro ao carregar eventos:", e); }
}

function formatDateToKey(date) {
    var d = new Date(date);
    return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
}

function getEventStatus(dateKey, startTime, endTime) {
    var now = new Date();
    var start = new Date(dateKey + 'T' + startTime + ':00');
    var end = (endTime === '---' || !endTime) ? null : new Date(dateKey + 'T' + endTime + ':00');

    var diffStart = (start - now) / 1000 / 60;
    var diffEnd = end ? (end - now) / 1000 / 60 : null;

    if (end && diffEnd < 0) return { text: 'ENCERRADO', class: 'status-ended' };
    if (diffStart <= 0 && (!end || diffEnd > 0)) return { text: 'ATIVO', class: 'status-active' };

    var totalMinutes = Math.max(0, Math.floor(diffStart));
    var hours = Math.floor(totalMinutes / 60);
    var minutes = totalMinutes % 60;
    var timeText = hours > 0 ? ('EM ' + hours + 'H ' + minutes + 'M') : ('EM ' + minutes + 'M');
    return { text: timeText, class: 'status-upcoming' };
}

function renderEvents() {
    var container = document.getElementById('eventListContainer');
    var noEvents = document.getElementById('noEventsMessage');
    if (!container) return;

    container.innerHTML = '';
    var key = formatDateToKey(currentCalendarDate);

    var fullDate = document.getElementById('displayFullDate');
    var dayName = document.getElementById('displayDayName');
    if (fullDate && dayName) {
        fullDate.innerText = currentCalendarDate.toLocaleDateString('pt-BR');
        dayName.innerText = (key === formatDateToKey(new Date())) ? "HOJE" : currentCalendarDate.toLocaleDateString('pt-BR', {weekday: 'long'}).toUpperCase();
    }

    var filtered = allEvents.filter(function (ev) { return ev.date_filter === key; });

    if (filtered.length === 0) {
        if (noEvents) noEvents.style.display = 'block';
    } else {
        if (noEvents) noEvents.style.display = 'none';
        filtered.forEach(function (ev) {
            var status = getEventStatus(key, ev.start_time, ev.end_time);
            var li = document.createElement('li');
            li.className = 'event-mini-item';
            li.innerHTML = '\n                <div class="ev-mini-icon"><img src="/images/icons/' + ev.image + '.png" onerror="this.src=\"/images/icons/bonus_event.png\""></div>\n                <div class="ev-mini-info">\n                    <span class="ev-name">' + ev.name + '</span>\n                    <span class="ev-time"><i class="bi bi-clock"></i> ' + ev.start_time + ' - ' + ev.end_time + '</span>\n                </div>\n                <div class="ev-mini-status"><span class="ev-status-badge ' + status.class + '">' + status.text + '</span></div>\n            ';
            container.appendChild(li);
        });
    }
}

function changeEventDate(days) {
    currentCalendarDate.setDate(currentCalendarDate.getDate() + days);
    renderEvents();
}

document.addEventListener('DOMContentLoaded', loadEventsFromDB);
setInterval(renderEvents, 60000);
</script>
