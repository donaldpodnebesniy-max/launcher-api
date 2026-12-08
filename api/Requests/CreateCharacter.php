<?php
// Резервирует ник персонажа. Ответ: 1 - ок, 111 - ник занят, 11 - не заполнены поля, 0 - ошибка.
require_once __DIR__ . '/../db.php';
header('Content-Type: text/plain; charset=utf-8');

$nick = trim($_POST['nick'] ?? '');
$sex  = trim($_POST['sex'] ?? '');
$skin = trim($_POST['skin'] ?? '');

if ($nick === '' || $sex === '' || $skin === '') { echo 11; exit; }
if (!preg_match('/^[A-Za-z0-9_]{3,24}$/', $nick) || !ctype_digit($sex) || !ctype_digit($skin)) { echo 11; exit; }

try {
    $pdo = launcher_pdo();
    $st = $pdo->prepare('SELECT 1 FROM launcher_nicks WHERE nick = ?');
    $st->execute([$nick]);
    if ($st->fetch()) { echo 111; exit; }
    $pdo->prepare('INSERT INTO launcher_nicks (nick, sex, skin, created_at) VALUES (?, ?, ?, NOW())')
        ->execute([$nick, (int)$sex, (int)$skin]);
    echo 1;
} catch (Exception $e) {
    error_log('CreateCharacter: ' . $e->getMessage());
    echo 0;
}
