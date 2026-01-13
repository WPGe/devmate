<?php

namespace App\Service;

use Predis\Client;

class TaskResultStorage
{
    private Client $redis;

    public function __construct()
    {
        $this->redis = new Client([
            'scheme' => 'tcp',
            'host' => 'redis',
            'port' => 6379,
        ]);
    }

    public function save(string $taskId, array $data): void
    {
        $this->redis->set("task:$taskId", json_encode($data));
    }

    public function get(string $taskId): ?array
    {
        $value = $this->redis->get("task:$taskId");
        return $value ? json_decode($value, true) : null;
    }
}
