<?php
// Регистрация и вход в лаунчер по логину и паролю.
// Таблицы launcher_users / launcher_tokens / launcher_characters создаются из launcher.sql
require_once __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');

function out($arr) { echo json_encode($arr, JSON_UNESCAPED_UNICODE); exit; }
function fail($msg) { out(['ok' => false, 'error' => $msg]); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { fail('Метод не поддерживается'); }

try {
    $pdo = launcher_pdo();
} catch (Exception $e) {
    fail('База данных недоступна');
}

$action = $_POST['action'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'] ?? '';

function characters(PDO $pdo, $userId) {
    $st = $pdo->prepare('SELECT server_id, nick FROM launcher_characters WHERE user_id = ?');
    $st->execute([$userId]);
    $res = new stdClass();
    foreach ($st->fetchAll() as $row) { $res->{(string)$row['server_id']} = $row['nick']; }
    return $res;
}

function newToken(PDO $pdo, $userId) {
    $token = bin2hex(random_bytes(32));
    $pdo->prepare('INSERT INTO launcher_tokens (user_id, token_hash, created_at) VALUES (?, ?, NOW())')
        ->execute([$userId, hash('sha256', $token)]);
    return $token;
}

if ($action === 'register') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{3,24}$/', $login)) { fail('Логин: 3-24 символа, только латиница, цифры и _'); }
    if (strlen($password) < 6 || strlen($password) > 64) { fail('Пароль должен быть от 6 до 64 символов'); }

    // не более 5 регистраций с одного IP в час
    $st = $pdo->prepare('SELECT COUNT(*) FROM launcher_users WHERE reg_ip = ? AND created_at > (NOW() - INTERVAL 1 HOUR)');
    $st->execute([$ip]);
    if ((int)$st->fetchColumn() >= 5) { fail('Слишком много регистраций. Попробуйте позже.'); }

    $st = $pdo->prepare('SELECT id FROM launcher_users WHERE login = ?');
    $st->execute([$login]);
    if ($st->fetch()) { fail('Такой логин уже занят'); }

    $pdo->prepare('INSERT INTO launcher_users (login, password_hash, reg_ip, created_at) VALUES (?, ?, ?, NOW())')
        ->execute([$login, password_hash($password, PASSWORD_BCRYPT), $ip]);
    $id = (int)$pdo->lastInsertId();
    out(['ok' => true, 'user_id' => $id, 'login' => $login, 'token' => newToken($pdo, $id), 'characters' => new stdClass()]);
}

if ($action === 'login') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $st = $pdo->prepare('SELECT * FROM launcher_users WHERE login = ?');
    $st->execute([$login]);
    $u = $st->fetch();
    if (!$u) { fail('Неверный логин или пароль'); }
    if ($u['locked_until'] && strtotime($u['locked_until']) > time()) {
        fail('Слишком много попыток. Повторите через несколько минут.');
    }
    if (!password_verify($password, $u['password_hash'])) {
        $fails = (int)$u['fail_count'] + 1;
        if ($fails >= 5) {
            $pdo->prepare('UPDATE launcher_users SET fail_count = 0, locked_until = (NOW() + INTERVAL 5 MINUTE) WHERE id = ?')->execute([$u['id']]);
        } else {
            $pdo->prepare('UPDATE launcher_users SET fail_count = ? WHERE id = ?')->execute([$fails, $u['id']]);
        }
        fail('Неверный логин или пароль');
    }
    $pdo->prepare('UPDATE launcher_users SET fail_count = 0, locked_until = NULL, last_login = NOW() WHERE id = ?')->execute([$u['id']]);
    out(['ok' => true, 'user_id' => (int)$u['id'], 'login' => $u['login'], 'token' => newToken($pdo, $u['id']), 'characters' => characters($pdo, $u['id'])]);
}

if ($action === 'save_character') {
    $token = $_POST['token'] ?? '';
    $serverId = (int)($_POST['server_id'] ?? 0);
    $nick = trim($_POST['nick'] ?? '');
    if (!preg_match('/^[A-Za-z0-9_]{3,24}$/', $nick)) { fail('Неверный ник'); }
    $st = $pdo->prepare('SELECT user_id FROM launcher_tokens WHERE token_hash = ?');
    $st->execute([hash('sha256', $token)]);
    $row = $st->fetch();
    if (!$row) { fail('Сессия недействительна, войдите заново'); }
    $st = $pdo->prepare('SELECT 1 FROM launcher_nicks WHERE nick = ?');
    $st->execute([$nick]);
    if (!$st->fetch()) { fail('Ник не найден'); }
    $st = $pdo->prepare('SELECT user_id FROM launcher_characters WHERE nick = ?');
    $st->execute([$nick]);
    $owner = $st->fetch();
    if ($owner && (int)$owner['user_id'] !== (int)$row['user_id']) { fail('Ник уже привязан к другому аккаунту'); }
    $pdo->prepare('REPLACE INTO launcher_characters (user_id, server_id, nick) VALUES (?, ?, ?)')
        ->execute([$row['user_id'], $serverId, $nick]);
    out(['ok' => true]);
}

fail('Неизвестное действие');
