<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
$json = <<<'JSON'
{
	"servers": "{API_URL}/Requests/Servers.php?edgar=1829top09",
	"stories": "{API_URL}/Requests/Stories.php?edgar=1829top09",
	"faq": "{API_URL}/Requests/Faq.php?edgar=1829top09",
	"createCharacter": "{API_URL}/Requests/CreateCharacter.php?edgar=1829top09",
    "verifyAuth": "{API_URL}/Requests/VerifyAuth.php?edgar=1829top09",
    "accountDetails": "{API_URL}/Requests/AccountDetails.php?edgar=1829top09",
    "isAcc": "{API_URL}/Requests/IsAcc.php?edgar=1829top09",
    "skinsCDN": "{API_URL}/images/skin_"
}
JSON;
echo str_replace(['{FILES_URL}','{API_URL}'], [FILES_URL, API_URL], $json);
