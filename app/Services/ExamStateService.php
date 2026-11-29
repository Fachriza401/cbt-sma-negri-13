<?php

namespace App\Services;

use App\Models\ExamSession;
use Illuminate\Support\Facades\Storage;

class ExamStateService
{
    public function build(ExamSession $session): array
    {
        $session->loadMissing(['exam.questions', 'student', 'answers', 'violations']);

        $byId = $session->exam->questions->keyBy('id');
        $order = $session->question_order ?: $byId->keys()->all();
        $optionOrders = $session->option_orders ?? [];
        $answers = $session->answers->keyBy('question_id');
        $flags = array_map('intval', $session->flagged_question_ids ?? []);

        $questions = collect($order)
            ->map(function ($id) use ($byId, $optionOrders) {
                $question = $byId->get((int) $id);
                if (! $question) {
                    return null;
                }

                $options = $question->options ?? [];
                if (! empty($optionOrders[$question->id]) && $session->exam->shuffle_options) {
                    $reordered = [];
                    foreach ($optionOrders[$question->id] as $key) {
                        if (array_key_exists($key, $options)) {
                            $reordered[$key] = $options[$key];
                        }
                    }
                    $options = $reordered;
                }

                return [
                    'id' => $question->id,
                    'topic' => $question->subject_topic,
                    'prompt' => $question->prompt,
                    'image_url' => $question->image_path ? Storage::disk('public')->url($question->image_path) : null,
                    'image_caption' => $question->image_caption,
                    'options' => $options,
                    'weight' => $question->weight,
                ];
            })
            ->filter()
            ->values()
            ->all();

        $answerMap = $answers->mapWithKeys(fn ($answer, $key) => [
            (string) $key => $answer->selected_option_id,
        ])->all();

        return [
            'session_id' => $session->id,
            'exam_id' => $session->exam_id,
            'session_epoch' => $session->session_epoch,
            'status' => $session->status->value,
            'status_label' => $session->status->label(),
            'exam_title' => $session->exam->title,
            'subject' => $session->exam->subject,
            'student_name' => $session->student->name,
            'student_class' => $session->student->class_name,
            'duration_minutes' => $session->exam->duration_minutes,
            'max_violations' => $session->exam->max_violations,
            'violation_count' => $session->violations->count(),
            'locked_at' => $session->locked_at?->toIso8601String(),
            'expires_at' => $session->expires_at?->toIso8601String(),
            'remaining_seconds' => $session->remainingSeconds(),
            'current_index' => $session->current_question_index,
            'questions' => $questions,
            'answers' => $answerMap,
            'flagged' => $flags,
            'show_result_immediately' => $session->exam->show_result_immediately,
            'score' => $session->score,
        ];
    }
}
