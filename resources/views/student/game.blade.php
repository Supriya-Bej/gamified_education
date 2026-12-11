@php
    $student = auth('student')->user();
    $themeService = app(\App\Services\StudentThemeService::class);
    $themeData = $student ? $themeService->getTheme($student) : ['themeConfig' => config('learning_themes.general', [])];
    $themeConfig = $themeData['themeConfig'] ?? [];
    $bg = $themeConfig['background'] ?? '#07111f';
    $surface = $themeConfig['surface'] ?? 'rgba(255, 255, 255, 0.08)';
    $border = $themeConfig['border'] ?? 'rgba(255, 255, 255, 0.15)';
    $textMain = $themeConfig['text'] ?? '#ffffff';
    $textMuted = $themeConfig['muted'] ?? 'rgba(255, 255, 255, 0.75)';
    $secondary = $themeConfig['secondary'] ?? '#38bdf8';
    $glow = $themeConfig['glow'] ?? 'rgba(56, 189, 248, 0.25)';
    $onSecondary = \App\Services\StudentThemeService::contrastTextColor($secondary, '#07111f');
    $icon = $themeData['themeIcon'] ?? ($themeConfig['icon'] ?? '🎮');
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>{{ $game->name }} - EcoQuest</title>

    <link rel="stylesheet"
        href="{{ asset('Asset/Bootstrap-5/css/bootstrap.min.css') }}">

    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, {{ $glow }}, transparent 40%),
                {{ $bg }};
            color: {{ $textMain }};
        }

        .game-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .game-card {
            width: 100%;
            max-width: 850px;
            padding: 45px;
            border-radius: 30px;
            background: {{ $surface }};
            border: 1px solid {{ $border }};
            backdrop-filter: blur(15px);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.22);
        }

        .game-icon {
            width: 90px;
            height: 90px;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            font-size: 42px;
            background: {{ $themeConfig['surface_alt'] ?? 'rgba(255, 255, 255, 0.12)' }};
            border: 1px solid {{ $border }};
        }

        .game-title {
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 800;
            color: {{ $secondary }};
        }

        .game-description {
            color: {{ $textMuted }};
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .difficulty {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 50px;
            background: {{ $themeConfig['surface_alt'] ?? 'rgba(255, 255, 255, 0.12)' }};
            border: 1px solid {{ $border }};
            margin-bottom: 25px;
        }

        .start-game-btn {
            border: none;
            padding: 14px 30px;
            border-radius: 14px;
            font-weight: 700;
            background: {{ $secondary }};
            color: {{ $onSecondary }};
        }
    </style>
    @include('student.partials.theme-background', [
        'patternThemeKey' => $themeData['themeKey'] ?? 'general',
        'patternColor' => $secondary,
        'patternDarkMode' => ($themeConfig['color_mode'] ?? 'dark') === 'dark',
    ])
</head>

<body>

    <div class="game-wrapper">

        <div class="game-card">

            <div class="game-icon">
                {{ $icon }}
            </div>

            <div class="difficulty">
                {{ ucfirst($game->difficulty) }}
            </div>

            <h1 class="game-title">
                {{ $game->name }}
            </h1>

            <p class="game-description">
                {{ $game->description }}
            </p>

            <hr class="border-secondary my-4">

            <p>
                <strong>Your Quest:</strong>
                {{ $task->title }}
            </p>

            <button class="start-game-btn mt-3">
                🚀 Start Game
            </button>

        </div>

    </div>

</body>

</html>