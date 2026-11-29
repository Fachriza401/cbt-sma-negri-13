<?php

namespace App\Services;

use App\Models\ExamSession;
use App\Models\Question;
use Illuminate\Support\Collection;

class ScoringService
{
    public function calculate(ExamSession $session): array
    {
        $questions = Question::query()
            ->where('exam_id', $session->exam_id)
            ->get(['id', 'correct_option_id', 'weight']);

        $answers = $session->answers()->get(['question_id', 'selected_option_id'])
            ->keyBy('question_id');

        return $this->score($questions, $answers);
    }

    public function score(Collection $questions, Collection $answers): array
    {
        if ($questions->isEmpty()) {
            return ['score' => 0, 'correct_count' => 0, 'total_questions' => 0];
        }

        $totalWeight = (int) $questions->sum('weight');
        $correctWeight = 0;
        $correctCount = 0;

        foreach ($questions as $question) {
            $answer = $answers->get($question->id);

            if ($answer && $answer->selected_option_id === $question->correct_option_id) {
                $correctWeight += (int) $question->weight;
                $correctCount++;
            }
        }

        return [
            'score' => $totalWeight > 0 ? (int) round(($correctWeight / $totalWeight) * 100) : 0,
            'correct_count' => $correctCount,
            'total_questions' => $questions->count(),
        ];
    }
}
