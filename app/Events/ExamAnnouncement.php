<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ExamAnnouncement implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public int $examId,
        public string $title,
        public string $message,
        public string $severity = 'info',
    ) {}

    public function broadcastOn(): Channel
    {
        return new Channel('exam.'.$this->examId);
    }

    public function broadcastAs(): string
    {
        return 'exam:announcement';
    }

    public function broadcastWith(): array
    {
        return [
            'exam_id' => $this->examId,
            'title' => $this->title,
            'message' => $this->message,
            'severity' => $this->severity,
            'sent_at' => now()->toIso8601String(),
        ];
    }
}
