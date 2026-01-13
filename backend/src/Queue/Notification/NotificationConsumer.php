<?php

namespace App\Queue\Notification;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

class NotificationConsumer
{
    private $connection;
    private $channel;

    private string $queue = 'notifications';
    private string $delayQueue = 'notifications_delay';

    public function __construct()
    {
        $this->connection = new AMQPStreamConnection(
            'rabbitmq', 5672, 'devmate', 'devmate'
        );

        $this->channel = $this->connection->channel();
    }

    public function consume(): void
    {
        echo "[*] Waiting for notifications\n";

        $this->channel->basic_consume(
            $this->queue,
            '',
            false,
            false,
            false,
            false,
            [$this, 'handle']
        );

        while ($this->channel->is_open()) {
            $this->channel->wait();
        }
    }

    public function handle(AMQPMessage $msg): void
    {
        $data = json_decode($msg->body, true);

        $props = $msg->get_properties();

        $attempts = 0;

        if (isset($props['application_headers'])) {
            $headers = $props['application_headers']->getNativeData();

            if (isset($headers['x-death'][0]['count'])) {
                $attempts = $headers['x-death'][0]['count'];
            }
        }

        echo "\nReceived message for user {$data['user_id']} (attempt $attempts)\n";

        // Имитация ошибки – 3 попытки максимум
        if ($attempts < 2) {
            echo "❌ Error sending email. Rejecting and sending to delay queue...\n";

            // reject → уйдёт в DLX → notifications_delay
            $msg->reject(false);
            return;
        }

        // 3-я попытка — считаем успешной
        echo "✅ Email sent to {$data['email']}\n";
        $msg->ack();
    }
}
