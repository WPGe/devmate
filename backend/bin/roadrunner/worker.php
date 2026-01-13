<?php
declare(strict_types=1);

use Spiral\RoadRunner\GRPC\Server;
use App\Grpc\TaskServiceInterface;
use App\Grpc\TrainingServiceInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Dotenv\Dotenv;

require __DIR__ . '/../../vendor/autoload.php';

$dotenv = new Dotenv();
$dotenv->usePutenv()->loadEnv(__DIR__.'/../../.env');

/** @var ContainerInterface $container */
$container = require __DIR__ . '/../../config/bootstrap.php';

$server = new Server();

// Берём сервисы из контейнера (а не создаём вручную)
//$server->registerService(TaskServiceInterface::class, $container->get(TaskServiceInterface::class));
//$server->registerService(TrainingServiceInterface::class, $container->get(TrainingServiceInterface::class));

$server->serve();
