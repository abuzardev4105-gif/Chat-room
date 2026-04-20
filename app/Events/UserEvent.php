<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $chat;
    public $name;
    /**
     * Create a new event instance.
     */
    public function __construct($chat,$name)
    {
        $this->chat = $chat;
        $this->name = $name;

    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn()
    {
        return new Channel('user-register');
    }
    public function broadcastWith(): array
    {
        return [
            'name' => $this->name,
            'message' => $this->chat->message,
        ];
    }
}
