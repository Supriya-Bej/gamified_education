<?php

namespace App\Services;

use App\Models\UserRegister;

class StudentThemeService
{
    /**
     * Interest / alias -> canonical theme key map.
     *
     * @var array<string, string>
     */
    private const THEME_ALIASES = [
        // Chess
        'chess' => 'chess',
        'strategy' => 'chess',

        // Coding
        'coding' => 'coding',
        'programming' => 'coding',
        'software' => 'coding',
        'web development' => 'coding',

        // Technology
        'computer' => 'technology',
        'computers' => 'technology',
        'technology' => 'technology',

        // Music
        'singing' => 'music',
        'song' => 'music',
        'songs' => 'music',
        'music' => 'music',
        'guitar' => 'music',
        'piano' => 'music',
        'sing' => 'music',
        'songwriting' => 'music',
        'instrument' => 'music',
        'instruments' => 'music',
        'violin' => 'music',
        'drums' => 'music',

        // Sports
        'football' => 'sports',
        'cricket' => 'sports',
        'basketball' => 'sports',
        'sports' => 'sports',

        // Mathematics
        'math' => 'mathematics',
        'mathematics' => 'mathematics',

        // Science
        'science' => 'science',
        'physics' => 'science',
        'chemistry' => 'science',
        'biology' => 'science',

        // Environment
        'environment' => 'environment',
        'environmental education' => 'environment',
        'environmental science' => 'environment',
        'eco' => 'environment',
        'nature' => 'environment',
        'plant' => 'environment',
        'green' => 'environment',

        // History
        'history' => 'history',
        'world history' => 'history',
        'ancient history' => 'history',

        // Geography
        'geography' => 'geography',
        'geo' => 'geography',

        // Psychology
        'psychology' => 'psychology',
        'mental health' => 'psychology',

        // Self Improvement
        'self improvement' => 'self_improvement',
        'self-improvement' => 'self_improvement',
        'self_improvement' => 'self_improvement',
        'habits' => 'self_improvement',

        // Creative / Art
        'art' => 'creative',
        'art & design' => 'creative',
        'painting' => 'creative',
        'drawing' => 'creative',
        'creative' => 'creative',
        'design' => 'creative',
        'crafts' => 'creative',
        'craft' => 'creative',
        'color theory' => 'creative',
        'colour theory' => 'creative',
        'illustration' => 'creative',

        // Reading
        'reading' => 'reading',
        'books' => 'reading',

        // Puzzles
        'puzzles' => 'puzzles',
        'puzzle' => 'puzzles',
        'logic' => 'puzzles',

        // General Knowledge
        'gk' => 'general_knowledge',
        'general knowledge' => 'general_knowledge',
        'general_knowledge' => 'general_knowledge',
        'trivia' => 'general_knowledge',

        // Business
        'business' => 'business',

        // Gaming
        'gaming' => 'gaming',
    ];

    /**
     * Resolve an arbitrary interest or theme name to a configured theme key.
     */
    public function resolveThemeKey(?string $name): string
    {
        $themes = config('learning_themes', []);
        $clean = strtolower(trim((string) $name));
        $clean = str_replace('-', '_', $clean);
        $spaced = str_replace('_', ' ', $clean);

        $mapped = self::THEME_ALIASES[$clean]
            ?? self::THEME_ALIASES[$spaced]
            ?? $clean;

        if ($mapped === 'art') {
            $mapped = 'creative';
        }

        return isset($themes[$mapped]) ? $mapped : 'general';
    }

    /**
     * Pick a readable foreground color (#0A0A0C or #FFFFFF) for a hex background.
     */
    public static function contrastTextColor(?string $hex, string $fallback = '#FFFFFF'): string
    {
        $luminance = self::relativeLuminance($hex);
        if ($luminance === null) {
            return $fallback;
        }

        return $luminance > 0.34 ? '#0A0A0C' : '#FFFFFF';
    }

    /**
     * Compute WCAG contrast ratio between two #RRGGBB hex colors.
     */
    public static function contrastRatio(?string $hexA, ?string $hexB): ?float
    {
        $lumA = self::relativeLuminance($hexA);
        $lumB = self::relativeLuminance($hexB);

        if ($lumA === null || $lumB === null) {
            return null;
        }

        $lighter = max($lumA, $lumB);
        $darker = min($lumA, $lumB);

        return ($lighter + 0.05) / ($darker + 0.05);
    }

    private static function relativeLuminance(?string $hex): ?float
    {
        if (! is_string($hex) || preg_match('/\A#([0-9a-fA-F]{6})\z/', trim($hex), $matches) !== 1) {
            return null;
        }

        $rgb = [
            hexdec(substr($matches[1], 0, 2)) / 255,
            hexdec(substr($matches[1], 2, 2)) / 255,
            hexdec(substr($matches[1], 4, 2)) / 255,
        ];

        $linear = array_map(
            fn (float $c) => $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4,
            $rgb
        );

        return 0.2126 * $linear[0] + 0.7152 * $linear[1] + 0.0722 * $linear[2];
    }

    /**
     * Get the active theme for the logged-in student.
     *
     * Theme priority:
     *
     * 1. Dashboard focus selected by student
     * 2. Previously selected focus stored in session
     * 3. Chess when it is one of the registered interests
     * 4. Matching AI visual theme, or the first supported interest
     * 5. General theme
     */
    public function getTheme(
        UserRegister $user,
        ?string $focus = null
    ): array {
        $preference = $user->preferences;

        if (! $preference) {
            return $this->generalTheme();
        }

        $interests = [];

        if (is_array($preference->interests)) {
            $interests = array_values(
                array_filter(
                    $preference->interests,
                    fn ($item) => is_string($item) && trim($item) !== ''
                )
            );
        }

        if (
            empty($interests) &&
            is_string($preference->interests) &&
            trim($preference->interests) !== ''
        ) {
            $interests = [trim($preference->interests)];
        }

        $aiProfile = is_array($preference->ai_profile)
            ? $preference->ai_profile
            : [];

        $themes = config('learning_themes', []);
        $requestedFocus = is_string($focus) ? trim($focus) : '';

        if ($requestedFocus !== '') {
            session([
                $this->focusSessionKey($user) => $requestedFocus,
            ]);
        }

        $storedFocus = session($this->focusSessionKey($user));
        $activeFocus = $requestedFocus !== '' ? $requestedFocus : $storedFocus;

        if (is_string($activeFocus) && trim($activeFocus) !== '') {
            $themeKey = $this->resolveThemeKey($activeFocus);
        } else {
            $hasChessInterest = collect($interests)->contains(
                fn ($item) => stripos((string) $item, 'chess') !== false
            );

            if ($hasChessInterest) {
                $themeKey = 'chess';
            } else {
                $interestThemeKeys = collect($interests)
                    ->map(fn ($item) => $this->resolveThemeKey((string) $item))
                    ->filter(fn ($key) => $key !== 'general')
                    ->unique()
                    ->values();

                $aiThemeKey = $this->resolveThemeKey(
                    $aiProfile['visual_theme'] ?? 'general'
                );

                $aiThemeMatchesInterest = $aiThemeKey !== 'general'
                    && $interestThemeKeys->contains($aiThemeKey);

                $themeKey = $aiThemeMatchesInterest
                    ? $aiThemeKey
                    : ($interestThemeKeys->first() ?? $aiThemeKey);
            }
        }

        if (! isset($themes[$themeKey])) {
            $themeKey = 'general';
        }

        $themeConfig = $themes[$themeKey] ?? ($themes['general'] ?? []);

        $rawAiTheme = strtolower(trim((string) ($aiProfile['visual_theme'] ?? '')));
        $normalizedAiTheme = $rawAiTheme !== '' ? $this->resolveThemeKey($rawAiTheme) : '';
        $profileMatchesTheme = $normalizedAiTheme !== '' && $normalizedAiTheme === $themeKey;

        $aiRank = $profileMatchesTheme && is_string($aiProfile['rank_title'] ?? null) && trim($aiProfile['rank_title']) !== ''
            ? trim($aiProfile['rank_title'])
            : null;

        return [
            'themeKey' => $themeKey,
            'themeConfig' => $themeConfig,
            'theme' => $themeConfig['name'] ?? 'General',
            'themeIcon' => $themeConfig['icon'] ?? '✦',
            'rankTitle' => $aiRank ?? ($themeConfig['gamified_rank'] ?? 'Explorer'),
            'difficulty' => $preference->experience_level ?? 'beginner',
            'labels' => $themeConfig['gamified_labels'] ?? [],
            'aiProfile' => $aiProfile,
            'profileMatchesTheme' => $profileMatchesTheme,
            'interests' => $interests,
        ];
    }

    /**
     * Default theme when student preference is not available.
     */
    private function generalTheme(): array
    {
        $themeConfig = config('learning_themes.general', []);

        return [
            'themeKey' => 'general',
            'themeConfig' => $themeConfig,
            'theme' => $themeConfig['name'] ?? 'General',
            'themeIcon' => $themeConfig['icon'] ?? '✦',
            'rankTitle' => $themeConfig['gamified_rank'] ?? 'Explorer',
            'difficulty' => 'beginner',
            'labels' => $themeConfig['gamified_labels'] ?? [],
            'aiProfile' => [],
            'profileMatchesTheme' => false,
            'interests' => [],
        ];
    }

    private function focusSessionKey(UserRegister $user): string
    {
        return 'student_theme_focus_'.$user->getKey();
    }
}
