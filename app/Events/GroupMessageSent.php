<?php

namespace App\Events;

use App\Models\GroupMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class GroupMessageSent implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $message;
    public $groupId;

    /**
     * Create a new event instance.
     *
     * @param \App\Models\GroupMessage $message
     * @param int $groupId
     */
    public function __construct(GroupMessage $message, $groupId)
    {
        $this->message = $message;
        $this->groupId = $groupId;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        // Broadcast to a channel unique to this group
        return new PresenceChannel('groupchat.' . $this->groupId);
    }

    public function broadcastWith()
    {
        return [
            'message' => $this->message->load('sender'),
            'groupId' => $this->groupId,
        ];
    }
}
