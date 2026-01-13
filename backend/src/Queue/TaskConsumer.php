<?php

namespace App\Queue;

use App\Service\TaskResultStorage;
use Exception;
use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

class TaskConsumer
{
    private AMQPStreamConnection $connection;
    private AMQPChannel          $channel;
    private TaskResultStorage    $storage;
    private string $queueName = 'devmate_tasks';


    /**
     * @throws Exception
     */
    public function __construct()
    {
        $this->connection = new AMQPStreamConnection(
            'rabbitmq',
            5672,
            'devmate',
            'devmate'
        );

        $this->channel = $this->connection->channel();
        $this->channel->queue_declare($this->queueName, false, true, false, false);
        $this->storage = new TaskResultStorage();
    }

    public function listen(): void
    {
        echo "👂 Waiting for messages...\n";

        $callback = function (AMQPMessage $msg) {
            $task = json_decode($msg->getBody(), true);
            $taskId = $task['id'] ?? uniqid('unknown_', true);

            echo "⚙️  Processing task: ".json_encode($task).PHP_EOL;

            try
            {
                sleep(1);

                $result = [
                    'status' => 'done',
                    'result' => 'Task successfully processed',
                    'timestamp' => date('c'),
                ];

                $this->storage->save($taskId, $result);

                echo "✅ Done: {$taskId}\n";
            } catch(Exception $e) {
                $this->storage->save($taskId, [
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                ]);

                echo "❌ Error processing task {$taskId}: {$e->getMessage()}\n";
            }
        };

        $this->channel->basic_consume($this->queueName, '', false, true, false, false, $callback);

        while($this->channel->is_open())
        {
            $this->channel->wait();
        }
    }

    /**
     * @throws Exception
     */
    /*public function __destruct()
    {
        $this->channel->close();
        $this->connection->close();
    }*/
}
