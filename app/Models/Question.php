<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'subject_topic',
        'prompt',
        'image_path',
        'image_caption',
        'options',
        'correct_option_id',
        'weight',
        'explanation',
        'order_index',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'weight' => 'integer',
            'order_index' => 'integer',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function optionLabels(): array
    {
        return array_keys($this->options ?? []);
    }
}
