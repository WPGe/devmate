<?php

namespace App\Queue;

use PhpAmqpLib\Channel\AMQPChannel;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

class QueueTraining
{
    private AMQPStreamConnection $connection;
    private AMQPChannel $channel;

    private string $queue = 'devmate_training';

    public function __construct()
    {
        $this->connection = new AMQPStreamConnection(
            'rabbitmq',
            5672,
            'devmate',
            'devmate'
        );

        $this->channel = $this->connection->channel();

        // Основная очередь
        $this->channel->queue_declare(
            $this->queue,
            false,
            true,
            false,
            false
        );
    }

    public function publish(string $mode): void
    {
        $data = [
            'mode' => $mode,
            'time' => time(),
        ];

        $msg = new AMQPMessage(json_encode($data), [
            'content_type' => 'application/json'
        ]);

        $this->channel->basic_publish($msg, '', $this->queue);

        echo " [x] Sent message with mode: $mode\n";
    }

    public function consume(): void
    {
        echo " [*] Waiting for messages...\n";

        $this->channel->basic_consume(
            $this->queue,
            '',
            false,
            false,
            false,
            false,
            function (AMQPMessage $msg) {
                $this->handleMessage($msg);
            }
        );

        while ($this->channel->is_open()) {
            $this->channel->wait();
        }
    }

    private function handleMessage(AMQPMessage $msg): void
    {
        $payload = json_decode($msg->body, true);
        $mode = $payload['mode'];

        echo "\n---\nПолучено сообщение: {$msg->body}\n";

        switch ($mode) {
            case 'ack':
                echo " → ACK\n";
                $msg->ack();
                break;

            case 'reject':
                echo " → REJECT (without requeue)\n";
                $msg->reject(false);
                break;

            case 'requeue':
                echo " → REJECT (requeue=true)\n";
                $msg->reject(true);
                break;

            case 'nack':
                echo " → NACK (requeue=false)\n";
                $msg->nack(false);
                break;

            case 'error':
                echo " → Exception thrown\n";
                $msg->reject(false);
                break;

            default:
                echo " → Неизвестный режим: $mode → ACK\n";
                $msg->ack();
        }
    }
}
