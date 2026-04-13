<?php
$host = "127.0.0.1"; // если сервер на том же Termux
$port = 9000;

$fp = stream_socket_client("tcp://{$host}:{$port}", $errno, $errstr, 5);
if (!$fp) {
    fwrite(STDERR, "Ошибка подключения: $errstr ($errno)
");
    exit(1);
}

$message = "hello from client";
fwrite($fp, $message . "
");

echo "Отправлено серверу: {$message}
";

// читаем ответ сервера
$reply = fgets($fp);
echo "Ответ сервера: " . trim($reply) . "
";

fclose($fp);
