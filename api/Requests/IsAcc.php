<?php
// 1 - ник уже существует, 11 - свободен
require_once __DIR__ . '/../db.php';
header('Content-Type: text/plain; charset=utf-8');
$nick = trim($_POST['user_name'] ?? '');
try {
    $st = launcher_pdo()->prepare('SELECT 1 FROM launcher_nicks WHERE nick = ?');
    $st->execute([$nick]);
    echo $st->fetch() ? 1 : 11;
} catch (Exception $e) {
    echo 11;
}
