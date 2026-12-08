<?php
// Все настройки берутся из переменных окружения Render (Dashboard -> Environment).
function env_or($key, $default = '') {
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

$base = rtrim(env_or('PUBLIC_URL', env_or('RENDER_EXTERNAL_URL', 'http://localhost')), '/');
define('API_URL', $base . '/api');
// папка со сборкой игры (GitHub Releases): https://github.com/ЛОГИН/РЕПО/releases/download/v1
define('FILES_URL', rtrim(env_or('FILES_URL', 'https://github.com/USER/REPO/releases/download/v1'), '/'));

define('DB_HOST', env_or('DB_HOST', 'localhost'));
define('DB_PORT', env_or('DB_PORT', '3306'));
define('DB_NAME', env_or('DB_NAME', 'test'));
define('DB_USERNAME', env_or('DB_USERNAME', 'root'));
define('DB_PASSWORD', env_or('DB_PASSWORD', ''));
define('DB_SSL', env_or('DB_SSL', '1') === '1');   // для TiDB Cloud нужно 1

define('SERVER_NAME',  env_or('SERVER_NAME', 'DONALD RP'));
define('SERVER_COLOR', env_or('SERVER_COLOR', '#FF9900'));
define('SERVER_HOST',  env_or('SERVER_HOST', '188.127.241.74'));
define('SERVER_PORT',  (int)env_or('SERVER_PORT', '3274'));
