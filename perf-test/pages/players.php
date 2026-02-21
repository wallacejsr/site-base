<?php
$prof_t0 = microtime(true);
$players = getTopPlayers(10);
$ms_total = (int)((microtime(true) - $prof_t0) * 1000);
error_log('perf-test page=players total_ms=' . $ms_total);
?>
<h1>Perf Test - Players</h1>
<table>
	<thead>
		<tr>
			<th>#</th>
			<th>Name</th>
			<th>Level</th>
			<th>EXP</th>
		</tr>
	</thead>
	<tbody>
		<?php $i = 1; foreach ($players as $p) { ?>
		<tr>
			<td><?php echo $i++; ?></td>
			<td><?php echo $p['name']; ?></td>
			<td><?php echo $p['level']; ?></td>
			<td><?php echo $p['exp']; ?></td>
		</tr>
		<?php } ?>
	</tbody>
</table>
