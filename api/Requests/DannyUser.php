<?php
// Данные персонажа для главного экрана лаунчера. Деньги/донат живут в игровой базе (недоступна отсюда) - пока 0.
require_once __DIR__ . '/../db.php';
header('Content-Type: application/json; charset=utf-8');
$nick = trim($_POST['name'] ?? '');
$skin = 0;
try {
    $st = launcher_pdo()->prepare('SELECT skin FROM launcher_nicks WHERE nick = ?');
    $st->execute([$nick]);
    $row = $st->fetch();
    if ($row) { $skin = (int)$row['skin']; }
} catch (Exception $e) {}
echo json_encode([['skin' => $skin, 'cash' => 0, 'donate' => 0]], JSON_UNESCAPED_UNICODE);
