<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\Element\Image as WordImage;
use PhpOffice\PhpWord\Element\Section;
use PhpOffice\PhpWord\IOFactory;

class QuestionImportService
{
    public const TEMPLATE_HEADERS = [
        'Topik', 'Pertanyaan', 'Opsi A', 'Opsi B', 'Opsi C', 'Opsi D', 'Opsi E',
        'Kunci Jawaban', 'Bobot', 'Pembahasan',
    ];

    public function parse(UploadedFile $file): array
    {
        return strtolower($file->getClientOriginalExtension()) === 'docx'
            ? $this->parseWord($file)
            : $this->parseExcel($file);
    }

    protected function parseExcel(UploadedFile $file): array
    {
        $sheets = Excel::toArray([], $file);
        $sheet = $sheets[0] ?? [];
        $header = array_shift($sheet) ?? [];

        $normalized = collect($header)->map(fn ($cell) => Str::of((string) $cell)->trim()->lower()->replace([' ', '_'], '')->toString())->all();

        $map = [
            'topik' => 'subject_topic',
            'pertanyaan' => 'prompt',
            'opsia' => 'A', 'opsib' => 'B', 'opsic' => 'C', 'opsid' => 'D', 'opsie' => 'E',
            'kuncinjawaban' => 'correct_option_id',
            'kunci' => 'correct_option_id',
            'bobot' => 'weight',
            'pembahasan' => 'explanation',
        ];

        $items = [];
        foreach ($sheet as $row) {
            $mapped = [];
            foreach ($normalized as $i => $key) {
                if (isset($map[$key])) {
                    $mapped[$map[$key]] = trim((string) ($row[$i] ?? ''));
                }
            }
            $items[] = $this->normalize($mapped);
        }

        return ['items' => $items, 'source' => 'excel'];
    }

    protected function parseWord(UploadedFile $file): array
    {
        $document = IOFactory::load($file->getRealPath());
        $raw = [];
        $images = [];
        $current = null;
        $buffer = [];

        $flush = function () use (&$current, &$buffer, &$raw, &$images) {
            if ($current !== null) {
                $current['prompt'] = trim(implode(' ', $buffer));
                if (! empty($images)) {
                    $current['image_paths'] = $images;
                }
                $raw[] = $current;
            }
            $current = null;
            $buffer = [];
            $images = [];
        };

        foreach ($document->getSections() as $section) {
            /** @var Section $section */
            foreach ($section->getElements() as $element) {
                if ($element instanceof WordImage) {
                    $path = $this->storeWordImage($element);
                    if ($path) {
                        $images[] = $path;
                    }

                    continue;
                }

                $text = method_exists($element, 'getText') ? trim((string) $element->getText()) : '';
                if ($text === '') {
                    continue;
                }

                if (preg_match('/^(?:soal\s*)?\d+\s*[.):]?\s*$/iu', $text) || preg_match('/^soal\s*\d+\s*:/iu', $text)) {
                    $flush();
                    $current = ['options' => [], 'weight' => 1];

                    continue;
                }

                if (preg_match('/^topik\s*:\s*(.+)$/iu', $text, $m)) {
                    $current ??= ['options' => [], 'weight' => 1];
                    $current['subject_topic'] = trim($m[1]);

                    continue;
                }

                if (preg_match('/^([A-Ea-e])\s*[.):]\s*(.*)$/u', $text, $m)) {
                    $current ??= ['options' => [], 'weight' => 1];
                    $current['options'][strtoupper($m[1])] = trim($m[2]);

                    continue;
                }

                if (preg_match('/^kunci\s*(?:jawaban)?\s*:\s*([A-Ea-e])\b/iu', $text, $m)) {
                    $current ??= ['options' => [], 'weight' => 1];
                    $current['correct_option_id'] = strtoupper($m[1]);

                    continue;
                }

                if (preg_match('/^bobot\s*:\s*(\d+)/iu', $text, $m)) {
                    $current ??= ['options' => [], 'weight' => 1];
                    $current['weight'] = max(1, (int) $m[1]);

                    continue;
                }

                if (preg_match('/^pembahasan\s*:\s*(.*)$/iu', $text, $m)) {
                    $current ??= ['options' => [], 'weight' => 1];
                    $current['explanation'] = trim($m[1]);

                    continue;
                }

                if ($current !== null) {
                    $buffer[] = $text;
                }
            }
        }
        $flush();

        return ['items' => array_map(fn ($item) => $this->normalize($item), $raw), 'source' => 'word'];
    }

    protected function storeWordImage(WordImage $image): ?string
    {
        try {
            $source = $image->getSource();
            if (! $source || ! file_exists($source)) {
                return null;
            }

            $name = 'questions/'.Str::uuid().'.'.pathinfo($source, PATHINFO_EXTENSION);
            Storage::disk('public')->put($name, file_get_contents($source));

            return $name;
        } catch (\Throwable) {
            return null;
        }
    }

    protected function normalize(array $item): array
    {
        $options = collect($item['options'] ?? [])
            ->filter(fn ($value, $key) => in_array($key, ['A', 'B', 'C', 'D', 'E'], true) && filled($value))
            ->all();

        $correct = strtoupper(trim((string) ($item['correct_option_id'] ?? '')));
        $warnings = [];

        if (trim((string) ($item['prompt'] ?? '')) === '') {
            $warnings[] = 'Pertanyaan kosong';
        }

        if (count($options) < 2) {
            $warnings[] = 'Opsi jawaban kurang dari 2';
        }

        if ($correct === '' || ! array_key_exists($correct, $options)) {
            $warnings[] = 'Kunci jawaban hilang atau tidak cocok dengan opsi';
            $correct = '';
        }

        return [
            'subject_topic' => trim((string) ($item['subject_topic'] ?? '')),
            'prompt' => trim((string) ($item['prompt'] ?? '')),
            'image_path' => $item['image_paths'][0] ?? null,
            'image_caption' => null,
            'options' => $options,
            'correct_option_id' => $correct,
            'weight' => max(1, (int) ($item['weight'] ?? 1)),
            'explanation' => trim((string) ($item['explanation'] ?? '')),
            'warnings' => $warnings,
        ];
    }
}
