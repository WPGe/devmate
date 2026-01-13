<?php

namespace App\Queue\Notification;

use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

class NotificationProducer
{
    private AMQPStreamConnection $connection;
    private AMQPChannel $channel;

    private string $queue = 'notifications';
    private string $delayQueue = 'notifications_delay';

    public function __construct()
    {
        $this->connection = new AMQPStreamConnection(
            'rabbitmq',
            5672,
            'devmate',
            'devmate'
        );

        $this->channel = $this->connection->channel();

        // -----------------------
        // Delay очередь (должна быть объявлена первой!)
        // -----------------------
        $this->channel->queue_declare(
            $this->delayQueue,
            false,   // passive
            true,    // durable
            false,   // exclusive
            false,   // auto_delete
            false,   // nowait
            [
                'x-message-ttl' => ['I', 60000],
                'x-dead-letter-exchange' => ['S', ''],
                'x-dead-letter-routing-key' => ['S', $this->queue],
            ]
        );

        // -----------------------
        // Основная очередь
        // -----------------------
        $this->channel->queue_declare(
            $this->queue,
            false,
            true,
            false,
            false,
            false,
            [
                'x-dead-letter-exchange' => ['S', ''],
                'x-dead-letter-routing-key' => ['S', $this->delayQueue],
            ]
        );
    }

    public function publish(array $data): void
    {
        $data['attempts'] = $data['attempts'] ?? 0;

        $msg = new AMQPMessage(json_encode($data), [
            'content_type' => 'application/json'
        ]);

        $this->channel->basic_publish($msg, '', $this->queue);

        echo " [x] Task published for user {$data['user_id']}\n";
    }
}
