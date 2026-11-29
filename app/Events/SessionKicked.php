<?php

namespace App\Events;

use App\Models\ExamSession;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SessionKicked implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public ExamSession $session,
        public string $message = 'Sesi dibuka di perangkat lain. Jawaban tersimpan di server.',
    ) {}

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('session.'.$this->session->id);
    }

    public function broadcastAs(): string
    {
        return 'session:kicked';
    }

    public function broadcastWith(): array
    {
        return [
            'session_id' => $this->session->id,
            'session_epoch' => $this->session->session_epoch,
            'message' => $this->message,
        ];
    }
}
