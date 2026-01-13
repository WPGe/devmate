<?php

use App\Kernel;
use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

// Загружаем .env* файлы (test/dev/prod)
if (file_exists(dirname(__DIR__).'/.env')) {
    (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
}
if (file_exists(dirname(__DIR__).'/.env.local')) {
    (new Dotenv())->bootEnv(dirname(__DIR__).'/.env.local');
}

// Берем APP_ENV из переменных окружения (по умолчанию dev)
/*$appEnv = $_SERVER['APP_ENV'] ?? $_ENV['APP_ENV'] ?? 'dev';
$appDebug = (bool) ($_SERVER['APP_DEBUG'] ?? $_ENV['APP_DEBUG'] ?? true);

$kernel = new Kernel($appEnv, $appDebug);
$kernel->boot();

return $kernel->getContainer();*/
