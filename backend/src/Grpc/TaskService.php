<?php
declare(strict_types=1);

namespace App\Grpc;

use App\Queue\TaskProducer;
use App\Service\TaskResultStorage;
use App\Grpc\Devmate\TaskRequest;
use App\Grpc\Devmate\TaskResponse;
use App\Grpc\Devmate\StatusRequest;
use App\Grpc\Devmate\StatusResponse;
use Spiral\RoadRunner\GRPC\ContextInterface;

class TaskService implements TaskServiceInterface
{
    private TaskProducer $producer;
    private TaskResultStorage $storage;

    public function __construct(TaskProducer $producer, TaskResultStorage $storage)
    {
        $this->producer = $producer;
        $this->storage = $storage;
    }

    public function RunTask(ContextInterface $ctx, TaskRequest $request): TaskResponse
    {
        $payload = [
            'command' => $request->getCommand(),
            'payload' => $request->getPayload(),
        ];

        $taskId = $this->producer->publish($payload);

        return (new TaskResponse())
            ->setId($taskId)
            ->setMessage("Task $taskId queued");
    }

    public function GetStatus(ContextInterface $ctx, StatusRequest $request): StatusResponse
    {
        $id = $request->getId();
        $result = $this->storage->get($id);

        return (new StatusResponse())
            ->setId($id)
            ->setStatus($result['status'] ?? 'unknown')
            ->setResult($result['result'] ?? '');
    }
}
