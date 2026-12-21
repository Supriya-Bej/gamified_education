@php
    $storedCodingMode = data_get($task->game_data, 'coding_mode');
    $hasSavedCodingMode = is_string($storedCodingMode) && $storedCodingMode === $codingMode['key'];
    $codingStarterCode = $hasSavedCodingMode
        ? data_get($task->game_data, 'starter_code', $codingMode['starter_code'])
        : $codingMode['starter_code'];
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $game->name }} | EcoQuest</title>

    <link rel="stylesheet"
        href="{{ asset('Asset/Bootstrap-5/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background:
                radial-gradient(circle at top left, #1e293b, transparent 35%),
                radial-gradient(circle at bottom right, #312e81, transparent 35%),
                #070b14;
            color: white;
        }

        .game-wrapper {
            min-height: 100vh;
            padding: 35px 20px;
        }

        .game-container {
            max-width: 1100px;
            margin: auto;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
        }

        .back-btn {
            color: white;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, .15);
            padding: 10px 16px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .06);
        }

        .back-btn:hover {
            color: white;
            background: rgba(255, 255, 255, .12);
        }

        .hero-card {
            border-radius: 30px;
            padding: 40px;
            background: rgba(15, 23, 42, .88);
            border: 1px solid rgba(255, 255, 255, .1);
            box-shadow: 0 25px 80px rgba(0, 0, 0, .35);
            backdrop-filter: blur(20px);
        }

        .game-icon {
            width: 75px;
            height: 75px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            background: rgba(255, 255, 255, .1);
            margin-bottom: 20px;
        }

        .badge-custom {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 50px;
            background: rgba(56, 189, 248, .15);
            color: #7dd3fc;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .coding-mode-badge {
            display: inline-block;
            margin: 0 0 15px 8px;
            padding: 8px 15px;
            border-radius: 50px;
            background: rgba(52, 211, 153, .15);
            color: #6ee7b7;
            font-weight: 700;
        }

        h1 {
            font-size: clamp(40px, 7vw, 76px);
            font-weight: 900;
            line-height: .95;
            margin-bottom: 18px;
        }

        .description {
            color: #cbd5e1;
            font-size: 18px;
            max-width: 750px;
        }

        .section {
            margin-top: 35px;
            padding: 28px;
            border-radius: 22px;
            background: rgba(255, 255, 255, .05);
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .section h2 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .mission-box {
            border-left: 4px solid #38bdf8;
            padding: 18px 20px;
            background: rgba(56, 189, 248, .08);
            border-radius: 0 15px 15px 0;
            color: #dbeafe;
        }

        .concept-card {
            padding: 20px;
            border-radius: 18px;
            background: rgba(255, 255, 255, .05);
            height: 100%;
        }

        .concept-number {
            font-size: 30px;
            font-weight: 900;
            color: #38bdf8;
        }

        .code-area {
            width: 100%;
            min-height: 180px;
            resize: vertical;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 18px;
            background: #020617;
            color: #e2e8f0;
            padding: 20px;
            font-family: Consolas, monospace;
            font-size: 16px;
            outline: none;
        }

        .code-area:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, .1);
        }

        .preview-box {
            min-height: 220px;
            border-radius: 20px;
            background: #020617;
            border: 1px solid rgba(255, 255, 255, .1);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        #previewCanvas {
            max-width: 100%;
        }

        .challenge-btn {
            border: none;
            border-radius: 14px;
            padding: 13px 22px;
            font-weight: 800;
            font-size: 16px;
            transition: .2s;
        }

        .run-btn {
            background: #38bdf8;
            color: #020617;
        }

        .run-btn:hover {
            transform: translateY(-2px);
            background: #7dd3fc;
        }

        .reset-btn {
            background: rgba(255, 255, 255, .1);
            color: white;
        }

        .result-box {
            display: none;
            margin-top: 20px;
            padding: 20px;
            border-radius: 18px;
            background: rgba(34, 197, 94, .1);
            border: 1px solid rgba(34, 197, 94, .25);
        }

        .xp-box {
            font-size: 25px;
            font-weight: 900;
        }

        .progress-track {
            height: 10px;
            background: rgba(255, 255, 255, .1);
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: 0%;
            background: #38bdf8;
            transition: width .5s ease;
        }

        @media(max-width:768px) {

            .hero-card {
                padding: 25px;
            }

            .top-bar {
                gap: 15px;
                align-items: flex-start;
            }

            h1 {
                font-size: 48px;
            }

        }

        .snippet-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }
        .snippet-btn {
            border: 1px solid rgba(56, 189, 248, 0.35);
            background: rgba(56, 189, 248, 0.1);
            color: #bae6fd;
            border-radius: 10px;
            padding: 6px 12px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .snippet-btn:hover {
            background: rgba(56, 189, 248, 0.22);
            transform: translateY(-1px);
        }
        .preview-box {
            position: relative;
        }
        .preview-box.show-grid {
            background-image:
                linear-gradient(rgba(56, 189, 248, 0.12) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.12) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        .preview-hud {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }
        .console-output {
            margin-top: 12px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #020617;
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-family: Consolas, monospace;
            font-size: 0.82rem;
            color: #34d399;
            min-height: 40px;
        }
        .blockly-builder {
            display: grid;
            grid-template-columns: minmax(180px, 1fr) minmax(0, 2fr);
            gap: 14px;
            margin: 18px 0 14px;
        }
        .blockly-panel {
            padding: 14px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 14px;
            background: rgba(2,6,23,.55);
        }
        .blockly-panel h3 {
            margin: 0 0 10px;
            color: #bae6fd;
            font-size: .95rem;
            font-weight: 800;
        }
        .block-toolbox, .block-stack { display: grid; gap: 8px; }
        .block-tool, .workspace-block {
            display: flex;
            align-items: center;
            gap: 9px;
            min-height: 42px;
            padding: 8px 10px;
            border: 0;
            border-radius: 10px;
            color: #082f49;
            background: #7dd3fc;
            font-size: .85rem;
            font-weight: 800;
        }
        .block-tool { width: 100%; text-align: left; cursor: pointer; }
        .block-tool:hover { background: #bae6fd; }
        .block-tool[data-block-type="repeat"] { background: #86efac; }
        .workspace-block { justify-content: space-between; cursor: grab; }
        .workspace-block[data-block-type="repeat"] { background: #86efac; }
        .workspace-block[data-block-type="color"] { background: #fcd34d; }
        .workspace-block input[type="color"] { width: 34px; height: 28px; padding: 0; border: 0; background: transparent; cursor: pointer; }
        .block-controls { display: flex; gap: 4px; }
        .block-controls button {
            border: 0;
            border-radius: 6px;
            padding: 4px 7px;
            background: rgba(8,47,73,.14);
            color: #082f49;
            font-weight: 900;
            cursor: pointer;
        }
        .block-workspace { min-height: 122px; }
        .block-workspace.is-empty { display: grid; place-items: center; border: 1px dashed rgba(125,211,252,.35); border-radius: 11px; color: #94a3b8; font-size: .85rem; text-align: center; }
        .code-label { display: block; margin: 12px 0 7px; color: #bae6fd; font-size: .86rem; font-weight: 700; }
        @media(max-width:640px) {
            .blockly-builder { grid-template-columns: 1fr; }
        }
    </style>
    @include('student.partials.theme-background', [
        'patternThemeKey' => 'coding',
        'patternColor' => '#34D399',
        'patternDarkMode' => true,
    ])
</head>

<body>

    <div class="game-wrapper">

        <div class="game-container">

            <!-- TOP BAR -->
            <div class="top-bar">

                <div class="brand">
                    <i class="bi bi-controller"></i>
                    EcoQuest
                </div>

                <a href="{{ route('student.dashboard') }}"
                    class="back-btn">
                    <i class="bi bi-arrow-left"></i>
                    Dashboard
                </a>

            </div>


            <!-- HERO -->
            <div class="hero-card">

                <div class="game-icon">
                    💻
                </div>

                <span class="badge-custom">
                    Creative Coding
                </span>
                <span class="coding-mode-badge">{{ $codingMode['label'] }}</span>

                <h1>
                    {{ $game->name }}
                </h1>

                <p class="description">
                    {{ $game->description }}
                </p>


                <!-- MISSION -->
                <div class="section">

                    <h2>
                        <i class="bi bi-flag"></i>
                        Mission Brief
                    </h2>

                    <div class="mission-box">

                        <strong>Your Quest:</strong>

                        <div class="mt-2">
                            {{ $task->title }}
                        </div>

                        <div class="mt-2 text-secondary">
                            {{ $task->description }}
                        </div>

                    </div>

                </div>


                <!-- LEARN -->
                <div class="section">

                    <h2>
                        <i class="bi bi-lightbulb"></i>
                        Learn Before You Play
                    </h2>

                    <p class="text-secondary">
                        Creative coding means using programming logic to
                        create visual or interactive results. Instead of
                        writing code only to calculate numbers, you can
                        use code to create patterns, shapes, animations,
                        and digital artwork.
                    </p>


                    <div class="row g-3 mt-2">

                        <div class="col-md-4">

                            <div class="concept-card">

                                <div class="concept-number">
                                    01
                                </div>

                                <h5>
                                    Sequence
                                </h5>

                                <p class="text-secondary mb-0">
                                    Programs execute instructions in a
                                    particular order.
                                </p>

                            </div>

                        </div>


                        <div class="col-md-4">

                            <div class="concept-card">

                                <div class="concept-number">
                                    02
                                </div>

                                <h5>
                                    Repetition
                                </h5>

                                <p class="text-secondary mb-0">
                                    Loops allow you to repeat patterns
                                    without writing the same code again.
                                </p>

                            </div>

                        </div>


                        <div class="col-md-4">

                            <div class="concept-card">

                                <div class="concept-number">
                                    03
                                </div>

                                <h5>
                                    Creativity
                                </h5>

                                <p class="text-secondary mb-0">
                                    Programming logic can become a tool
                                    for creating visual ideas.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- PRACTICE -->
                <div class="section">

                    <h2>
                        <i class="bi bi-code-slash"></i>
                        Practice
                    </h2>


                    <p class="text-secondary">
                        {{ data_get($task->game_data, 'instructions',
        'Write JavaScript to create a visual pattern, then run your code.') }}
                    </p>
                    <div class="mission-box mb-3">
                        <strong>{{ $codingMode['label'] }}:</strong>
                        <div class="mt-2">{{ $codingMode['intro'] }}</div>
                    </div>

                    @php($codingChallenges = data_get($task->game_data, 'challenges', []))
                    @if (is_array($codingChallenges) && count($codingChallenges) > 0)
                        <ul class="text-secondary">
                            @foreach ($codingChallenges as $challenge)
                                @if (is_string($challenge) && trim($challenge) !== '')
                                    <li>{{ $challenge }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @endif

                    @if (in_array($codingMode['key'], ['block_builder', 'loop_sprint'], true))
                        <div class="snippet-bar" aria-label="Quick visual code patterns">
                            <button type="button" class="snippet-btn" onclick="applySnippet('squares')">🟦 Square Loop</button>
                            <button type="button" class="snippet-btn" onclick="applySnippet('circles')">🟢 Neon Circles</button>
                            <button type="button" class="snippet-btn" onclick="applySnippet('chess')">♟️ Checker Grid</button>
                            <button type="button" class="snippet-btn" onclick="applySnippet('waves')">〰️ Sine Wave</button>
                        </div>
                    @endif

                    @if (in_array($codingMode['key'], ['block_builder', 'loop_sprint'], true))
                        <div class="blockly-builder" aria-label="Visual code builder">
                            <section class="blockly-panel">
                                <h3>🧩 Add a block</h3>
                                <div class="block-toolbox">
                                    <button type="button" class="block-tool" data-add-block="square">🟦 Draw a square</button>
                                    <button type="button" class="block-tool" data-add-block="circle">🟣 Draw a circle</button>
                                    <button type="button" class="block-tool" data-add-block="repeat">🔁 Repeat a row of squares</button>
                                    <button type="button" class="block-tool" data-add-block="color">🎨 Set paint color</button>
                                </div>
                            </section>
                            <section class="blockly-panel">
                                <h3>Your program <span id="blockCount">(0 blocks)</span></h3>
                                <div id="blockWorkspace" class="block-workspace is-empty" aria-live="polite">
                                    Choose blocks to build a drawing program. Use the arrows to reorder them.
                                </div>
                                <button type="button" class="snippet-btn mt-2" id="clearBlocksButton">Clear blocks</button>
                            </section>
                        </div>
                    @endif

                    <label class="code-label" for="codeInput">{{ $codingMode['editor_label'] }} (you can edit it)</label>
                    <textarea id="codeInput" class="code-area">{{ $codingStarterCode }}</textarea>


                    <div class="d-flex gap-2 mt-3 flex-wrap">

                        <button class="challenge-btn run-btn"
                            id="runCodeButton"
                            onclick="runCode()">

                            <i class="bi bi-play-fill"></i>
                            Run Code

                        </button>

                        <button class="challenge-btn reset-btn"
                            id="resetCodeButton"
                            onclick="resetGame()">

                            <i class="bi bi-arrow-counterclockwise"></i>
                            Reset

                        </button>

                    </div>


                    <!-- PREVIEW -->

                    <div class="mt-4">

                        <div class="preview-hud">
                            <span class="small text-secondary">Live Preview</span>
                            <div class="d-flex align-items-center gap-3 small text-secondary">
                                <span id="canvasCoords">x: 0, y: 0</span>
                                <label class="d-inline-flex align-items-center gap-1" style="cursor:pointer;">
                                    <input type="checkbox" id="toggleCanvasGrid" checked>
                                    <span>Coordinate Grid</span>
                                </label>
                            </div>
                        </div>

                        <div class="preview-box show-grid" id="previewBox">

                            <canvas id="previewCanvas"
                                width="600"
                                height="220">
                            </canvas>

                        </div>

                        <div class="console-output" id="consoleOutput">&gt; Ready. Edit code or pick a pattern above, then click Run Code.</div>

                    </div>


                    <!-- RESULT -->

                    <div id="resultBox"
                        class="result-box">

                        <div class="xp-box" id="xpAward">
                            Checking your code...
                        </div>

                        <div class="mt-2" id="completionMessage" role="status" aria-live="polite">
                            Your code ran. Checking the quest requirements...
                        </div>

                        <div class="progress-track mt-3">
                            <div id="progressFill"
                                class="progress-fill">
                            </div>
                        </div>

                        <div class="mt-3 text-secondary">
                                    Keep editing and running your code until the quest is marked complete.
                        </div>

                    </div>

                </div>


                <!-- REAL WORLD -->
                <div class="section">

                    <h2>
                        <i class="bi bi-globe2"></i>
                        Real-World Connection
                    </h2>

                    <p class="text-secondary mb-0">

                        Creative coding is used in websites, games,
                        interactive art, data visualization, simulations,
                        animations, and digital design. The same programming
                        concepts you practiced here can be used to create
                        real interactive experiences.

                    </p>

                </div>

            </div>

        </div>

    </div>


    <script>
        let completionSubmitted = false;
        let completionRequestInProgress = false;
        let questCompleted = false;
        const codingMode = @json($codingMode['key']);
        const codingModeLabel = @json($codingMode['label']);

        const codeInput = document.getElementById('codeInput');
        const originalCode = codeInput.value;
        const consoleOutput = document.getElementById('consoleOutput');
        const previewCanvasEl = document.getElementById('previewCanvas');
        const blockWorkspace = document.getElementById('blockWorkspace');
        const blockCount = document.getElementById('blockCount');
        let visualBlocks = [];
        let nextBlockId = 1;

        document.getElementById('toggleCanvasGrid')?.addEventListener('change', (e) => {
            document.getElementById('previewBox')?.classList.toggle('show-grid', e.target.checked);
        });

        previewCanvasEl?.addEventListener('mousemove', (e) => {
            const rect = previewCanvasEl.getBoundingClientRect();
            const scaleX = previewCanvasEl.width / rect.width;
            const scaleY = previewCanvasEl.height / rect.height;
            const x = Math.round((e.clientX - rect.left) * scaleX);
            const y = Math.round((e.clientY - rect.top) * scaleY);
            const coordsEl = document.getElementById('canvasCoords');
            if (coordsEl) coordsEl.textContent = `x: ${x}, y: ${y}`;
        });

        function applySnippet(type) {
            if (questCompleted) return;
            const snippets = {
                squares: 'const canvas = document.getElementById("previewCanvas");\nconst ctx = canvas.getContext("2d");\nctx.clearRect(0, 0, canvas.width, canvas.height);\nfor (let i = 0; i < 8; i++) {\n  ctx.fillStyle = `hsl(${i * 35}, 85%, 60%)`;\n  ctx.fillRect(35 + i * 68, 75, 48, 48);\n}',
                circles: 'const canvas = document.getElementById("previewCanvas");\nconst ctx = canvas.getContext("2d");\nctx.clearRect(0, 0, canvas.width, canvas.height);\nfor (let i = 0; i < 6; i++) {\n  ctx.beginPath();\n  ctx.strokeStyle = "#34d399";\n  ctx.lineWidth = 3;\n  ctx.arc(90 + i * 85, 110, 28 + (i % 2) * 14, 0, Math.PI * 2);\n  ctx.stroke();\n}',
                chess: 'const canvas = document.getElementById("previewCanvas");\nconst ctx = canvas.getContext("2d");\nctx.clearRect(0, 0, canvas.width, canvas.height);\nfor (let r = 0; r < 4; r++) {\n  for (let c = 0; c < 12; c++) {\n    ctx.fillStyle = (r + c) % 2 === 0 ? "#f8fafc" : "#334155";\n    ctx.fillRect(60 + c * 40, 30 + r * 40, 40, 40);\n  }\n}',
                waves: 'const canvas = document.getElementById("previewCanvas");\nconst ctx = canvas.getContext("2d");\nctx.clearRect(0, 0, canvas.width, canvas.height);\nfor (let x = 20; x < 580; x += 14) {\n  const y = 110 + Math.sin(x * 0.03) * 55;\n  ctx.fillStyle = "#38bdf8";\n  ctx.fillRect(x, y, 8, 8);\n}',
            };
            if (snippets[type]) {
                visualBlocks = [];
                renderBlocks();
                codeInput.value = snippets[type];
                runCode();
            }
        }

        function blockSource() {
            const lines = [
                'const canvas = document.getElementById("previewCanvas");',
                'const ctx = canvas.getContext("2d");',
                'ctx.clearRect(0, 0, canvas.width, canvas.height);',
                'let paintColor = "#38bdf8";',
            ];
            visualBlocks.forEach((block, index) => {
                const color = JSON.stringify(block.color || '#38bdf8');
                if (block.type === 'color') {
                    lines.push(`paintColor = ${color};`);
                } else if (block.type === 'square') {
                    lines.push('ctx.fillStyle = paintColor;');
                    lines.push(`ctx.fillRect(${35 + (index % 6) * 82}, ${50 + Math.floor(index / 6) * 62}, 48, 48);`);
                } else if (block.type === 'circle') {
                    lines.push('ctx.beginPath();');
                    lines.push('ctx.fillStyle = paintColor;');
                    lines.push(`ctx.arc(${70 + (index % 6) * 88}, ${78 + Math.floor(index / 6) * 65}, 25, 0, Math.PI * 2);`);
                    lines.push('ctx.fill();');
                } else if (block.type === 'repeat') {
                    lines.push(`for (let i = 0; i < ${block.count || 6}; i++) {`);
                    lines.push('  ctx.fillStyle = paintColor;');
                    lines.push('  ctx.fillRect(25 + i * 92, 82, 54, 54);');
                    lines.push('}');
                }
            });
            return lines.join('\n');
        }

        function renderBlocks() {
            if (!blockWorkspace) return;
            blockWorkspace.replaceChildren();
            blockWorkspace.classList.toggle('is-empty', visualBlocks.length === 0);
            if (visualBlocks.length === 0) {
                blockWorkspace.textContent = 'Choose blocks to build a drawing program. Use the arrows to reorder them.';
            }
            visualBlocks.forEach((block, index) => {
                const row = document.createElement('div');
                row.className = 'workspace-block';
                row.dataset.blockType = block.type;
                row.draggable = true;
                const label = document.createElement('span');
                label.textContent = {
                    square: '🟦 Draw square',
                    circle: '🟣 Draw circle',
                    repeat: '🔁 Repeat row',
                    color: '🎨 Set paint',
                }[block.type];
                row.appendChild(label);

                if (block.type === 'color') {
                    const color = document.createElement('input');
                    color.type = 'color';
                    color.value = block.color;
                    color.setAttribute('aria-label', 'Choose paint color');
                    color.addEventListener('input', () => {
                        block.color = color.value;
                        codeInput.value = blockSource();
                    });
                    row.appendChild(color);
                }
                const controls = document.createElement('span');
                controls.className = 'block-controls';
                [['↑', -1, 'Move block up'], ['↓', 1, 'Move block down'], ['×', 0, 'Remove block']].forEach(([text, move, title]) => {
                    const control = document.createElement('button');
                    control.type = 'button';
                    control.textContent = text;
                    control.title = title;
                    control.setAttribute('aria-label', title);
                    control.addEventListener('click', () => {
                        if (title === 'Remove block') {
                            visualBlocks = visualBlocks.filter((item) => item.id !== block.id);
                        } else {
                            const target = index + Number(move);
                            if (target < 0 || target >= visualBlocks.length) return;
                            [visualBlocks[index], visualBlocks[target]] = [visualBlocks[target], visualBlocks[index]];
                        }
                        renderBlocks();
                    });
                    controls.appendChild(control);
                });
                row.appendChild(controls);
                row.addEventListener('dragstart', (event) => {
                    event.dataTransfer.setData('text/plain', block.id);
                    event.dataTransfer.effectAllowed = 'move';
                });
                row.addEventListener('dragover', (event) => event.preventDefault());
                row.addEventListener('drop', (event) => {
                    event.preventDefault();
                    const draggedId = Number(event.dataTransfer.getData('text/plain'));
                    const sourceIndex = visualBlocks.findIndex((item) => item.id === draggedId);
                    if (sourceIndex < 0 || sourceIndex === index) return;
                    const [moved] = visualBlocks.splice(sourceIndex, 1);
                    visualBlocks.splice(index, 0, moved);
                    renderBlocks();
                });
                blockWorkspace.appendChild(row);
            });
            if (blockCount) blockCount.textContent = `(${visualBlocks.length} block${visualBlocks.length === 1 ? '' : 's'})`;
            codeInput.value = blockSource();
        }

        document.querySelectorAll('[data-add-block]').forEach((button) => {
            button.addEventListener('click', () => {
                if (questCompleted) return;
                visualBlocks.push({
                    id: nextBlockId++,
                    type: button.dataset.addBlock,
                    color: '#38bdf8',
                    count: 6,
                });
                renderBlocks();
            });
        });
        document.getElementById('clearBlocksButton')?.addEventListener('click', () => {
            if (questCompleted) return;
            visualBlocks = [];
            renderBlocks();
        });

        function runCode() {
            if (questCompleted || completionRequestInProgress) {
                return;
            }

            const code = codeInput.value;

            const canvas =
                document.getElementById('previewCanvas');

            const ctx =
                canvas.getContext('2d');

            ctx.clearRect(
                0,
                0,
                canvas.width,
                canvas.height
            );
            document.getElementById('resultBox').style.display = 'none';
            document.getElementById('progressFill').style.width = '0%';
            if (consoleOutput) consoleOutput.textContent = '> Running code...';

            try {
                const logs = [];
                const sandboxConsole = {
                    log: (...args) => logs.push(args.map((a) => String(a)).join(' ')),
                };

                /*
                 * Run student's code.
                 */

                const aliases = [];
                if (!/\b(?:const|let|var)\s+canvas\b/.test(code)) {
                    aliases.push('const canvas = gameCanvas;');
                }
                if (!/\b(?:const|let|var)\s+ctx\b/.test(code)) {
                    aliases.push('const ctx = gameContext;');
                }

                const execute = new Function(
                    'gameCanvas',
                    'gameContext',
                    'console',
                    `${aliases.join('\n')}\n${code}`
                );

                execute(canvas, ctx, sandboxConsole);
                if (consoleOutput) {
                    consoleOutput.textContent = logs.length > 0
                        ? '> ' + logs.join(' | ')
                        : '> Rendered to canvas cleanly.';
                }

                /*
                 * Successful result.
                 */

                document.getElementById('resultBox')
                    .style.display = 'block';

                submitCodeForCompletion(code);

            } catch (error) {

                alert(
                    'There is an error in your code:\\n\\n' +
                    error.message
                );

            }

        }

        async function submitCodeForCompletion(code) {
            if (completionSubmitted || completionRequestInProgress) return;
            completionRequestInProgress = true;
            document.getElementById('runCodeButton').disabled = true;

            const message = document.getElementById('completionMessage');
            const xpAward = document.getElementById('xpAward');
            message.textContent = 'Checking your code...';

            try {
                const response = await fetch(@json(route('student.game.complete', $task->id)), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ code })
                });
                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Could not verify your coding challenge.');
                }

                if (data.passed) {
                    completionSubmitted = true;
                    questCompleted = true;
                    xpAward.textContent = `+${data.xp_earned} XP`;
                    message.textContent = `${codingModeLabel} complete! You earned ${data.xp_earned} XP.`;
                    if (Array.isArray(data.badges) && data.badges.length > 0) {
                        const badgeNames = data.badges
                            .map((badge) => `${badge.icon ? `${badge.icon} ` : ''}${badge.name}`)
                            .join(', ');
                        message.textContent += ` New badge${data.badges.length === 1 ? '' : 's'} earned: ${badgeNames}.`;
                    }
                    if (data.certificate?.url) {
                        const certificateLink = document.createElement('a');
                        certificateLink.href = data.certificate.url;
                        certificateLink.textContent = ' View your interest certificate.';
                        message.appendChild(certificateLink);
                    } else if (data.certificate?.status === 'pending_review') {
                        message.textContent += ' Your course certificate is waiting for admin approval.';
                    }
                    document.getElementById('progressFill').style.width = '100%';
                    document.getElementById('resetCodeButton').disabled = true;
                } else {
                    xpAward.textContent = 'No XP awarded';
                    const retryHint = {
                        block_builder: 'Add a canvas drawing command.',
                        loop_sprint: 'Add a for or while loop that draws a shape.',
                        bug_hunt: 'Fix the fillRect typo so the rectangle can be drawn.',
                        pixel_grid: 'Add a fillRect tile inside the nested loops.',
                    }[codingMode] || 'Follow the quest instructions and update your program.';
                    message.textContent = `${retryHint} Update your code and run it again.`;
                }
            } catch (error) {
                xpAward.textContent = 'XP not awarded';
                message.textContent = `${error.message} You can update your code and retry.`;
            } finally {
                completionRequestInProgress = false;
                document.getElementById('runCodeButton').disabled = questCompleted;
            }
        }


        function resetGame() {
            if (questCompleted || completionRequestInProgress) {
                return;
            }
            codeInput.value = originalCode;
            completionSubmitted = false;

            const canvas =
                document.getElementById('previewCanvas');

            const ctx =
                canvas.getContext('2d');

            ctx.clearRect(
                0,
                0,
                canvas.width,
                canvas.height
            );

            document.getElementById('resultBox')
                .style.display = 'none';
            document.getElementById('progressFill').style.width = '0%';
            document.getElementById('xpAward').textContent = 'Ready to check your code';
            document.getElementById('completionMessage').textContent = 'Run your code to check the quest requirements.';

        }
    </script>

</body>

</html>