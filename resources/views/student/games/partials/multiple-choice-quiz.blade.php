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
        .art-canvas {
            display: block;
            width: 100%;
            height: auto;
            border: 1px solid #e8dce2;
            border-radius: 14px;
            background: #fff;
            cursor: crosshair;
            touch-action: none;
        }
        .art-canvas-wrap { position: relative; }
        .art-drawing-guide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }
        .art-target-instruction { margin: 8px 0; color: #55485a; }
        .art-tools { display: flex; align-items: center; flex-wrap: wrap; gap: 9px; margin: 12px 0; }
        .art-tools button, .art-tools label {
            border: 1px solid #e8dce2;
            border-radius: 9px;
            padding: 7px 10px;
            background: #fff;
            color: #453b50;
            font: inherit;
            font-size: .82rem;
            font-weight: 700;
        }
        .art-tools button { cursor: pointer; }
        .art-tools button[aria-pressed="true"] { border-color: #b445a8; background: #fae8f7; }
        .art-tools input[type="range"] { width: 90px; vertical-align: middle; }
        .art-palette { display: flex; gap: 7px; }
        .art-color {
            width: 28px;
            height: 28px;
            padding: 0 !important;
            border: 2px solid #fff !important;
            border-radius: 50% !important;
            box-shadow: 0 0 0 1px #d8cbd3;
        }
        .art-studio-status { min-height: 1.4em; margin: 8px 0 0; color: #6b6473; font-size: .85rem; }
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
        .rhythm-challenge {
            margin-top: 16px;
            padding: 16px;
            border: 1px solid rgba(56,189,248,.26);
            border-radius: 14px;
            background: rgba(15,23,42,.66);
        }
        .rhythm-beats { display: flex; justify-content: center; gap: 12px; margin: 12px 0; }
        .rhythm-beat {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border: 2px solid #64748b;
            border-radius: 50%;
            color: #cbd5e1;
            font-weight: 900;
            transition: transform .12s ease, background .12s ease, border-color .12s ease;
        }
        .rhythm-beat.is-active { transform: scale(1.22); border-color: #38bdf8; background: #38bdf8; color: #082f49; }
        .rhythm-beat.is-hit { border-color: #4ade80; background: #4ade80; color: #052e16; }
        .rhythm-challenge-actions { display: flex; justify-content: center; flex-wrap: wrap; gap: 9px; }
        .rhythm-challenge button { cursor: pointer; }
        .rhythm-challenge button:disabled { cursor: not-allowed; opacity: .55; }
        .rhythm-feedback { min-height: 1.5em; margin: 10px 0 0; text-align: center; color: #cbd5e1; }
        @media (prefers-reduced-motion: reduce) {
            .rhythm-beat { transition: none; }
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
        .options.has-mini-game { display: block; }
        .mini-game {
            overflow: hidden;
            border: 1px solid color-mix(in srgb, var(--quest-accent) 32%, transparent);
            border-radius: 18px;
            background: linear-gradient(135deg, color-mix(in srgb, var(--quest-accent) 12%, #0f172a), rgba(15, 23, 42, .94));
        }
        .mini-game-heading { padding: 16px 18px 10px; }
        .mini-game-heading strong { display: block; color: var(--quest-accent); font-size: .9rem; }
        .mini-game-heading p { margin: 5px 0 0; color: #cbd5e1; font-size: .88rem; }
        .mini-game-stage { position: relative; min-height: 120px; padding: 16px; }
        .mini-game-choices { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; }
        .mini-game-choice {
            min-height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            text-align: center;
            border-color: color-mix(in srgb, var(--quest-accent) 30%, #475569);
        }
        .mini-game-choice[aria-pressed="true"] { border-color: var(--quest-accent); box-shadow: 0 0 0 2px color-mix(in srgb, var(--quest-accent) 25%, transparent); }
        .mini-game-emoji { font-size: 1.5rem; }
        .lab-bench { display: flex; justify-content: center; gap: 14px; padding: 8px 0 16px; }
        .lab-beaker {
            width: 52px;
            height: 66px;
            border: 2px solid rgba(125, 211, 252, .75);
            border-top: 0;
            border-radius: 5px 5px 16px 16px;
            background: linear-gradient(to top, color-mix(in srgb, var(--quest-accent) 68%, transparent) 55%, transparent 55%);
            font-size: 1.5rem;
            text-align: center;
            line-height: 66px;
            animation: lab-bob 2s ease-in-out infinite;
        }
        .lab-beaker:nth-child(2) { animation-delay: .2s; }
        .lab-beaker:nth-child(3) { animation-delay: .4s; }
        @keyframes lab-bob { 50% { transform: translateY(-5px); } }
        .mini-game--sports .mini-game-stage {
            border-bottom: 5px solid rgba(255,255,255,.25);
            background: repeating-linear-gradient(90deg, transparent 0 32px, rgba(255,255,255,.035) 32px 34px), linear-gradient(#14532d, #166534);
        }
        .goal-frame {
            width: min(390px, 100%);
            margin: 0 auto 14px;
            padding: 10px;
            border: 5px solid #e2e8f0;
            border-bottom-width: 3px;
            background: repeating-linear-gradient(0deg, transparent 0 21px, rgba(255,255,255,.16) 21px 23px), repeating-linear-gradient(90deg, transparent 0 30px, rgba(255,255,255,.16) 30px 32px);
        }
        .mini-game--sports .mini-game-choices { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .story-clue {
            width: 100%;
            min-height: 54px;
            margin-bottom: 12px;
            border: 1px dashed color-mix(in srgb, var(--quest-accent) 55%, #64748b);
            border-radius: 12px;
            background: rgba(255,255,255,.05);
            color: inherit;
            font: inherit;
            cursor: pointer;
        }
        .story-clue:hover { background: color-mix(in srgb, var(--quest-accent) 12%, transparent); }
        .sequence-track { display: flex; justify-content: center; flex-wrap: wrap; gap: 8px; margin: 8px 0 18px; }
        .sequence-tile {
            min-width: 48px;
            padding: 10px 12px;
            border: 1px solid color-mix(in srgb, var(--quest-accent) 35%, transparent);
            border-radius: 11px;
            background: rgba(255,255,255,.07);
            font-size: 1.15rem;
            font-weight: 800;
            text-align: center;
        }
        .sequence-tile.is-missing { color: var(--quest-accent); border-style: dashed; }
        .circuit-path { display: flex; align-items: center; justify-content: center; gap: 10px; flex-wrap: wrap; margin: 6px 0 16px; color: #bae6fd; font-weight: 800; }
        .circuit-node { padding: 9px 12px; border: 1px solid rgba(34,211,238,.35); border-radius: 10px; background: rgba(34,211,238,.08); }
        .circuit-wire { width: 28px; height: 3px; background: linear-gradient(90deg, var(--quest-accent), #e2e8f0); }
        .mini-game--technology .mini-game-choice[aria-pressed="true"] { background: rgba(34,211,238,.2); }
        .map-stage {
            min-height: 165px;
            padding: 16px;
            border: 1px solid rgba(96,165,250,.24);
            border-radius: 14px;
            background-color: #123047;
            background-image: radial-gradient(ellipse at 18% 42%, #256b57 0 14%, transparent 15%), radial-gradient(ellipse at 67% 30%, #27715e 0 20%, transparent 21%), radial-gradient(ellipse at 80% 75%, #23634f 0 15%, transparent 16%), repeating-linear-gradient(25deg, transparent 0 28px, rgba(96,165,250,.08) 28px 30px);
        }
        .mini-game--gk .mini-game-choices { margin-top: 12px; }
        .mini-game--reading .mini-game-stage { min-height: auto; }
        .mini-game--puzzles .mini-game-stage { text-align: center; }
        .mini-game--puzzles .mini-game-heading { text-align: center; }
        .mini-game--science .mini-game-heading, .mini-game--sports .mini-game-heading,
        .mini-game--technology .mini-game-heading, .mini-game--gk .mini-game-heading { padding-bottom: 14px; }
        .art-quest .mini-game { background: linear-gradient(135deg, #fff2fb, #fffdf9); }
        .art-quest .mini-game-heading p { color: #6b6473; }
        .art-quest .mini-game-choice { color: #332d3a; background: #fffdf9; }
        @media (prefers-reduced-motion: reduce) {
            .lab-beaker { animation: none; }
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
                <div class="visual-lab" aria-label="Digital Art Studio">
                    <div class="visual-lab-header">
                        <span>🖌️ Digital Art Studio</span>
                        <span>Gemini checks your drawing</span>
                    </div>
                    <p class="art-target-instruction"><strong>Target: {{ ucfirst($drawingTarget['label']) }}.</strong> {{ $drawingTarget['instruction'] }} Gemini accepts small differences; a different shape does not earn the point.</p>
                    <div class="art-tools" aria-label="Drawing tools">
                        <div class="art-palette" aria-label="Color palette">
                            <button type="button" class="art-color" data-art-color="#ef4444" style="background:#ef4444" aria-label="Red"></button>
                            <button type="button" class="art-color" data-art-color="#f97316" style="background:#f97316" aria-label="Orange"></button>
                            <button type="button" class="art-color" data-art-color="#eab308" style="background:#eab308" aria-label="Yellow"></button>
                            <button type="button" class="art-color" data-art-color="#22c55e" style="background:#22c55e" aria-label="Green"></button>
                            <button type="button" class="art-color" data-art-color="#3b82f6" style="background:#3b82f6" aria-label="Blue"></button>
                            <button type="button" class="art-color" data-art-color="#8b5cf6" style="background:#8b5cf6" aria-label="Violet"></button>
                        </div>
                        <label for="artCustomColor">Custom <input id="artCustomColor" type="color" value="#b445a8" aria-label="Custom brush color"></label>
                        <label for="artBrushSize">Brush <input id="artBrushSize" type="range" min="2" max="36" value="8"><span id="artBrushSizeValue">8</span>px</label>
                        <button type="button" id="artEraserButton" aria-pressed="false">Eraser</button>
                        <button type="button" id="artUndoButton">Undo</button>
                        <button type="button" id="artClearButton">Clear</button>
                        <button type="button" id="artDownloadButton">Download PNG</button>
                    </div>
                    <div class="art-canvas-wrap">
                        <canvas id="artCanvas" class="art-canvas" width="900" height="420" data-target="{{ $drawingTarget['label'] }}" aria-label="Draw a {{ $drawingTarget['label'] }} on this canvas"></canvas>
                        <svg class="art-drawing-guide" width="900" height="420" viewBox="0 0 900 420" aria-hidden="true">
                            @switch($drawingTarget['key'])
                                @case('triangle')
                                    <path d="M450 105 L560 295 L340 295 Z" fill="none" stroke="#64748b" stroke-width="3" stroke-dasharray="9 9" stroke-linejoin="round" opacity=".42"></path>
                                    @break
                                @case('square')
                                    <rect x="350" y="110" width="200" height="200" rx="8" fill="none" stroke="#64748b" stroke-width="3" stroke-dasharray="9 9" opacity=".42"></rect>
                                    @break
                                @case('star')
                                    <path d="M450 100 L480 178 L564 182 L500 237 L520 320 L450 275 L380 320 L400 237 L336 182 L420 178 Z" fill="none" stroke="#64748b" stroke-width="3" stroke-dasharray="9 9" stroke-linejoin="round" opacity=".42"></path>
                                    @break
                                @case('heart')
                                    <path d="M450 305 C425 280 350 225 350 175 C350 115 425 105 450 155 C475 105 550 115 550 175 C550 225 475 280 450 305 Z" fill="none" stroke="#64748b" stroke-width="3" stroke-dasharray="9 9" stroke-linejoin="round" opacity=".42"></path>
                                    @break
                                @default
                                    <circle cx="450" cy="210" r="100" fill="none" stroke="#64748b" stroke-width="3" stroke-dasharray="9 9" opacity=".42"></circle>
                            @endswitch
                        </svg>
                    </div>
                    <p id="artStudioStatus" class="art-studio-status" role="status" aria-live="polite">Your canvas is ready. Trace the dotted {{ $drawingTarget['label'] }} with your mouse, finger, or stylus.</p>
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
                <div class="rhythm-challenge" id="rhythmChallenge" aria-label="Beat timing challenge">
                    <strong>🥁 Beat Match · Rhythm Challenge</strong>
                    <p id="rhythmInstruction" class="music-status">Tap Start, then hit the button on each of the four beats.</p>
                    <div class="rhythm-beats" aria-label="Four beat indicators">
                        <span class="rhythm-beat">1</span><span class="rhythm-beat">2</span>
                        <span class="rhythm-beat">3</span><span class="rhythm-beat">4</span>
                    </div>
                    <div class="rhythm-challenge-actions">
                        <button type="button" id="rhythmStartButton" class="action">Start beat</button>
                        <button type="button" id="rhythmTapButton" class="action" disabled>Tap the beat · Space</button>
                    </div>
                    <p id="rhythmFeedback" class="rhythm-feedback" role="status" aria-live="polite"></p>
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
                <div id="options" class="options" data-game-mode="{{ in_array($interestKey, ['science', 'sports', 'reading', 'puzzles', 'technology', 'gk'], true) ? $interestKey : '' }}"></div>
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
    const miniGameMode = optionsElement.dataset.gameMode;
    const isArtQuestMode = @json($isArtQuest);
    const isMusicQuestMode = @json($isMusicQuest);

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

    // Digital Art Studio canvas tools
    const artCanvas = document.getElementById('artCanvas');
    if (artCanvas) {
        const artContext = artCanvas.getContext('2d');
        const artStatus = document.getElementById('artStudioStatus');
        const artTargetName = artCanvas.dataset.target;
        const brushSize = document.getElementById('artBrushSize');
        const brushSizeValue = document.getElementById('artBrushSizeValue');
        let artColor = '#b445a8';
        let isDrawing = false;
        let isErasing = false;
        const artHistory = [];

        artContext.fillStyle = '#ffffff';
        artContext.fillRect(0, 0, artCanvas.width, artCanvas.height);

        const rememberArt = () => {
            artHistory.push(artContext.getImageData(0, 0, artCanvas.width, artCanvas.height));
            if (artHistory.length > 20) artHistory.shift();
        };
        const selectArtColor = (color) => {
            artColor = color;
            isErasing = false;
            document.getElementById('artEraserButton').setAttribute('aria-pressed', 'false');
            artStatus.textContent = `Brush color selected: ${color.toUpperCase()}.`;
        };
        const artPoint = (event) => {
            const rect = artCanvas.getBoundingClientRect();
            return {
                x: (event.clientX - rect.left) * artCanvas.width / rect.width,
                y: (event.clientY - rect.top) * artCanvas.height / rect.height,
            };
        };
        document.querySelectorAll('[data-art-color]').forEach((button) => {
            button.addEventListener('click', () => selectArtColor(button.dataset.artColor));
        });
        document.getElementById('artCustomColor').addEventListener('input', (event) => {
            selectArtColor(event.target.value);
        });
        brushSize.addEventListener('input', () => {
            brushSizeValue.textContent = brushSize.value;
        });
        document.getElementById('artEraserButton').addEventListener('click', (event) => {
            isErasing = !isErasing;
            event.currentTarget.setAttribute('aria-pressed', String(isErasing));
            artStatus.textContent = isErasing ? 'Eraser selected.' : 'Brush selected.';
        });
        artCanvas.addEventListener('pointerdown', (event) => {
            event.preventDefault();
            rememberArt();
            isDrawing = true;
            artCanvas.setPointerCapture(event.pointerId);
            const point = artPoint(event);
            artContext.beginPath();
            artContext.moveTo(point.x, point.y);
            artContext.lineTo(point.x, point.y);
            artContext.lineCap = 'round';
            artContext.lineWidth = Number(brushSize.value);
            artContext.strokeStyle = isErasing ? '#ffffff' : artColor;
            artContext.stroke();
        });
        artCanvas.addEventListener('pointermove', (event) => {
            if (!isDrawing) return;
            const point = artPoint(event);
            artContext.lineTo(point.x, point.y);
            artContext.lineCap = 'round';
            artContext.lineWidth = Number(brushSize.value);
            artContext.strokeStyle = isErasing ? '#ffffff' : artColor;
            artContext.stroke();
        });
        const stopDrawing = (event) => {
            if (!isDrawing) return;
            const point = artPoint(event);
            artContext.lineTo(point.x, point.y);
            artContext.stroke();
            isDrawing = false;
            artStatus.textContent = isErasing
                ? `Stroke erased. Keep tracing the ${artTargetName} guide.`
                : `Stroke saved. Keep tracing the ${artTargetName} guide.`;
        };
        artCanvas.addEventListener('pointerup', stopDrawing);
        artCanvas.addEventListener('pointercancel', stopDrawing);
        artCanvas.addEventListener('lostpointercapture', stopDrawing);
        document.getElementById('artUndoButton').addEventListener('click', () => {
            const previous = artHistory.pop();
            if (previous) artContext.putImageData(previous, 0, 0);
            artStatus.textContent = previous ? 'Last drawing action undone.' : 'Nothing to undo yet.';
        });
        document.getElementById('artClearButton').addEventListener('click', () => {
            rememberArt();
            artContext.fillStyle = '#ffffff';
            artContext.fillRect(0, 0, artCanvas.width, artCanvas.height);
            artStatus.textContent = 'Canvas cleared. Start a fresh drawing.';
        });
        document.getElementById('artDownloadButton').addEventListener('click', () => {
            const download = document.createElement('a');
            download.download = 'ecoquest-artwork.png';
            download.href = artCanvas.toDataURL('image/png');
            download.click();
            artStatus.textContent = 'Your artwork download is ready.';
        });
    }

    async function createArtReviewImage() {
        if (!artCanvas) {
            throw new Error('The drawing canvas is unavailable. Reload the page and try again.');
        }

        const artGuide = document.querySelector('.art-drawing-guide');
        if (!artGuide) {
            throw new Error('The drawing guide is unavailable. Reload the page and try again.');
        }

        const reviewCanvas = document.createElement('canvas');
        reviewCanvas.width = artCanvas.width;
        reviewCanvas.height = artCanvas.height;
        const reviewContext = reviewCanvas.getContext('2d');
        if (!reviewContext) {
            throw new Error('The drawing could not be prepared for checking. Please try again.');
        }

        reviewContext.drawImage(artCanvas, 0, 0);
        const guideImage = new Image();
        guideImage.src = `data:image/svg+xml;charset=utf-8,${encodeURIComponent(new XMLSerializer().serializeToString(artGuide))}`;
        try {
            await guideImage.decode();
        } catch {
            throw new Error('The drawing guide could not be prepared for checking. Please try again.');
        }
        reviewContext.drawImage(guideImage, 0, 0, reviewCanvas.width, reviewCanvas.height);

        return reviewCanvas.toDataURL('image/jpeg', 0.82);
    }

    // Interactive Piano & Rhythm Pads (Web Audio API)
    const pianoKeys = [...document.querySelectorAll('.piano-key')];
    const rhythmPads = [...document.querySelectorAll('.rhythm-pad')];
    let musicAudioContext = null;
    const playTone = (freq, duration = 0.35, type = 'triangle') => {
        try {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;
            if (!AudioContextClass) {
                if (musicStatus) musicStatus.textContent = 'Audio is unavailable in this browser; use the visual beat and tap controls.';
                return;
            }
            musicAudioContext = musicAudioContext || new AudioContextClass();
            if (musicAudioContext.state === 'suspended') {
                musicAudioContext.resume().catch(() => {
                    if (musicStatus) musicStatus.textContent = 'Audio could not start. The visual beat challenge is still available.';
                });
            }
            const osc = musicAudioContext.createOscillator();
            const gain = musicAudioContext.createGain();
            osc.type = type;
            osc.frequency.setValueAtTime(freq, musicAudioContext.currentTime);
            gain.gain.setValueAtTime(0.18, musicAudioContext.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, musicAudioContext.currentTime + duration);
            osc.connect(gain);
            gain.connect(musicAudioContext.destination);
            osc.start();
            osc.stop(musicAudioContext.currentTime + duration + 0.02);
        } catch (error) {
            if (musicStatus) musicStatus.textContent = 'Audio could not start. The visual beat challenge is still available.';
        }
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

    // A short timing round gates each music answer, while the existing server grading remains authoritative.
    if (isMusicQuestMode) {
        const rhythmStartButton = document.getElementById('rhythmStartButton');
        const rhythmTapButton = document.getElementById('rhythmTapButton');
        const rhythmFeedback = document.getElementById('rhythmFeedback');
        const rhythmInstruction = document.getElementById('rhythmInstruction');
        const rhythmChallenge = document.getElementById('rhythmChallenge');
        const rhythmBeatIndicators = [...document.querySelectorAll('.rhythm-beat')];
        let rhythmTimes = [];
        let rhythmTaps = [];
        let rhythmTimers = [];
        let rhythmRoundActive = false;
        let rhythmReady = false;

        function resetRhythmRound() {
            rhythmRoundActive = false;
            rhythmReady = false;
            rhythmTimes = [];
            rhythmTaps = [];
            rhythmTimers.forEach((timer) => clearTimeout(timer));
            rhythmTimers = [];
            rhythmBeatIndicators.forEach((beat) => beat.classList.remove('is-active', 'is-hit'));
            rhythmStartButton.disabled = false;
            rhythmStartButton.textContent = 'Start beat';
            rhythmTapButton.disabled = true;
            rhythmFeedback.textContent = '';
            rhythmInstruction.textContent = 'Tap Start, then hit the button on each of the four beats.';
            document.getElementById('quiz-panel').hidden = true;
        }

        function finishRhythmRound() {
            rhythmRoundActive = false;
            rhythmTapButton.disabled = true;
            rhythmStartButton.disabled = false;
            const hitIndexes = [];
            rhythmTimes.forEach((beatTime, index) => {
                const matchedTap = rhythmTaps.some((tapTime, tapIndex) =>
                    !hitIndexes.includes(tapIndex) && Math.abs(tapTime - beatTime) <= 240
                );
                if (matchedTap) {
                    const tapIndex = rhythmTaps.findIndex((tapTime, tapIndex) =>
                        !hitIndexes.includes(tapIndex) && Math.abs(tapTime - beatTime) <= 240
                    );
                    hitIndexes.push(tapIndex);
                    rhythmBeatIndicators[index].classList.add('is-hit');
                }
            });
            const hits = hitIndexes.length;
            if (hits >= 3) {
                rhythmReady = true;
                rhythmFeedback.textContent = `${hits}/4 on the beat — great timing! Pick your answer below.`;
                rhythmInstruction.textContent = 'Beat matched! Now answer the music question.';
                rhythmChallenge.hidden = true;
                document.getElementById('quiz-panel').hidden = false;
            } else {
                rhythmFeedback.textContent = `${hits}/4 on the beat. You need 3 hits — try again!`;
                rhythmInstruction.textContent = 'Listen to the pulse, then tap each beat.';
                rhythmStartButton.textContent = 'Try again';
            }
        }

        function startRhythmRound() {
            resetRhythmRound();
            rhythmRoundActive = true;
            rhythmStartButton.disabled = true;
            rhythmTapButton.disabled = true;
            rhythmInstruction.textContent = 'Get ready… tap on each pulse!';
            const firstBeat = performance.now() + 900;
            const interval = 650;
            rhythmTimes = rhythmBeatIndicators.map((_, index) => firstBeat + index * interval);
            rhythmTimes.forEach((beatTime, index) => {
                rhythmTimers.push(setTimeout(() => {
                    rhythmBeatIndicators.forEach((beat) => beat.classList.remove('is-active'));
                    rhythmBeatIndicators[index].classList.add('is-active');
                    rhythmTapButton.disabled = false;
                    playTone(index === 0 ? 640 : 480, 0.14, 'sine');
                    const staffNote = document.getElementById('staffActiveNote');
                    if (staffNote) staffNote.textContent = `Beat ${index + 1} of 4`;
                }, Math.max(0, beatTime - performance.now())));
            });
            rhythmTimers.push(setTimeout(finishRhythmRound, firstBeat + interval * 3 + 320 - performance.now()));
        }

        function tapRhythm() {
            if (!rhythmRoundActive) return;
            rhythmTaps.push(performance.now());
            rhythmTapButton.classList.add('pulse');
            setTimeout(() => rhythmTapButton.classList.remove('pulse'), 120);
        }

        rhythmStartButton.addEventListener('click', startRhythmRound);
        rhythmTapButton.addEventListener('click', tapRhythm);
        document.addEventListener('keydown', (event) => {
            if (event.code === 'Space' && rhythmRoundActive && !event.repeat) {
                event.preventDefault();
                tapRhythm();
            }
        });
        window.resetMusicRhythm = resetRhythmRound;
    }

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

    function selectOption(option) {
        selectedAnswers[currentQuestion] = option;
        optionsElement.querySelectorAll('[data-option-value]').forEach((choice) => {
            choice.setAttribute('aria-pressed', String(choice.dataset.optionValue === option));
        });
        feedbackElement.textContent = 'Nice choice! You can change it or continue.';
        nextButton.textContent = currentQuestion === questions.length - 1 ? 'Submit answers' : 'Next question';
        nextButton.style.display = 'block';
        updateStageNodes();
    }

    function renderMiniGame(question) {
        const game = document.createElement('section');
        game.className = `mini-game mini-game--${miniGameMode}`;
        game.dataset.gameMode = miniGameMode;
        game.setAttribute('aria-label', `${miniGameMode} interactive challenge`);

        const heading = document.createElement('div');
        heading.className = 'mini-game-heading';
        const title = document.createElement('strong');
        const instruction = document.createElement('p');
        const stage = document.createElement('div');
        stage.className = 'mini-game-stage';

        const instructions = {
            science: ['Field Lab', 'Test an idea: choose the sample that best answers the question.'],
            sports: ['Stadium Challenge', 'Pick your play and aim for the right answer.'],
            reading: ['Story Clue Hunt', 'Open a clue, then choose the detail that solves the question.'],
            puzzles: ['Pattern Workshop', 'Spot the rule, fill the gap, and unlock the next step.'],
            technology: ['Circuit Builder', 'Choose the component that completes the circuit challenge.'],
            gk: ['World Explorer', 'Choose a destination marker to answer the expedition question.'],
        };
        [title.textContent, instruction.textContent] = instructions[miniGameMode];
        heading.append(title, instruction);

        const choiceGrid = document.createElement('div');
        choiceGrid.className = 'mini-game-choices';
        const modeIcons = {
            science: ['🧪', '🧫', '🔬'],
            sports: ['⚽', '🏀', '🏆'],
            reading: ['📖', '📜', '🔎'],
            puzzles: ['🧩', '🔢', '✨'],
            technology: ['🔌', '🔋', '💡'],
            gk: ['📍', '🧭', '🌍'],
        };

        const addChoices = () => {
            choiceGrid.replaceChildren();
            question.options.forEach((option, index) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'option mini-game-choice';
                button.dataset.optionValue = option;
                button.setAttribute('aria-pressed', String(selectedAnswers[currentQuestion] === option));

                const icon = document.createElement('span');
                icon.className = 'mini-game-emoji';
                icon.setAttribute('aria-hidden', 'true');
                icon.textContent = modeIcons[miniGameMode][index % modeIcons[miniGameMode].length];
                const label = document.createElement('span');
                label.textContent = option;
                button.append(icon, label);
                button.addEventListener('click', () => selectOption(option));
                choiceGrid.appendChild(button);
            });
        };

        if (miniGameMode === 'science') {
            const bench = document.createElement('div');
            bench.className = 'lab-bench';
            bench.setAttribute('aria-hidden', 'true');
            ['🧪', '🧪', '🧪'].forEach((emoji) => {
                const beaker = document.createElement('span');
                beaker.className = 'lab-beaker';
                beaker.textContent = emoji;
                bench.appendChild(beaker);
            });
            stage.append(bench, choiceGrid);
            addChoices();
        } else if (miniGameMode === 'sports') {
            const goal = document.createElement('div');
            goal.className = 'goal-frame';
            stage.appendChild(goal);
            goal.appendChild(choiceGrid);
            addChoices();
            choiceGrid.querySelectorAll('.mini-game-choice').forEach((button, index) => {
                button.setAttribute('aria-label', `Goal zone ${index + 1}: ${button.textContent.trim()}`);
            });
        } else if (miniGameMode === 'reading') {
            const clue = document.createElement('button');
            clue.type = 'button';
            clue.className = 'story-clue';
            clue.textContent = '📖 Tap to reveal a reading clue';
            clue.addEventListener('click', () => {
                clue.textContent = '🔎 Clue: reread the question and look for the detail it asks about.';
                clue.disabled = true;
                stage.appendChild(choiceGrid);
                addChoices();
            });
            stage.appendChild(clue);
        } else if (miniGameMode === 'puzzles') {
            const sequence = document.createElement('div');
            sequence.className = 'sequence-track';
            sequence.setAttribute('aria-label', 'Puzzle sequence with a missing value');
            const numbers = String(question.question).match(/\d+/g) || [];
            (numbers.length >= 3 ? numbers.slice(-4) : []).forEach((number) => {
                const tile = document.createElement('span');
                tile.className = 'sequence-tile';
                tile.textContent = number;
                sequence.appendChild(tile);
            });
            const missing = document.createElement('span');
            missing.className = 'sequence-tile is-missing';
            missing.textContent = '?';
            sequence.appendChild(missing);
            stage.append(sequence, choiceGrid);
            addChoices();
        } else if (miniGameMode === 'technology') {
            const path = document.createElement('div');
            path.className = 'circuit-path';
            path.setAttribute('aria-hidden', 'true');
            ['🔋 Power', '⚡', 'Choose a link', '⚡', '💡 Device'].forEach((part, index) => {
                const node = document.createElement('span');
                node.className = index % 2 === 0 ? 'circuit-node' : 'circuit-wire';
                node.textContent = part;
                path.appendChild(node);
            });
            stage.append(path, choiceGrid);
            addChoices();
        } else {
            const map = document.createElement('div');
            map.className = 'map-stage';
            map.setAttribute('role', 'img');
            map.setAttribute('aria-label', 'Illustrated expedition map; select a destination below.');
            stage.append(map, choiceGrid);
            addChoices();
        }

        game.append(heading, stage);
        optionsElement.classList.add('has-mini-game');
        optionsElement.replaceChildren(game);
    }

    function renderQuestion() {
        const question = questions[currentQuestion];
        if (isMusicQuestMode) {
            window.resetMusicRhythm();
            document.getElementById('rhythmChallenge').hidden = false;
        }
        document.getElementById('question-number').textContent = currentQuestion + 1;
        document.getElementById('progress-fill').style.width = `${(currentQuestion / questions.length) * 100}%`;
        updateStageNodes();
        questionElement.textContent = question.question;
        feedbackElement.textContent = '';
        nextButton.style.display = 'none';
        optionsElement.replaceChildren();

        if (miniGameMode) {
            optionsElement.classList.add('has-mini-game');
            renderMiniGame(question);
            return;
        }
        optionsElement.classList.remove('has-mini-game');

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
                selectOption(option);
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
                body: JSON.stringify(isArtQuestMode
                    ? { answers: selectedAnswers, drawing_image: await createArtReviewImage() }
                    : { answers: selectedAnswers }),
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
                resultMessage.textContent = isArtQuestMode
                    ? `${result.correct_answers}/${result.total_questions} correct and circle matched. You earned ${result.xp_earned} XP.`
                    : `${result.correct_answers}/${result.total_questions} correct. You earned ${result.xp_earned} XP.`;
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
                resultMessage.textContent = isArtQuestMode && !result.drawing_correct
                    ? `${result.correct_answers}/${result.total_questions} correct. ${result.drawing_feedback || 'Your drawing did not match the target closely enough.'} Please adjust it and try again. No XP was awarded.`
                    : `${result.correct_answers}/${result.total_questions} correct. You need every answer correct to complete this quest; no XP was awarded.`;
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

    document.addEventListener('keydown', (event) => {
        if (!miniGameMode || event.altKey || event.ctrlKey || event.metaKey) return;
        const choices = optionsElement.querySelectorAll('button[data-option-value]');
        if (/^[1-3]$/.test(event.key) && choices[Number(event.key) - 1]) {
            choices[Number(event.key) - 1].click();
        } else if (event.key === 'Enter' && selectedAnswers[currentQuestion] !== '') {
            nextButton.click();
        }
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
