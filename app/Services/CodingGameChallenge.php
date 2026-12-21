<?php

namespace App\Services;

use App\Models\LearningTask;

class CodingGameChallenge
{
    private const MODES = [
        'block_builder' => [
            'label' => 'Blockly Pattern Builder',
            'intro' => 'Stack visual blocks to build a drawing, then inspect the JavaScript they create.',
            'instructions' => 'Use the visual blocks or JavaScript editor to create a canvas drawing for your quest.',
            'editor_label' => 'Generated JavaScript',
            'starter_code' => "const canvas = document.getElementById(\"previewCanvas\");\nconst ctx = canvas.getContext(\"2d\");\nctx.clearRect(0, 0, canvas.width, canvas.height);\nfor (let i = 0; i < 8; i++) {\n  ctx.fillStyle = \"#38bdf8\";\n  ctx.fillRect(30 + i * 65, 80, 42, 42);\n}",
            'challenges' => [
                'Build a drawing using blocks or JavaScript.',
                'Run your program and adjust it to match the quest.',
            ],
        ],
        'loop_sprint' => [
            'label' => 'Loop Sprint',
            'intro' => 'Repeat a drawing instruction with a loop to complete the pattern quickly.',
            'instructions' => 'Write a JavaScript loop that draws a repeated pattern on the canvas.',
            'editor_label' => 'Loop challenge code',
            'starter_code' => "const canvas = document.getElementById(\"previewCanvas\");\nconst ctx = canvas.getContext(\"2d\");\nctx.clearRect(0, 0, canvas.width, canvas.height);\n// Add a for loop and draw a shape inside it.\n",
            'challenges' => [
                'Use a for or while loop.',
                'Draw at least one visible shape from inside the loop.',
            ],
        ],
        'bug_hunt' => [
            'label' => 'Debug Detective',
            'intro' => 'Find and fix the typo in the starter program, then run the corrected code.',
            'instructions' => 'Debug the starter code by correcting the canvas drawing method.',
            'editor_label' => 'Find and fix the bug',
            'starter_code' => "const canvas = document.getElementById(\"previewCanvas\");\nconst ctx = canvas.getContext(\"2d\");\nctx.clearRect(0, 0, canvas.width, canvas.height);\nctx.fillStyle = \"#f97316\";\nctx.fillRekt(220, 70, 120, 90); // Find the misspelled method.\n",
            'challenges' => [
                'Find the incorrect canvas method name.',
                'Fix the method so the rectangle appears in the preview.',
            ],
        ],
        'pixel_grid' => [
            'label' => 'Pixel Grid Builder',
            'intro' => 'Use nested loops to fill a grid with colorful pixel tiles.',
            'instructions' => 'Create pixel art with nested loops and canvas fillRect calls.',
            'editor_label' => 'Pixel grid JavaScript',
            'starter_code' => "const canvas = document.getElementById(\"previewCanvas\");\nconst ctx = canvas.getContext(\"2d\");\nctx.clearRect(0, 0, canvas.width, canvas.height);\nfor (let row = 0; row < 4; row++) {\n  for (let col = 0; col < 8; col++) {\n    // Draw one tile at this row and column.\n  }\n}\n",
            'challenges' => [
                'Use one loop for rows and another loop for columns.',
                'Draw a fillRect tile inside the inner loop.',
            ],
        ],
    ];

    /**
     * @return array{key: string, label: string, intro: string, instructions: string, editor_label: string, starter_code: string, challenges: array<int, string>}
     */
    public static function forTask(LearningTask $task): array
    {
        $mode = data_get($task->game_data, 'coding_mode');
        if (! is_string($mode) || ! isset(self::MODES[$mode])) {
            $mode = self::modeForIndex(max(0, (int) $task->id - 1));
        }

        return self::forMode($mode);
    }

    /**
     * @return array{key: string, label: string, intro: string, instructions: string, editor_label: string, starter_code: string, challenges: array<int, string>}
     */
    public static function forIndex(int $index): array
    {
        return self::forMode(self::modeForIndex($index));
    }

    /**
     * @return array{key: string, label: string, intro: string, instructions: string, editor_label: string, starter_code: string, challenges: array<int, string>}
     */
    private static function forMode(string $mode): array
    {
        return [
            'key' => $mode,
            ...self::MODES[$mode],
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $tasks
     * @param  array<string, array<int, string>>  $previousTaskTitles
     * @return array<int, array<string, mixed>>
     */
    public static function assignModes(array $tasks, array $previousTaskTitles): array
    {
        $modeIndex = count($previousTaskTitles['creative_coding'] ?? []);

        foreach ($tasks as &$task) {
            if (($task['game_type'] ?? null) !== 'creative_coding') {
                continue;
            }

            if (! is_array($task['game_data'] ?? null)) {
                $task['game_data'] = [];
            }

            $mode = self::forIndex($modeIndex);
            $task['game_data']['coding_mode'] = $mode['key'];
            $task['game_data']['instructions'] = $mode['instructions'];
            $task['game_data']['starter_code'] = $mode['starter_code'];
            $task['game_data']['challenges'] = $mode['challenges'];
            $modeIndex++;
        }
        unset($task);

        return $tasks;
    }

    private static function modeForIndex(int $index): string
    {
        $modes = array_keys(self::MODES);

        return $modes[max(0, $index) % count($modes)];
    }

    public static function submissionPasses(string $code, string $mode): bool
    {
        $code = preg_replace('/\/\*.*?\*\/|(?<!:)\/\/[^\r\n]*/s', '', $code) ?? '';
        $hasCanvasDrawing = preg_match(
            '/\b(?:fillRect|strokeRect|fillText|strokeText|beginPath|arc|lineTo|moveTo)\s*\(/',
            $code
        ) === 1;

        return match ($mode) {
            'loop_sprint' => $hasCanvasDrawing
                && preg_match('/\b(?:for|while)\s*\(/', $code) === 1,
            'bug_hunt' => preg_match('/\bfillRect\s*\(/', $code) === 1
                && preg_match('/\bfillRekt\s*\(/', $code) !== 1,
            'pixel_grid' => preg_match_all('/\bfor\s*\(/', $code) >= 2
                && preg_match('/\bfillRect\s*\(/', $code) === 1,
            default => $hasCanvasDrawing,
        };
    }
}
