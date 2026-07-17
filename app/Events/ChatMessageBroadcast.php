<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatMessageBroadcast implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public string $platform,
        public string $username,
        public string $message,
    ) {}

    public function broadcastOn(): Channel
    {
        return new Channel('live-chat');
    }

    public function broadcastAs(): string
    {
        return 'chat.message';
    }
}