<?php
	$_prof_start = microtime(true);
	$_prof_marks = array('start' => $_prof_start);
	
	session_start();
	$_prof_marks['session'] = microtime(true);
	
	header('Cache-control: private');
	
	$current_page = isset($_GET['p']) ? $_GET['p'] : null;
	
	include 'config.php';
	$_prof_marks['config'] = microtime(true);
	
	if (substr($site_url, -1)!='/')
		$site_url.='/';
	
	$site_domain = $_SERVER['HTTP_HOST'];
	
	include 'include/functions/version.php';
	
	include 'include/functions/language.php';
	
	require_once("include/classes/user.php");
	$_prof_marks['classes'] = microtime(true);
	
	// JSON Cache com TTL de 60 segundos
	function getJsonCached($file, $ttl = 60) {
		static $cache = array();
		$cacheKey = md5($file);
		$cacheFile = 'include/db/.cache_' . basename($file, '.json') . '.json';
		
		if(isset($cache[$cacheKey])) {
			return $cache[$cacheKey];
		}
		
		// Tentar usar cache em arquivo se disponível e válido
		if(file_exists($cacheFile)) {
			$cacheTime = filemtime($cacheFile);
			if((time() - $cacheTime) < $ttl) {
				$data = json_decode(file_get_contents($cacheFile), true);
				$cache[$cacheKey] = $data;
				return $data;
			}
		}
		
		// Carregar do arquivo original e atualizar cache
		if(file_exists($file)) {
			$data = json_decode(file_get_contents($file), true);
			$cache[$cacheKey] = $data;
			// Salvar cache em arquivo
			@file_put_contents($cacheFile, json_encode($data), LOCK_EX);
			return $data;
		}
		
		return array();
	}
	
	$jsondata = getJsonCached('include/db/settings.json', 60);
	$jsondataRanking = getJsonCached('include/db/ranking.json', 60);
	include 'include/functions/json.php';
	$site_title = getJsonSettings("title");
	$paypal_email = getJsonSettings("paypal");
	$forum=getJsonSettings("forum", "links");
	$support=getJsonSettings("support", "links");
	$item_shop=getJsonSettings("item-shop", "links");
	$top10backup_day=getJsonSettings("day", "top10backup");
	$top10backup_month=getJsonSettings("month", "top10backup");
	$top10backup_year=getJsonSettings("year", "top10backup");
	
	include 'include/functions/social-links.php';
	$social_links=getJsonSettings("", "social-links");
	$social_links=getSocialLinks();

	$offline = 0;
	
	$database = new USER($host, $user, $password);
	$_prof_marks['database'] = microtime(true);
	
	include 'include/functions/pages.php';
	
	$jsondataPrivileges['news']=9;
	
	if(!$offline)
	{
		include 'include/functions/basic.php';
		$_prof_marks['basic'] = microtime(true);
		
		if($database->is_loggedin())
		{
			// Cache de segurança por sessão - evita 3 queries por requisição
			if(!isset($_SESSION['_security_cache'])) {
				$_SESSION['_security_cache'] = array(
					'password' => securityPassword(getAccountPassword($_SESSION['id'])),
					'status' => checkStatus($_SESSION['id']),
					'web_admin' => web_admin_level()
				);
			}
			
			if(($_SESSION['fingerprint']!=md5($_SERVER['HTTP_USER_AGENT'].'x'.$_SERVER['REMOTE_ADDR'])) || ($_SESSION['password']!=$_SESSION['_security_cache']['password']) || !$_SESSION['_security_cache']['status'])
			{
				$database->doLogout();
				header("Location: ".$site_url);
				die();
			}
			$web_admin = $_SESSION['_security_cache']['web_admin'];
		} else $web_admin = 0;

		$_prof_marks['login_check'] = microtime(true);

		if($web_admin)
		{
			$jsondataPrivileges = getJsonCached('include/db/privileges.json', 60);
		}
		
		if($database->is_loggedin() && $web_admin>=$jsondataPrivileges['news'])
		{
			$delete = isset($_GET['delete']) ? $_GET['delete'] : null;
			if(is_numeric($delete))
			{
				$paginate->delete_article($delete);
				header("Location: ".$site_url);
				die();
			}
		}
		
		$jsondataFunctions = getJsonCached('include/db/functions.json', 60);
		
		$statistics = false;
		foreach($jsondataFunctions as $key => $status)
			if($key != 'active-registrations' && $key != 'players-debug' && $key != 'active-referrals' && $status)
			{
				$statistics = true;
				break;
			}
		
		if($current_page=="logout")
		{
			$database->doLogout();
			header("Location: ".$site_url);
			die();
		}
		
		include 'include/functions/functions.php';

		if($page=='admin')
		{
			$admin_page = isset($_GET['a']) ? $_GET['a'] : null;
			include 'include/functions/admin-pages.php';

			checkPrivileges($a_page, $web_admin);

			include 'include/functions/admin-functions.php';
		}
		
		include 'include/functions/top10backup.php';
	}
	else
	{
		$web_admin = 0;
		if($page!='news' && $page!='read')
		{
			header("Location: ".$site_url);
			die();
		}
		$offline_date=getJsonSettings("day", "top10backup").'.'.getJsonSettings("month", "top10backup").'.'.getJsonSettings("year", "top10backup");
		$offline_year=getJsonSettings("year", "top10backup");
		$offline_players=getJsonSettings("players", "top10backup");
		$offline_guilds=getJsonSettings("guilds", "top10backup");
	}

	if(isset($_GET['api']) && isset($_GET['key']) && $_GET['api']=='metin2cms')
	{
		$apidata = getJsonCached('include/db/api.json', 60);
		
		if($_GET['key']==$apidata['key'])
			die('ok');
		else
			die();
	}
	
	// Log de profiling do header.php
	$_prof_marks['end'] = microtime(true);
	$_header_total = round(($_prof_marks['end'] - $_prof_marks['start']) * 1000);
	$_prof_segments = array(
		'session' => round(($_prof_marks['session'] - $_prof_marks['start']) * 1000),
		'config' => round(($_prof_marks['config'] - $_prof_marks['session']) * 1000),
		'classes' => round(($_prof_marks['classes'] - $_prof_marks['config']) * 1000),
		'database' => round(($_prof_marks['database'] - $_prof_marks['classes']) * 1000),
		'basic' => isset($_prof_marks['basic']) ? round(($_prof_marks['basic'] - $_prof_marks['database']) * 1000) : 0,
		'login_check' => isset($_prof_marks['login_check']) ? round(($_prof_marks['login_check'] - (isset($_prof_marks['basic']) ? $_prof_marks['basic'] : $_prof_marks['database'])) * 1000) : 0
	);
	error_log('[' . date('d-M-Y H:i:s T') . '] header_ms=' . $_header_total . ' session=' . $_prof_segments['session'] . ' config=' . $_prof_segments['config'] . ' classes=' . $_prof_segments['classes'] . ' database=' . $_prof_segments['database'] . ' basic=' . $_prof_segments['basic'] . ' login=' . $_prof_segments['login_check']);
?>