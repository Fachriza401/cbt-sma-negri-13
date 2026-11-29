<?php

namespace App\Events;

use App\Models\SessionViolation;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ViolationRecorded implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(public SessionViolation $violation) {}

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('proctors');
    }

    public function broadcastAs(): string
    {
        return 'violation:recorded';
    }

    public function broadcastWith(): array
    {
        $session = $this->violation->session;

        return [
            'id' => $this->violation->id,
            'type' => $this->violation->type,
            'detail' => $this->violation->detail,
            'occurred_at' => $this->violation->occurred_at?->toIso8601String(),
            'session_id' => $session?->id,
            'student_name' => $session?->student->name,
            'class_name' => $session?->student->class_name,
            'exam_title' => $session?->exam->title,
            'session_status' => $session?->status->value,
            'violation_count' => $session?->violations()->count(),
        ];
    }
}
