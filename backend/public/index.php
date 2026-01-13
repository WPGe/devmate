<?php
declare(strict_types=1);

use App\Kernel;
require_once dirname(__DIR__).'/vendor/autoload_runtime.php';

return function (array $context) {
    return new Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);
};

/*use Nyholm\Psr7\Factory\Psr17Factory;
use Spiral\RoadRunner\Worker;
use Spiral\RoadRunner\Http\PSR7Worker;

require __DIR__ . '/../vendor/autoload.php';

$psrFactory = new Psr17Factory();

$worker = Worker::create();

$psr7 = new PSR7Worker(
    $worker,
    $psrFactory,
    $psrFactory,
    $psrFactory
);

while ($request = $psr7->waitRequest()) {
    try {
        $response = new \Nyholm\Psr7\Response(200, [], "Hello, Symfony + RoadRunner!");
        $psr7->respond($response);
    } catch (\Throwable $e) {
        $psr7->respond(new \Nyholm\Psr7\Response(500, [], $e->getMessage()));
    }
}*/
