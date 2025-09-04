<?php

function slugify(string $title): string 
{
    $slug = mb_strtolower($title, 'UTF-8');
    $slug = iconv('UTF-8', 'ASCII//TRANSLIT', $slug);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');

    return $slug;
}


function getCurrentUrl(): string {
    $isHttps = false;

    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        $isHttps = true;
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
        $isHttps = true;
    }

    $scheme = $isHttps ? 'https' : 'http';
	$host = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');
	$uri = $_SERVER['REQUEST_URI'] ?? '/';

    return $scheme . '://' . $host . $uri;
}

function discordWebhookCall(
	string $title, 
	string $mark, 
	string $desc, 
	string $topic_url, 
	string $hex, 
	string $authorname, 
	string $authorurl, 
	string $authorimg, 
	string $url
): void 
{
	$hookObject = json_encode([
			"content" => "$mark",
			"embeds" => [
			  [
				"title" => "$title",
				"description" => "$desc",
				"url" => "$topic_url",
				"color" => hexdec($hex),
				"author"=> [
				  "name" => "$authorname",
				  "url" => "$authorurl",
				  "icon_url" => "$authorimg"
			  	]
			  ] 
			],
			"username" => "LEXTEN.cz"
	]);

	$ch = curl_init();

	curl_setopt_array( $ch, [
		CURLOPT_URL => $url,
		CURLOPT_POST => true,
		CURLOPT_POSTFIELDS => $hookObject,
		CURLOPT_HTTPHEADER => [
			"Content-Type: application/json"
		]
	]);

	$response = curl_exec( $ch );
	curl_close( $ch );
}

function getUserIp(): string {
	if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
		$ip = $_SERVER['HTTP_CLIENT_IP'];
	} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
		$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
	} else {
		$ip = $_SERVER['REMOTE_ADDR'];
	}

	return $ip;
}
?>
