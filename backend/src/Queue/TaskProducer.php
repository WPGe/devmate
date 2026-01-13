<?php

namespace App\Queue;

use Exception;
use JsonException;
use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use Symfony\Component\Uid\Uuid;

class TaskProducer
{
    private AMQPStreamConnection $connection;
    private AMQPChannel $channel;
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
            'devmate',
        );

        $this->channel = $this->connection->channel();

        $this->channel->queue_declare($this->queueName, false, true, false, false);
    }

    public function publish(array $payload): string
    {
        $taskId = Uuid::v4();

        $messageBody = json_encode([
            'id' => $taskId,
            'payload' => $payload,
        ]);


        $msg = new AMQPMessage($messageBody, ['content_type' => 'application/json']);
        $this->channel->basic_publish($msg, '', $this->queueName);

        echo " [x] Sent task $taskId\n";

        return $taskId;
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
