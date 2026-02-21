<?php
	$prof_t0 = microtime(true);
	$prof_marks = array();
	$prof_mark = function($label) use (&$prof_marks) {
		$prof_marks[$label] = microtime(true);
	};
?>
<div class="page">
	<div class="container">
		<h1 class="page-title"><?php print $lang['ranking']; ?> - <?php print $lang['players']; ?> </h1>
		<h6 class="page-subtitle"></h6>
		<div class="panel panel-ranking">
			<div class="text-center">
				<a href="<?=$site_url;?>ranking/players" class="panel-button panel-button-active"><?php print $lang['players']; ?></a>
				<a href="<?=$site_url;?>ranking/guilds" class="panel-button"><?php print $lang['guilds']; ?></a>
			</div>
			<div class="panel-bar">
				<div class="jumbotron jumbotron-fluid" style="padding: 1rem 2rem;">
					<form action="" method="POST">
						<center>
							<div class="input-group"  style="width:400px;">
								<input type="text" style="width:200px;" name="search" class="form-control" placeholder="<?php print $lang['name']; ?>" value="<?php if(isset($search)) print $search; ?>">
								<button type="submit" style="height:45px;margin-top:0.8px;" class="panel-login-submit"><i class="fa fa-search fa-1" aria-hidden="true"></i> <?php print $lang['search']; ?></button>
							</div>
						</center>
					</form>
				</div>
			</div>
			<table class="table table-striped panel-ranking-table">
				<thead>
					<tr>
						<th>#</th>
						<th><?php print $lang['name']; ?></th>
						<th><?php print $lang['empire']; ?></th>
						<th class="level-table"><?php print $lang['level']; ?></th>
						<th class="exp-table">EXP</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$banned_ids = getBannedAccounts();
						$records_per_page=10;
						
						if(isset($search))
						{
							if($banned_ids)
								$query = "SELECT p.id, p.name, p.account_id, p.level, p.exp, pi.empire FROM player p LEFT JOIN player_index pi ON pi.id = p.account_id WHERE p.name NOT LIKE '[%]%' AND p.account_id NOT IN (".$banned_ids.") AND p.name LIKE :search ORDER BY p.level DESC, p.exp DESC, p.playtime DESC, p.name ASC";
							else
								$query = "SELECT p.id, p.name, p.account_id, p.level, p.exp, pi.empire FROM player p LEFT JOIN player_index pi ON pi.id = p.account_id WHERE p.name NOT LIKE '[%]%' AND p.name LIKE :search ORDER BY p.level DESC, p.exp DESC, p.playtime DESC, p.name ASC";
							$newquery = $paginate->paging($query,$records_per_page);
							$paginate->dataview($newquery, $search);
							$prof_mark('dataview');
						} else {
							if($banned_ids)
								$query = "SELECT p.id, p.name, p.account_id, p.level, p.exp, pi.empire FROM player p LEFT JOIN player_index pi ON pi.id = p.account_id WHERE p.name NOT LIKE '[%]%' AND p.account_id NOT IN (".$banned_ids.") ORDER BY p.level DESC, p.exp DESC, p.playtime DESC, p.name ASC";
							else
								$query = "SELECT p.id, p.name, p.account_id, p.level, p.exp, pi.empire FROM player p LEFT JOIN player_index pi ON pi.id = p.account_id WHERE p.name NOT LIKE '[%]%' ORDER BY p.level DESC, p.exp DESC, p.playtime DESC, p.name ASC";
							$newquery = $paginate->paging($query,$records_per_page);
							$paginate->dataview($newquery);
							$prof_mark('dataview');
						}
					?>
				</tbody>
			</table>
			<div class="d-flex justify-content-center">
				<ul class="pagination panel-ranking-pagination">
					<?php
						if(isset($search))
							$paginate->paginglink($query,$records_per_page,$lang['first-page'],$lang['last-page'],$site_url,$search);
						else
							$paginate->paginglink($query,$records_per_page,$lang['first-page'],$lang['last-page'],$site_url);
						$prof_mark('paging');
					?>
				</ul>
			</div>
		</div>
	</div>
	<?php
		$prof_end = microtime(true);
		$ms_total = (int)(($prof_end - $prof_t0) * 1000);
		$ms_dataview = isset($prof_marks['dataview']) ? (int)(($prof_marks['dataview'] - $prof_t0) * 1000) : -1;
		$ms_paging = isset($prof_marks['paging']) && isset($prof_marks['dataview']) ? (int)(($prof_marks['paging'] - $prof_marks['dataview']) * 1000) : -1;
		error_log('profile=players dataview_ms='.$ms_dataview.' paging_ms='.$ms_paging.' total_ms='.$ms_total);
	?>
</div>