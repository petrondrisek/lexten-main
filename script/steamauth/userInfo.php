<?php
if (empty($_COOKIE[session_name()])) exit();

if (!isset($_SESSION["user"]) && isset($_SESSION['steamid']) && !empty($_SESSION['steamid'])) {
	require_once 'SteamConfig.php';
	
	$url = file_get_contents("https://api.steampowered.com/ISteamUser/GetPlayerSummaries/v0002/?key=".$steamauth['apikey']."&steamids=".$_SESSION['steamid']); 
	$content = json_decode($url, true);

	$_SESSION["user"] = [
		"steamId" => $content['response']['players'][0]['steamid'],
		"personaname" => $content['response']['players'][0]['personaname'],
		"steamProfileUrl" => $content['response']['players'][0]['profileurl'],
		"avatar" => [
			"small" => $content['response']['players'][0]['avatar'],
			"medium" => $content['response']['players'][0]['avatarmedium'],
			"full" => $content['response']['players'][0]['avatarfull']
		],
		"status" => $content['response']['players'][0]['personastate']
	];
}
?>
    
