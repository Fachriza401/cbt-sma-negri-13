<?php

namespace App\Events;

use App\Enums\SessionStatus;
use App\Models\ExamSession;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SessionStatusChanged implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public ExamSession $session,
        public SessionStatus $status,
        public ?string $reason = null,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('session.'.$this->session->id),
            new PrivateChannel('proctors'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'session:status';
    }

    public function broadcastWith(): array
    {
        return [
            'session_id' => $this->session->id,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'reason' => $this->reason,
            'locked_at' => $this->session->locked_at?->toIso8601String(),
            'expires_at' => $this->session->expires_at?->toIso8601String(),
            'student_name' => $this->session->student->name,
            'class_name' => $this->session->student->class_name,
        ];
    }
}
