@php
    $interestKey = strtolower(trim($game->category ?: $task->category));
    $interestKey = str_replace([' ', '-'], '_', $interestKey);
    $interestAliases = [
        'mathematics' => 'math',
        'programming' => 'coding',
        'strategy' => 'chess',
        'general_knowledge' => 'gk',
        'environmental_education' => 'environment',
        'environmental_science' => 'environment',
        'color_theory' => 'art',
    ];
    $interestKey = $interestAliases[$interestKey] ?? $interestKey;
    $interestThemes = [
        'math' => ['icon' => '🔢', 'accent' => '#34d399', 'message' => 'Warm up your number sense with a challenge made for curious minds.'],
        'science' => ['icon' => '🔬', 'accent' => '#38bdf8', 'message' => 'Explore the clues, test your ideas, and uncover how the world works.'],
        'coding' => ['icon' => '💻', 'accent' => '#818cf8', 'message' => 'Think like a creator and turn each question into your next big idea.'],
        'chess' => ['icon' => '♟️', 'accent' => '#fbbf24', 'message' => 'Plan your next move and sharpen your strategic thinking.'],
        'sports' => ['icon' => '🏅', 'accent' => '#fb7185', 'message' => 'Get in the game and test your knowledge of sports and play.'],
        'art' => ['icon' => '🎨', 'accent' => '#e879f9', 'message' => 'Bring your creative eye and explore a world of color and ideas.'],
        'music' => ['icon' => '🎵', 'accent' => '#38bdf8', 'message' => 'Find the rhythm and explore the patterns behind the music.'],
        'reading' => ['icon' => '📚', 'accent' => '#f59e0b', 'message' => 'Turn the page on a new challenge and follow each clue.'],
        'puzzles' => ['icon' => '🧩', 'accent' => '#a78bfa', 'message' => 'Look for patterns, connect the clues, and solve the challenge.'],
        'technology' => ['icon' => '⚙️', 'accent' => '#22d3ee', 'message' => 'Explore the ideas and inventions shaping our digital world.'],
        'gk' => ['icon' => '🌍', 'accent' => '#60a5fa', 'message' => 'Take a curious tour through fascinating facts about the world.'],
        'environment' => ['icon' => '🌿', 'accent' => '#4ade80', 'message' => 'Discover how small choices can make a big difference for our planet.'],
    ];
    $interestTheme = $interestThemes[$interestKey] ?? [
        'icon' => $gameIcon,
        'accent' => $accentColor,
        'message' => $supportingCopy ?? 'Bring your curiosity and take on this learning challenge.',
    ];
    $interestLabel = $interestKey === 'gk' ? 'GK' : ucfirst($interestKey);
    $isArtQuest = strtolower($game->game_type) === 'art_color_theory';
    $isMusicQuest = strtolower($game->game_type) === 'music_note_rhythm';
    $patternThemeMap = [
        'art' => 'creative',
        'math' => 'mathematics',
        'gk' => 'general_knowledge',
    ];
    $patternThemeKey = $patternThemeMap[$interestKey] ?? $interestKey;
    $patternColor = $isArtQuest ? '#B42374' : $interestTheme['accent'];
    $patternDarkMode = ! $isArtQuest;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $game->name }} | EcoQuest</title>
    <style>
        :root {
            color-scheme: dark;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif;
            background: #09111f;
            color: #f8fafc;
            --quest-accent: {{ $interestTheme['accent'] }};
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at 15% 15%, color-mix(in srgb, var(--quest-accent) 24%, transparent), transparent 34%),
                radial-gradient(circle at 90% 90%, rgba(56, 189, 248, .12), transparent 35%),
                #09111f;
        }
        main { width: min(880px, calc(100% - 32px)); margin: auto; padding: 28px 0 56px; }
        .topbar, .stats { display: flex; align-items: center; gap: 12px; }
        .topbar { justify-content: space-between; margin-bottom: 28px; }
        .topbar a, button { color: inherit; font: inherit; }
        .topbar a, .action {
            text-decoration: none;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 12px;
            padding: 11px 15px;
            background: rgba(255,255,255,.06);
        }
        .card {
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 24px;
            background: rgba(15,23,42,.9);
            padding: clamp(22px, 5vw, 42px);
            box-shadow: 0 28px 80px rgba(0,0,0,.32);
        }
        .eyebrow { color: var(--quest-accent); font-size: .78rem; font-weight: 800; letter-spacing: .12em; }
        h1 { margin: 8px 0; font-size: clamp(2rem, 6vw, 3.4rem); }
        h2 { margin: 0 0 14px; }
        .muted { color: #cbd5e1; line-height: 1.65; }
        .stats { flex-wrap: wrap; margin: 24px 0; }
        .stat { background: #1e293b; border-radius: 12px; padding: 10px 14px; }
        .progress-track { height: 7px; overflow: hidden; border-radius: 8px; background: #263449; margin: 20px 0 28px; }
        .progress-fill { height: 100%; width: 0; background: var(--quest-accent); transition: width .2s ease; }
        .question { margin: 22px 0; font-size: clamp(1.25rem, 4vw, 1.8rem); line-height: 1.5; }
        .options { display: grid; gap: 12px; }
        .option, .next, .retry {
            border: 1px solid #475569;
            border-radius: 13px;
            background: #1e293b;
            padding: 14px 16px;
            text-align: left;
            cursor: pointer;
        }
        .option:hover:not(:disabled), .option[aria-pressed="true"] { border-color: var(--quest-accent); background: #27364a; }
        .option:disabled { cursor: default; opacity: .75; }
        .next { display: none; margin: 22px 0 0 auto; text-align: center; border-color: var(--quest-accent); }
        .feedback { min-height: 25px; margin: 16px 0 0; color: #cbd5e1; }
        .result { margin: 20px 0; font-size: 1.15rem; line-height: 1.6; }
        .error { color: #fecaca; }
        .result-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 20px; }
        .retry { display: none; cursor: pointer; border-color: var(--quest-accent); }
        .music-player {
            margin: 22px 0;
            padding: 18px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 16px;
            background: rgba(255,255,255,.04);
        }
        .music-player label { display: block; margin-bottom: 10px; font-weight: 700; }
        .music-player audio { display: block; width: 100%; margin-top: 14px; }
        .music-status { min-height: 1.5em; margin: 10px 0 0; color: #cbd5e1; }
        .music-track { margin: 0; font-weight: 700; }
        .music-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 12px; }
        .music-actions button { color: inherit; font: inherit; cursor: pointer; }
        .interest-studio {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 0 0 30px;
            padding: 18px 22px;
            border: 1px solid color-mix(in srgb, var(--quest-accent) 30%, transparent);
            border-radius: 18px;
            background: linear-gradient(115deg, color-mix(in srgb, var(--quest-accent) 17%, #0f172a), rgba(15, 23, 42, .88));
        }
        .interest-icon {
            display: grid;
            flex: 0 0 58px;
            width: 58px;
            height: 58px;
            place-items: center;
            border: 1px solid color-mix(in srgb, var(--quest-accent) 42%, transparent);
            border-radius: 17px;
            background: color-mix(in srgb, var(--quest-accent) 18%, transparent);
            font-size: 1.8rem;
        }
        .interest-kicker {
            margin: 0 0 5px;
            color: var(--quest-accent);
            font-size: .73rem;
            font-weight: 900;
            letter-spacing: .13em;
            text-transform: uppercase;
        }
        .interest-message { margin: 0; color: #cbd5e1; line-height: 1.5; }
        [hidden] { display: none !important; }
        @media (max-width: 560px) {
            .topbar { align-items: flex-start; flex-direction: column; }
            .interest-studio { padding: 16px; }
        }
        .art-quest {
            color-scheme: light;
            color: #302b3a;
            background:
                radial-gradient(circle at 12% 18%, rgba(251, 191, 36, .2), transparent 25%),
                radial-gradient(circle at 90% 12%, rgba(232, 121, 249, .18), transparent 28%),
                radial-gradient(circle at 85% 90%, rgba(56, 189, 248, .16), transparent 30%),
                #fff8ed;
        }
        .art-quest .topbar a {
            color: #453b50;
            border-color: rgba(91, 67, 102, .16);
            background: rgba(255, 255, 255, .75);
        }
        .art-quest .card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(115, 82, 91, .16);
            background: rgba(255, 255, 255, .92);
            box-shadow: 0 28px 80px rgba(111, 73, 82, .14);
        }
        .art-quest .card::before {
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            height: 7px;
            background: linear-gradient(90deg, #f97316, #facc15, #22c55e, #38bdf8, #a78bfa, #ec4899);
            content: "";
        }
        .art-quest .eyebrow { color: #b445a8; }
        .art-quest .muted, .art-quest .feedback { color: #6b6473; }
        .art-quest .stat {
            border: 1px solid rgba(115, 82, 91, .1);
            background: #fff7eb;
            color: #55485a;
        }
        .art-quest .progress-track { background: #f0e5e8; }
        .art-quest .progress-fill { background: linear-gradient(90deg, #f97316, #e879f9); }
        .art-quest .option, .art-quest .next, .art-quest .retry {
            border-color: #e8dce2;
            background: #fffdf9;
            color: #332d3a;
            transition: border-color .18s ease, background .18s ease, transform .18s ease, box-shadow .18s ease;
        }
        .art-quest .option:hover:not(:disabled), .art-quest .option[aria-pressed="true"] {
            border-color: #d66acb;
            background: #fff3fc;
            box-shadow: 0 5px 16px rgba(186, 91, 172, .12);
            transform: translateY(-2px);
        }
        .art-quest .next, .art-quest .retry {
            border-color: #d66acb;
            background: #fae8f7;
            color: #71396d;
        }
        .art-quest .error { color: #b4233b; }
        .art-studio {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin: 0 0 30px;
            padding: 18px 22px;
            overflow: hidden;
            border: 1px solid rgba(221, 175, 95, .3);
            border-radius: 18px;
            background: linear-gradient(115deg, #fff4d9, #fff0f8 58%, #edf8ff);
        }
        .studio-copy { position: relative; z-index: 1; }
        .studio-kicker {
            margin: 0 0 5px;
            color: #a44c87;
            font-size: .73rem;
            font-weight: 900;
            letter-spacing: .13em;
        }
        .studio-message { margin: 0; color: #65566a; line-height: 1.5; }
        .pencil-cup {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            flex: 0 0 140px;
            height: 94px;
            padding: 0 12px 10px;
            border-bottom: 8px solid #d5a176;
            border-radius: 8px 8px 20px 20px;
            background: linear-gradient(90deg, #f3d0a6, #ffe2bd 50%, #edc195);
            transform: rotate(-3deg);
        }
        .pencil {
            position: relative;
            width: 14px;
            height: 72px;
            margin: 0 3px;
            border: 1px solid rgba(65, 48, 62, .14);
            border-radius: 5px 5px 2px 2px;
            background: linear-gradient(90deg, rgba(255,255,255,.55), transparent 35%, rgba(0,0,0,.12)), var(--pencil-color);
            box-shadow: 1px 2px 3px rgba(70, 49, 64, .12);
            transform: rotate(var(--pencil-tilt));
            transform-origin: bottom center;
        }
        .pencil::before {
            position: absolute;
            top: -11px;
            left: -1px;
            width: 14px;
            height: 12px;
            background: #f3d5a8;
            clip-path: polygon(50% 0, 100% 100%, 0 100%);
            content: "";
        }
        .pencil::after {
            position: absolute;
            top: -3px;
            left: 6px;
            width: 3px;
            height: 4px;
            background: #50404d;
            clip-path: polygon(50% 0, 100% 100%, 0 100%);
            content: "";
        }
        @media (max-width: 560px) {
            .art-studio { padding: 16px; }
            .pencil-cup { flex-basis: 110px; transform: scale(.85) rotate(-3deg); transform-origin: right center; }
        }

        /* ── Visual Interactive Labs (Art Mixer, Piano & Staff, Subject Stage) ── */
        .visual-lab {
            margin: 20px 0;
            padding: 18px 20px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.04);
        }
        .art-quest .visual-lab {
            border-color: rgba(180, 35, 116, 0.2);
            background: linear-gradient(120deg, #fffdf8, #fff3fa);
        }
        .visual-lab-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 12px;
            font-weight: 800;
            font-size: 0.85rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--quest-accent);
        }
        .art-quest .visual-lab-header { color: #b445a8; }

        .paint-mixer-row {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .paint-jars {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .paint-jar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.16);
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .paint-jar:hover, .paint-jar.active {
            transform: scale(1.14);
            box-shadow: 0 0 0 3px #b445a8;
        }
        .mixed-canvas {
            flex: 1;
            min-width: 190px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 14px;
            border: 1px solid rgba(115, 82, 91, 0.18);
            background: #ffffff;
            color: #302b3a;
        }
        .mixed-blob {
            width: 44px;
            height: 44px;
            border-radius: 54% 46% 62% 38%;
            flex-shrink: 0;
            border: 2px solid rgba(0, 0, 0, 0.08);
            transition: background-color 0.25s ease;
        }
        .option-swatches {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-right: 10px;
            vertical-align: middle;
        }
        .option-swatch {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            display: inline-block;
        }
        .art-quest .option-swatch {
            border-color: rgba(48, 43, 58, 0.22);
        }

        /* Music Piano & Staff */
        .music-staff-live {
            position: relative;
            height: 74px;
            margin-bottom: 14px;
            border-radius: 12px;
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(56, 189, 248, 0.22);
            padding: 8px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
        }
        .music-staff-lines {
            position: absolute;
            left: 56px;
            right: 16px;
            top: 15px;
            bottom: 15px;
            background: repeating-linear-gradient(to bottom, rgba(255, 255, 255, 0.24) 0 1px, transparent 1px 11px);
            pointer-events: none;
        }
        .staff-clef {
            font-size: 2.3rem;
            color: var(--quest-accent);
            z-index: 1;
        }
        .staff-active-note {
            position: relative;
            z-index: 2;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.18);
            border: 1px solid rgba(56, 189, 248, 0.45);
            font-weight: 800;
            font-size: 0.85rem;
            transition: transform 0.15s ease;
        }
        .piano-keys {
            display: flex;
            gap: 5px;
            margin-bottom: 12px;
            overflow-x: auto;
            padding-bottom: 4px;
        }
        .piano-key {
            flex: 1;
            min-width: 38px;
            height: 76px;
            border-radius: 0 0 10px 10px;
            border: 1px solid #94a3b8;
            background: linear-gradient(180deg, #f8fafc, #e2e8f0);
            color: #0f172a;
            font-weight: 800;
            font-size: 0.78rem;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding-bottom: 8px;
            cursor: pointer;
            transition: transform 0.08s ease, background 0.12s ease;
        }
        .piano-key:hover { background: #ffffff; }
        .piano-key.is-playing {
            background: var(--quest-accent);
            color: #09111f;
            transform: translateY(2px);
        }
        .rhythm-pads {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .rhythm-pad {
            border: 1px solid rgba(56, 189, 248, 0.35);
            background: rgba(56, 189, 248, 0.1);
            color: #e2e8f0;
            border-radius: 10px;
            padding: 7px 12px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.12s ease, background 0.12s ease;
        }
        .rhythm-pad.pulse {
            background: var(--quest-accent);
            color: #09111f;
            transform: scale(1.05);
        }

        /* Subject Visual Stage HUD */
        .stage-nodes {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .stage-node {
            flex: 1;
            min-width: 44px;
            height: 40px;
            border-radius: 11px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.04);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.92rem;
            font-weight: 800;
            color: #94a3b8;
            transition: all 0.25s ease;
        }
        .stage-node.is-current {
            border-color: var(--quest-accent);
            background: color-mix(in srgb, var(--quest-accent) 22%, transparent);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px color-mix(in srgb, var(--quest-accent) 28%, transparent);
        }
        .stage-node.is-done {
            border-color: #22c55e;
            background: rgba(34, 197, 94, 0.18);
            color: #86efac;
        }
    </style>
    @include('student.partials.theme-background', [
        'patternThemeKey' => $patternThemeKey,
        'patternColor' => $patternColor,
        'patternDarkMode' => $patternDarkMode,
    ])
</head>
<body class="{{ $isArtQuest ? 'art-quest' : '' }}">
<main>
    <nav class="topbar" aria-label="Game navigation">
        <strong>EcoQuest · {{ $gameIcon }} {{ ucfirst($game->category) }}</strong>
        <a href="{{ route('student.dashboard') }}">Back to dashboard</a>
    </nav>
    <section class="card">
        @unless ($isArtQuest)
            <div class="interest-studio">
                <span class="interest-icon" aria-hidden="true">{{ $interestTheme['icon'] }}</span>
                <div>
                    <p class="interest-kicker">{{ $interestLabel }} quest</p>
                    <p class="interest-message">{{ $interestTheme['message'] }}</p>
                </div>
            </div>
        @endunless
        @if ($isArtQuest)
            <div class="art-studio">
                <div class="studio-copy">
                    <p class="studio-kicker">WELCOME TO YOUR ART STUDIO</p>
                    <p class="studio-message">Pick up your colours and let your creativity lead the way.</p>
                </div>
                <div class="pencil-cup" aria-hidden="true">
                    <span class="pencil" style="--pencil-color: #ef4444; --pencil-tilt: -10deg"></span>
                    <span class="pencil" style="--pencil-color: #f59e0b; --pencil-tilt: -4deg"></span>
                    <span class="pencil" style="--pencil-color: #22c55e; --pencil-tilt: 4deg"></span>
                    <span class="pencil" style="--pencil-color: #3b82f6; --pencil-tilt: 9deg"></span>
                    <span class="pencil" style="--pencil-color: #a855f7; --pencil-tilt: 14deg"></span>
                </div>
            </div>
            <div class="visual-lab" aria-label="Interactive Color Mixer">
                <div class="visual-lab-header">
                    <span>🎨 Interactive Color Mixer</span>
                    <span id="mixerHarmonyLabel">Click any two paint colors to blend</span>
                </div>
                <div class="paint-mixer-row">
                    <div class="paint-jars" id="paintJars">
                        <button type="button" class="paint-jar" data-color="#ef4444" data-name="Red (Warm)" style="background:#ef4444;" aria-label="Red paint"></button>
                        <button type="button" class="paint-jar" data-color="#f97316" data-name="Orange (Warm)" style="background:#f97316;" aria-label="Orange paint"></button>
                        <button type="button" class="paint-jar" data-color="#eab308" data-name="Yellow (Warm)" style="background:#eab308;" aria-label="Yellow paint"></button>
                        <button type="button" class="paint-jar" data-color="#22c55e" data-name="Green (Cool)" style="background:#22c55e;" aria-label="Green paint"></button>
                        <button type="button" class="paint-jar" data-color="#3b82f6" data-name="Blue (Cool)" style="background:#3b82f6;" aria-label="Blue paint"></button>
                        <button type="button" class="paint-jar" data-color="#8b5cf6" data-name="Violet (Cool)" style="background:#8b5cf6;" aria-label="Violet paint"></button>
                    </div>
                    <div class="mixed-canvas">
                        <span id="mixedBlob" class="mixed-blob" style="background:#f97316;"></span>
                        <div>
                            <div id="mixedTitle" style="font-weight:800;font-size:0.88rem;">Red + Yellow = Warm Orange</div>
                            <div id="mixedHint" style="font-size:0.75rem;color:#6b6473;">Explore warm, cool, and complementary blends</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <p class="eyebrow">{{ $gameLabel }}</p>
        <h1>{{ $game->name }}</h1>
        <h2>{{ $task->title }}</h2>
        <p class="muted">{{ $task->description }}</p>
        <p class="muted">{{ data_get($task->game_data, 'instructions') }}</p>
        @if ($isMusicQuest)
            <section class="music-player" aria-label="Music player">
                <label for="music-audio">Quest background music</label>
                <p id="music-track" class="music-track" aria-live="polite"></p>
                <audio id="music-audio" controls autoplay preload="auto" aria-describedby="music-status">
                    Your browser does not support audio playback.
                </audio>
                <div class="music-actions">
                    <button id="music-previous" class="action" type="button" aria-label="Play previous song">Previous song</button>
                    <button id="music-next" class="action" type="button" aria-label="Play next song">Next song</button>
                </div>
                <p id="music-status" class="music-status" role="status" aria-live="polite">Starting quest music…</p>
            </section>
            <section class="visual-lab" aria-label="Interactive Piano and Rhythm Studio">
                <div class="visual-lab-header">
                    <span>🎹 Playable Piano &amp; Beat Studio</span>
                    <span>Tap keys or beat pads to hear notes &amp; timing</span>
                </div>
                <div class="music-staff-live">
                    <div class="music-staff-lines"></div>
                    <span class="staff-clef" aria-hidden="true">𝄞</span>
                    <span id="staffActiveNote" class="staff-active-note">Tap a key below to play</span>
                </div>
                <div class="piano-keys" id="pianoKeys">
                    <button type="button" class="piano-key" data-note="C4" data-freq="261.63">C4</button>
                    <button type="button" class="piano-key" data-note="D4" data-freq="293.66">D4</button>
                    <button type="button" class="piano-key" data-note="E4" data-freq="329.63">E4</button>
                    <button type="button" class="piano-key" data-note="F4" data-freq="349.23">F4</button>
                    <button type="button" class="piano-key" data-note="G4" data-freq="392.00">G4</button>
                    <button type="button" class="piano-key" data-note="A4" data-freq="440.00">A4</button>
                    <button type="button" class="piano-key" data-note="B4" data-freq="493.88">B4</button>
                    <button type="button" class="piano-key" data-note="C5" data-freq="523.25">C5</button>
                </div>
                <div class="rhythm-pads">
                    <button type="button" class="rhythm-pad" data-beats="1" data-label="Quarter Note (1 beat)">♩ Quarter (1 beat)</button>
                    <button type="button" class="rhythm-pad" data-beats="2" data-label="Half Note (2 beats)">𝅗𝅥 Half (2 beats)</button>
                    <button type="button" class="rhythm-pad" data-beats="4" data-label="Whole Note (4 beats)">𝅝 Whole (4 beats)</button>
                    <button type="button" class="rhythm-pad" data-beats="0.5" data-label="Eighth Notes (2 per beat)">♫ Eighth (½ beat)</button>
                </div>
            </section>
        @elseif (! $isArtQuest && is_array($questions) && count($questions) > 0)
            @php
                $stageLabel = match ($interestKey) {
                    'science' => '🔬 Experiment Progress Lab',
                    'sports' => '🏟️ Stadium Field Tracker',
                    'reading' => '📖 Chapter Reading Tracker',
                    'puzzles' => '🧩 Logic Vault Locks',
                    'technology' => '⚡ Circuit Gate Array',
                    'gk' => '🌍 World Expedition Waypoints',
                    default => '✦ Quest Stage Tracker',
                };
                $stageNodeIcon = match ($interestKey) {
                    'science' => '⚗️',
                    'sports' => '⚽',
                    'reading' => '🔖',
                    'puzzles' => '🔑',
                    'technology' => '🔌',
                    'gk' => '📍',
                    default => '★',
                };
            @endphp
            <section class="visual-lab" aria-label="{{ $stageLabel }}">
                <div class="visual-lab-header">
                    <span>{{ $stageLabel }}</span>
                    <span id="stageStatusLabel">Step 1 of {{ count($questions) }}</span>
                </div>
                <div class="stage-nodes" id="stageNodes">
                    @foreach($questions as $qIdx => $qItem)
                        <div class="stage-node {{ $qIdx === 0 ? 'is-current' : '' }}" data-stage-idx="{{ $qIdx }}">
                            <span>{{ $stageNodeIcon }} {{ $qIdx + 1 }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
        @if (is_array($questions) && count($questions) > 0)
            <div class="stats">
                <div class="stat">Question <span id="question-number">1</span>/{{ count($questions) }}</div>
                <div class="stat">Reward {{ $task->xp }} XP</div>
            </div>
            <div class="progress-track" aria-hidden="true"><div id="progress-fill" class="progress-fill"></div></div>
            <div id="quiz-panel">
                <p id="question" class="question"></p>
                <div id="options" class="options"></div>
                <p id="feedback" class="feedback" aria-live="polite"></p>
                <button id="next-button" class="next" type="button">Next question</button>
            </div>
            <div id="result-panel" hidden>
                <h2 id="result-heading">Quest result</h2>
                <p id="result-message" class="result" aria-live="polite"></p>
                <div class="result-actions">
                    <button id="retry-button" class="retry" type="button">Try again</button>
                    <a class="action" href="{{ route('student.dashboard') }}">Return to dashboard</a>
                </div>
            </div>
        @else
            <p class="error" role="alert">This quest has no valid questions and cannot be played.</p>
        @endif
    </section>
</main>
@if (is_array($questions) && count($questions) > 0)
<script>
    const musicAudio = document.getElementById('music-audio');
    const musicStatus = document.getElementById('music-status');
    const musicTrackLabel = document.getElementById('music-track');
    const musicTracks = [
        { title: 'Bright Beginnings', url: @json(asset('audio/ecoquest-music.wav')) },
        { title: 'Forest Adventure', url: @json(asset('audio/ecoquest-forest.wav')) },
        { title: 'Starlight Journey', url: @json(asset('audio/ecoquest-starlight.wav')) },
    ];

    if (musicAudio && musicStatus && musicTrackLabel) {
        let currentMusicTrack = 0;

        function playMusicTrack(index) {
            currentMusicTrack = (index + musicTracks.length) % musicTracks.length;
            const track = musicTracks[currentMusicTrack];
            musicTrackLabel.textContent = `Song ${currentMusicTrack + 1} of ${musicTracks.length}: ${track.title}`;
            musicAudio.src = track.url;
            musicAudio.load();
            musicAudio.play().catch(() => {
                musicStatus.textContent = 'Press play on the music controls to start the quest music.';
            });
        }

        musicAudio.addEventListener('play', () => {
            musicStatus.textContent = 'Music is playing. Use the player or Previous/Next buttons to control it.';
        });

        musicAudio.addEventListener('pause', () => {
            musicStatus.textContent = 'Music is paused.';
        });

        musicAudio.addEventListener('ended', () => {
            playMusicTrack(currentMusicTrack + 1);
        });

        musicAudio.addEventListener('error', () => {
            musicStatus.textContent = 'This song could not be loaded. Use Next song to continue.';
        });

        document.getElementById('music-previous').addEventListener('click', () => {
            playMusicTrack(currentMusicTrack - 1);
        });

        document.getElementById('music-next').addEventListener('click', () => {
            playMusicTrack(currentMusicTrack + 1);
        });

        playMusicTrack(0);
    }

    const questions = @json($questions);
    const completionUrl = @json(route('student.game.complete', $task->id));
    let currentQuestion = 0;
    let selectedAnswers = Array(questions.length).fill('');
    let sending = false;

    const questionElement = document.getElementById('question');
    const optionsElement = document.getElementById('options');
    const feedbackElement = document.getElementById('feedback');
    const nextButton = document.getElementById('next-button');
    const isArtQuestMode = @json($isArtQuest);

    // Interactive Art Paint Mixer
    const paintJars = [...document.querySelectorAll('.paint-jar')];
    if (paintJars.length > 0) {
        let pickedColors = ['#ef4444', '#eab308'];
        const hexToRgb = (hex) => [parseInt(hex.slice(1, 3), 16), parseInt(hex.slice(3, 5), 16), parseInt(hex.slice(5, 7), 16)];
        const blendHex = (h1, h2) => {
            const [r1, g1, b1] = hexToRgb(h1);
            const [r2, g2, b2] = hexToRgb(h2);
            const toHex = (n) => Math.round(n).toString(16).padStart(2, '0');
            return '#' + toHex((r1 + r2) / 2) + toHex((g1 + g2) / 2) + toHex((b1 + b2) / 2);
        };
        paintJars.forEach((jar) => {
            jar.addEventListener('click', () => {
                pickedColors = [pickedColors[1], jar.dataset.color];
                paintJars.forEach((j) => j.classList.toggle('active', pickedColors.includes(j.dataset.color)));
                const blended = blendHex(pickedColors[0], pickedColors[1]);
                document.getElementById('mixedBlob').style.background = blended;
                const names = pickedColors.map((c) => paintJars.find((j) => j.dataset.color === c)?.dataset.name?.split(' ')[0] || c);
                document.getElementById('mixedTitle').textContent = `${names[0]} + ${names[1]} → Blended (${blended.toUpperCase()})`;
            });
        });
    }

    // Interactive Piano & Rhythm Pads (Web Audio API)
    const pianoKeys = [...document.querySelectorAll('.piano-key')];
    const rhythmPads = [...document.querySelectorAll('.rhythm-pad')];
    const playTone = (freq, duration = 0.35, type = 'triangle') => {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = type;
            osc.frequency.setValueAtTime(freq, ctx.currentTime);
            gain.gain.setValueAtTime(0.18, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + duration);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + duration + 0.02);
        } catch (e) {}
    };
    pianoKeys.forEach((key) => {
        key.addEventListener('click', () => {
            key.classList.add('is-playing');
            setTimeout(() => key.classList.remove('is-playing'), 220);
            playTone(parseFloat(key.dataset.freq || '440'), 0.4, 'triangle');
            const staffNote = document.getElementById('staffActiveNote');
            if (staffNote) staffNote.textContent = `♪ Playing ${key.dataset.note} (${Math.round(parseFloat(key.dataset.freq))} Hz)`;
        });
    });
    rhythmPads.forEach((pad) => {
        pad.addEventListener('click', () => {
            const beats = parseFloat(pad.dataset.beats || '1');
            const staffNote = document.getElementById('staffActiveNote');
            if (staffNote) staffNote.textContent = `🥁 ${pad.dataset.label}`;
            pad.classList.add('pulse');
            setTimeout(() => pad.classList.remove('pulse'), 280);
            const count = beats < 1 ? 2 : Math.min(4, Math.round(beats));
            for (let i = 0; i < count; i++) {
                setTimeout(() => playTone(i === 0 ? 520 : 380, 0.12, 'sine'), i * (beats < 1 ? 220 : 360));
            }
        });
    });

    function extractOptionColorSwatches(text) {
        if (!isArtQuestMode) return [];
        const palette = {
            red: '#ef4444', orange: '#f97316', yellow: '#eab308', green: '#22c55e',
            blue: '#3b82f6', violet: '#8b5cf6', purple: '#a855f7', pink: '#ec4899',
            magenta: '#d946ef', cyan: '#06b6d4', teal: '#14b8a6', indigo: '#6366f1',
            gold: '#f59e0b', white: '#ffffff', black: '#111827', brown: '#92400e',
            warm: '#f97316', cool: '#38bdf8',
        };
        const lower = String(text || '').toLowerCase();
        const found = [];
        Object.entries(palette).forEach(([word, hex]) => {
            if (new RegExp(`\\b${word}\\b`).test(lower) && !found.includes(hex)) found.push(hex);
        });
        return found.slice(0, 4);
    }

    function updateStageNodes() {
        const nodes = document.querySelectorAll('.stage-node');
        const label = document.getElementById('stageStatusLabel');
        if (label) label.textContent = `Step ${currentQuestion + 1} of ${questions.length}`;
        nodes.forEach((node, idx) => {
            node.classList.toggle('is-current', idx === currentQuestion);
            node.classList.toggle('is-done', selectedAnswers[idx] !== '' && idx !== currentQuestion);
        });
    }

    function renderQuestion() {
        const question = questions[currentQuestion];
        document.getElementById('question-number').textContent = currentQuestion + 1;
        document.getElementById('progress-fill').style.width = `${(currentQuestion / questions.length) * 100}%`;
        updateStageNodes();
        questionElement.textContent = question.question;
        feedbackElement.textContent = '';
        nextButton.style.display = 'none';
        optionsElement.replaceChildren();

        question.options.forEach((option) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'option';
            button.dataset.optionValue = option;

            const swatches = extractOptionColorSwatches(option);
            if (swatches.length > 0) {
                const swWrap = document.createElement('span');
                swWrap.className = 'option-swatches';
                swWrap.setAttribute('aria-hidden', 'true');
                swatches.forEach((hex) => {
                    const dot = document.createElement('span');
                    dot.className = 'option-swatch';
                    dot.style.background = hex;
                    swWrap.appendChild(dot);
                });
                button.appendChild(swWrap);
            }

            const labelSpan = document.createElement('span');
            labelSpan.textContent = option;
            button.appendChild(labelSpan);

            button.setAttribute('aria-pressed', String(selectedAnswers[currentQuestion] === option));
            button.addEventListener('click', () => {
                selectedAnswers[currentQuestion] = option;
                optionsElement.querySelectorAll('button').forEach((choice) => {
                    choice.setAttribute('aria-pressed', String(choice.dataset.optionValue === option));
                });
                feedbackElement.textContent = 'Answer selected.';
                nextButton.textContent = currentQuestion === questions.length - 1 ? 'Submit answers' : 'Next question';
                nextButton.style.display = 'block';
                updateStageNodes();
            });
            optionsElement.appendChild(button);
        });
    }

    async function submitAnswers() {
        if (sending || selectedAnswers.some((answer) => answer === '')) {
            feedbackElement.textContent = 'Please answer every question before submitting.';
            return;
        }

        sending = true;
        nextButton.disabled = true;
        nextButton.textContent = 'Checking answers…';
        try {
            const response = await fetch(completionUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ answers: selectedAnswers }),
            });
            const result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Could not save your result. Please try again.');
            }

            document.getElementById('quiz-panel').hidden = true;
            document.getElementById('result-panel').hidden = false;
            document.getElementById('progress-fill').style.width = '100%';
            const resultMessage = document.getElementById('result-message');

            if (result.passed) {
                document.getElementById('result-heading').textContent = 'Quest complete!';
                resultMessage.textContent = `${result.correct_answers}/${result.total_questions} correct. You earned ${result.xp_earned} XP.`;
                if (result.badges.length > 0) {
                    resultMessage.textContent += ` Badge unlocked: ${result.badges.map((badge) => badge.name).join(', ')}.`;
                }
                if (result.certificate?.url) {
                    const certificateLink = document.createElement('a');
                    certificateLink.href = result.certificate.url;
                    certificateLink.textContent = ' View your interest certificate.';
                    resultMessage.appendChild(certificateLink);
                } else if (result.certificate?.status === 'pending_review') {
                    resultMessage.textContent += ' Your course certificate is waiting for admin approval.';
                }
            } else {
                document.getElementById('result-heading').textContent = 'Keep practicing';
                resultMessage.textContent = `${result.correct_answers}/${result.total_questions} correct. You need every answer correct to complete this quest; no XP was awarded.`;
                document.getElementById('retry-button').style.display = 'inline-block';
            }
        } catch (error) {
            sending = false;
            nextButton.disabled = false;
            nextButton.textContent = 'Try submitting again';
            feedbackElement.textContent = error.message || 'Could not save your result.';
            feedbackElement.classList.add('error');
        }
    }

    nextButton.addEventListener('click', () => {
        if (selectedAnswers[currentQuestion] === '') {
            feedbackElement.textContent = 'Choose an answer before continuing.';
            return;
        }
        if (currentQuestion === questions.length - 1) {
            submitAnswers();
            return;
        }
        currentQuestion += 1;
        renderQuestion();
    });

    document.getElementById('retry-button').addEventListener('click', () => {
        currentQuestion = 0;
        selectedAnswers = Array(questions.length).fill('');
        sending = false;
        document.getElementById('result-panel').hidden = true;
        document.getElementById('quiz-panel').hidden = false;
        renderQuestion();
    });

    renderQuestion();
</script>
@endif
</body>
</html>
