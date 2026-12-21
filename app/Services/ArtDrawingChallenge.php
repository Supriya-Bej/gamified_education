<?php

namespace App\Services;

use App\Models\LearningTask;

class ArtDrawingChallenge
{
    private const TARGETS = [
        'circle' => [
            'label' => 'circle',
            'instruction' => 'Draw one closed, round circle around the guide.',
        ],
        'triangle' => [
            'label' => 'triangle',
            'instruction' => 'Draw one closed triangle around the guide.',
        ],
        'square' => [
            'label' => 'square',
            'instruction' => 'Draw one closed square around the guide.',
        ],
        'star' => [
            'label' => 'five-point star',
            'instruction' => 'Draw one closed five-point star around the guide.',
        ],
        'heart' => [
            'label' => 'heart',
            'instruction' => 'Draw one closed heart around the guide.',
        ],
    ];

    public static function targetKeyForIndex(int $index): string
    {
        $keys = array_keys(self::TARGETS);

        return $keys[max(0, $index) % count($keys)];
    }

    /**
     * @return array{key: string, label: string, instruction: string}
     */
    public static function forTask(LearningTask $task): array
    {
        $targetKey = data_get($task->game_data, 'drawing_target');
        if (! is_string($targetKey) || ! isset(self::TARGETS[$targetKey])) {
            $targetKey = self::targetKeyForIndex(max(0, (int) $task->id - 1));
        }

        // return [
        //     'key' => $targetKey,
        //     ...self::TARGETS[$targetKey],
        // ];
        return array_merge(
            ['key' => $targetKey],
            self::TARGETS[$targetKey]
        );
    }

    /**
     * @param  array<int, array<string, mixed>>  $tasks
     * @param  array<string, array<int, string>>  $previousTaskTitles
     * @return array<int, array<string, mixed>>
     */
    public static function assignTargets(array $tasks, array $previousTaskTitles): array
    {
        $targetIndex = count($previousTaskTitles['art_color_theory'] ?? []);

        foreach ($tasks as &$task) {
            if (($task['game_type'] ?? null) !== 'art_color_theory') {
                continue;
            }

            if (! is_array($task['game_data'] ?? null)) {
                $task['game_data'] = [];
            }

            $task['game_data']['drawing_target'] = self::targetKeyForIndex($targetIndex);
            $targetIndex++;
        }
        unset($task);

        return $tasks;
    }
}
