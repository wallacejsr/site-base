<?php
$prof_t0 = microtime(true);
$stats = getStatsLite();
$top_warrior = getTopPlayerByJob(0, 4);
$top_ninja = getTopPlayerByJob(1, 5);
$top_sura = getTopPlayerByJob(2, 6);
$top_shaman = getTopPlayerByJob(3, 7);
$top_lycan = getTopPlayerByJob(8, 8);
$news = getLatestNews(5);
$ms_total = (int)((microtime(true) - $prof_t0) * 1000);
error_log('perf-test page=news total_ms=' . $ms_total);
?>
<h1>Perf Test - News</h1>
<div class="card">
	<h3>Stats</h3>
	<ul>
		<li>Players online (10m): <?php echo number_format($stats['players_online']); ?></li>
		<li>Players online (24h): <?php echo number_format($stats['players_online_24h']); ?></li>
		<li>Accounts: <?php echo number_format($stats['accounts_created']); ?></li>
		<li>Characters: <?php echo number_format($stats['chars_created']); ?></li>
		<li>Guilds: <?php echo number_format($stats['guilds_created']); ?></li>
	</ul>
</div>
<div class="card">
	<h3>Top by class</h3>
	<ul>
		<li>Warrior: <?php echo isset($top_warrior['name']) ? $top_warrior['name'] : '-'; ?></li>
		<li>Ninja: <?php echo isset($top_ninja['name']) ? $top_ninja['name'] : '-'; ?></li>
		<li>Sura: <?php echo isset($top_sura['name']) ? $top_sura['name'] : '-'; ?></li>
		<li>Shaman: <?php echo isset($top_shaman['name']) ? $top_shaman['name'] : '-'; ?></li>
		<li>Lycan: <?php echo isset($top_lycan['name']) ? $top_lycan['name'] : '-'; ?></li>
	</ul>
</div>
<div class="card">
	<h3>Latest news</h3>
	<?php if (count($news)) { ?>
		<ul>
		<?php foreach ($news as $item) { ?>
			<li><?php echo $item['title']; ?></li>
		<?php } ?>
		</ul>
	<?php } else { ?>
		<div>No news found (SQLite table missing or empty).</div>
	<?php } ?>
</div>
