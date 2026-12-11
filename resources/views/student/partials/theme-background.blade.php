@php
    $bgStudent = auth('student')->user();
    $bgThemeService = app(\App\Services\StudentThemeService::class);
    $bgThemeData = $bgStudent
        ? $bgThemeService->getTheme($bgStudent)
        : [
            'themeKey' => 'general',
            'themeConfig' => config('learning_themes.general', []),
            'aiProfile' => [],
            'profileMatchesTheme' => false,
        ];

    $resolvedBgThemeKey = $patternThemeKey ?? ($themeKey ?? ($bgThemeData['themeKey'] ?? 'general'));
    $resolvedBgConfig = config("learning_themes.{$resolvedBgThemeKey}", $bgThemeData['themeConfig'] ?? config('learning_themes.general', []));
    $resolvedBgDark = isset($patternDarkMode)
        ? (bool) $patternDarkMode
        : (($resolvedBgConfig['color_mode'] ?? 'dark') === 'dark');

    $resolvedBgColor = $patternColor
        ?? ($secondaryColor ?? ($secondary ?? ($resolvedBgConfig['secondary'] ?? '#6C5CE7')));

    $patternUri = \App\Services\StudentThemeService::backgroundPatternDataUri(
        $resolvedBgThemeKey,
        $resolvedBgColor,
        $resolvedBgDark
    );
@endphp
<style>
    body::after {
        content: '';
        position: fixed;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background-image: url("{!! $patternUri !!}");
        background-repeat: repeat;
        background-size: 240px 240px;
        background-position: 0 0;
    }

    main,
    .student-main,
    .main-content,
    .game-wrapper,
    .game-shell {
        position: relative;
        z-index: 1;
    }
</style>
