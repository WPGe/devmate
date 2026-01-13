<?php
declare(strict_types=1);

namespace App\Grpc;

use App\Grpc\Devmate\TaskRequest;
use App\Grpc\Devmate\TaskResponse;
use App\Grpc\Devmate\StatusRequest;
use App\Grpc\Devmate\StatusResponse;
use Spiral\RoadRunner\GRPC\ServiceInterface;
use Spiral\RoadRunner\GRPC\ContextInterface;

interface TaskServiceInterface extends ServiceInterface
{
    public const NAME = 'Devmate.TaskService';
    public function RunTask(ContextInterface $ctx, TaskRequest $request): TaskResponse;

    public function GetStatus(ContextInterface $ctx, StatusRequest $request): StatusResponse;
}
