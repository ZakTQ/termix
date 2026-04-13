<?php
// Простейший «сайт» на одном файле

$time = date('H:i:s');
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
$ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>PHP сайт на Termux</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; background: #0f172a; color: #e5e7eb; }
        .card { max-width: 600px; margin: 0 auto; padding: 1.5rem 2rem; background: #020617; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,.6); }
        h1 { margin-top: 0; font-size: 1.6rem; }
        .label { color: #9ca3af; font-size: .85rem; text-transform: uppercase; letter-spacing: .08em; }
        .value { font-family: monospace; margin-bottom: .7rem; }
        a { color: #38bdf8; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="card">
    <h1>PHP сайт на встроенном сервере</h1>
    <p>Если ты видишь эту страницу в браузере телефона, значит PHP в Termux работает нормально.</p>

    <p class="label">Время на сервере (Termux)</p>
    <p class="value"><?= htmlspecialchars($time, ENT_QUOTES, 'UTF-8') ?></p>

    <p class="label">Ваш IP</p>
    <p class="value"><?= htmlspecialchars($ip, ENT_QUOTES, 'UTF-8') ?></p>

    <p class="label">User-Agent</p>
    <p class="value"><?= htmlspecialchars($userAgent, ENT_QUOTES, 'UTF-8') ?></p>

    <p>Попробуй обновить страницу или открыть её с другого браузера/устройства в этой же сети.</p>
</div>
</body>
</html>
