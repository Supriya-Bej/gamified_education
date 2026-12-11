<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $game->name }} | EcoQuest</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            background: #08080a;
            color: #f8fafc;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.08), transparent 40%), #08080a;
        }

        main {
            width: min(1040px, calc(100% - 32px));
            margin: 0 auto;
            padding: 24px 0 56px;
        }

        .topbar, .stats {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .topbar {
            margin-bottom: 22px;
        }

        .topbar strong {
            font-family: 'Cinzel', serif;
            font-size: 1.15rem;
            letter-spacing: 0.04em;
        }

        .topbar a, button {
            color: inherit;
            font: inherit;
        }

        .topbar a {
            text-decoration: none;
            border: 1px solid #334155;
            border-radius: 10px;
            padding: 9px 15px;
            background: #121216;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .topbar a:hover {
            border-color: #ffffff;
        }

        .card {
            border: 1px solid #2e2e3e;
            border-radius: 24px;
            background: rgba(18, 18, 22, 0.96);
            padding: clamp(20px, 4vw, 34px);
            box-shadow: 0 24px 70px rgba(0, 0, 0, .45);
        }

        .eyebrow {
            color: #cbd5e1;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            margin: 0;
        }

        .muted {
            color: #94a3b8;
            line-height: 1.6;
        }

        h1 {
            margin: 8px 0 4px;
            font-family: 'Cinzel', serif;
            font-size: clamp(1.75rem, 4.5vw, 2.8rem);
        }

        h2 {
            margin: 0 0 8px;
            font-size: 1.25rem;
        }

        .stats {
            justify-content: flex-start;
            flex-wrap: wrap;
            margin: 18px 0 24px;
        }

        .stat {
            background: #1c1c24;
            border: 1px solid #2e2e3e;
            border-radius: 12px;
            padding: 9px 14px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .chess-arena {
            display: grid;
            grid-template-columns: minmax(280px, 430px) 1fr;
            gap: 28px;
            align-items: start;
        }

        .board-shell {
            background: #1c1c24;
            border: 1px solid #2e2e3e;
            border-radius: 18px;
            padding: 14px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.4);
        }

        .board-hud {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 0.82rem;
            color: #cbd5e1;
            font-weight: 700;
        }

        .turn-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #ffffff;
            color: #0a0a0c;
            font-size: 0.75rem;
            font-weight: 800;
        }

        .chessboard {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            aspect-ratio: 1 / 1;
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
            border: 2px solid #3f3f52;
            user-select: none;
        }

        .sq {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: clamp(1.35rem, 3.3vw, 2.2rem);
            cursor: pointer;
            border: 0;
            padding: 0;
            transition: background-color 0.15s ease, transform 0.12s ease;
        }

        .sq.light { background: #e8edf2; color: #0f172a; }
        .sq.dark { background: #4a5568; color: #f8fafc; }
        .sq.selected { box-shadow: inset 0 0 0 3px #facc15; background: #fef08a !important; color: #0f172a; }
        .sq.last-move { box-shadow: inset 0 0 0 3px rgba(250, 204, 21, 0.75); }
        .sq.correct-target { background: #4ade80 !important; color: #052e16; }
        .sq.wrong-target { background: #f87171 !important; color: #450a0a; }

        .sq .piece {
            position: relative;
            z-index: 2;
            line-height: 1;
            filter: drop-shadow(0 2px 3px rgba(0, 0, 0, 0.35));
            transition: transform 0.15s ease;
        }

        .sq .piece.white-piece {
            color: #ffffff;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.85), 0 0 2px rgba(0, 0, 0, 0.9);
        }

        .sq .piece.black-piece {
            color: #0f172a;
            text-shadow: 0 1px 1px rgba(255, 255, 255, 0.35);
        }

        .sq.legal-dot::after {
            content: '';
            position: absolute;
            width: 30%;
            height: 30%;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.36);
            z-index: 1;
        }

        .sq.legal-capture::after {
            content: '';
            position: absolute;
            inset: 6%;
            border-radius: 50%;
            border: 3px solid rgba(239, 68, 68, 0.8);
            z-index: 1;
        }

        .sq-coord-rank {
            position: absolute;
            top: 2px;
            left: 3px;
            font-size: 0.56rem;
            font-weight: 800;
            opacity: 0.65;
            pointer-events: none;
        }

        .sq-coord-file {
            position: absolute;
            bottom: 1px;
            right: 3px;
            font-size: 0.56rem;
            font-weight: 800;
            opacity: 0.65;
            pointer-events: none;
        }

        .board-tip {
            margin: 10px 0 0;
            font-size: 0.78rem;
            color: #94a3b8;
        }

        .question {
            margin: 0 0 18px;
            font-size: 1.2rem;
            line-height: 1.55;
            font-weight: 700;
        }

        .options {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        .option, .next {
            border: 1px solid #475569;
            border-radius: 12px;
            background: #1c1c24;
            padding: 13px 16px;
            text-align: left;
            cursor: pointer;
            font-weight: 700;
            transition: all 0.16s ease;
        }

        .option:hover:not(:disabled), .next:hover {
            border-color: #ffffff;
            background: #272735;
            transform: translateY(-1px);
        }

        .option.is-correct {
            border-color: #4ade80;
            background: rgba(34, 197, 94, 0.16);
            color: #bbf7d0;
        }

        .option.is-wrong {
            border-color: #f87171;
            background: rgba(239, 68, 68, 0.16);
            color: #fecaca;
        }

        .option:disabled {
            cursor: default;
            opacity: 0.88;
        }

        .feedback {
            min-height: 28px;
            margin: 16px 0;
            font-weight: 700;
            color: #e2e8f0;
        }

        .next {
            display: none;
            margin-left: auto;
            text-align: center;
            background: #ffffff;
            color: #0a0a0c;
            border-color: #ffffff;
            padding: 11px 20px;
        }

        .error { color: #fecaca; }
        [hidden] { display: none !important; }

        @media (max-width: 820px) {
            .chess-arena {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 560px) {
            .topbar, .stats {
                align-items: stretch;
                flex-direction: column;
            }
        }
    </style>
    @include('student.partials.theme-background', [
        'patternThemeKey' => 'chess',
        'patternColor' => '#FFFFFF',
        'patternDarkMode' => true,
    ])
</head>

<body>
    <main>
        <nav class="topbar" aria-label="Game navigation">
            <strong>♞ EcoQuest · Chess</strong>
            <a href="{{ route('student.dashboard') }}">Back to dashboard</a>
        </nav>

        <section class="card">
            <p class="eyebrow">CHESS TACTICS QUEST</p>
            <h1>{{ $game->name }}</h1>
            <h2>{{ $task->title }}</h2>
            <p class="muted">{{ $task->description }}</p>
            <p class="muted">{{ data_get($task->game_data, 'instructions') }}</p>

            @php($puzzles = data_get($task->game_data, 'puzzles', []))
            @if (is_array($puzzles) && count($puzzles) > 0)
                <div class="stats">
                    <div class="stat">Puzzle <span id="puzzleNumber">1</span>/{{ count($puzzles) }}</div>
                    <div class="stat">Correct <span id="score">0</span></div>
                    <div class="stat">Quest reward {{ $task->xp }} XP</div>
                </div>

                <div id="puzzlePanel" class="chess-arena">
                    <div class="board-shell">
                        <div class="board-hud">
                            <span class="turn-pill">♔ White to move</span>
                            <span id="moveNotation">Select a piece or move</span>
                        </div>
                        <div id="chessboard" class="chessboard" role="grid" aria-label="Interactive chess board"></div>
                        <p class="board-tip">Play directly on the chessboard (click a highlighted piece and square) or choose a move option.</p>
                    </div>

                    <div>
                        <h2 id="question" class="question"></h2>
                        <div id="options" class="options"></div>
                        <p id="feedback" class="feedback" aria-live="polite"></p>
                        <button id="nextButton" class="next" type="button">Next puzzle</button>
                    </div>
                </div>

                <div id="resultPanel" hidden>
                    <h2>Quest complete</h2>
                    <p id="resultMessage" class="question"></p>
                    <a href="{{ route('student.dashboard') }}" class="next" style="display:inline-block;text-decoration:none;">Return to dashboard</a>
                </div>
            @else
                <p class="error" role="alert">This chess quest has no valid puzzles and cannot be played.</p>
            @endif
        </section>
    </main>

    @if (is_array($puzzles) && count($puzzles) > 0)
        <script>
            const puzzles = @json($puzzles);
            let currentPuzzle = 0;
            let score = 0;
            let answered = false;
            let completionSent = false;
            const submittedAnswers = Array(puzzles.length).fill('');

            const files = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h'];
            const ranks = ['8', '7', '6', '5', '4', '3', '2', '1'];
            const pieceGlyphs = {
                wK: '♔', wQ: '♕', wR: '♖', wB: '♗', wN: '♘', wP: '♙',
                bK: '♚', bQ: '♛', bR: '♜', bB: '♝', bN: '♞', bP: '♟',
            };

            const boardElement = document.getElementById('chessboard');
            const moveNotationElement = document.getElementById('moveNotation');
            const questionElement = document.getElementById('question');
            const optionsElement = document.getElementById('options');
            const feedbackElement = document.getElementById('feedback');
            const nextButton = document.getElementById('nextButton');

            let boardState = {};
            let selectedSquare = null;
            let activePieceOrigin = null;
            let candidateTargets = {};
            let lastMoveSquares = [];
            let resultHighlight = {};

            function playChessSound(isSuccess = true) {
                try {
                    const ctx = new (window.AudioContext || window.webkitAudioContext)();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(isSuccess ? 310 : 160, ctx.currentTime);
                    osc.frequency.exponentialRampToValueAtTime(isSuccess ? 140 : 95, ctx.currentTime + 0.09);
                    gain.gain.setValueAtTime(0.18, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.1);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start();
                    osc.stop(ctx.currentTime + 0.11);
                } catch (e) {}
            }

            function squareToCoords(sq) {
                if (!sq || sq.length !== 2) return null;
                const f = files.indexOf(sq[0].toLowerCase());
                const r = ranks.indexOf(sq[1]);
                return f >= 0 && r >= 0 ? { f, r } : null;
            }

            function coordsToSquare(f, r) {
                if (f < 0 || f > 7 || r < 0 || r > 7) return null;
                return files[f] + ranks[r];
            }

            function parseMoveHint(text) {
                const lower = String(text || '').toLowerCase();
                const sqMatch = lower.match(/\b([a-h][1-8])\b/);
                const pieceMap = {
                    knight: 'wN', nf: 'wN', nc: 'wN', ne: 'wN', nd: 'wN',
                    queen: 'wQ', q: 'wQ',
                    rook: 'wR', r: 'wR',
                    bishop: 'wB', b: 'wB',
                    pawn: 'wP',
                    king: 'wK',
                };
                let piece = null;
                for (const [k, v] of Object.entries(pieceMap)) {
                    if (new RegExp(`\\b${k}`).test(lower)) {
                        piece = v;
                        break;
                    }
                }
                if (!piece && /\b[NBRQK][a-h]?[1-8]?x?[a-h][1-8]/.test(String(text || ''))) {
                    const ch = String(text).match(/\b([NBRQK])/)[1];
                    piece = 'w' + ch;
                }
                return { piece, targetSquare: sqMatch ? sqMatch[1] : null };
            }

            function findOriginForPiece(piece, targetSq) {
                const c = squareToCoords(targetSq);
                if (!c) return 'd4';
                const offsets = {
                    wN: [[-2, -1], [-2, 1], [-1, -2], [-1, 2], [1, -2], [1, 2], [2, -1], [2, 1]],
                    wB: [[-2, -2], [-2, 2], [2, -2], [2, 2], [-1, -1], [1, 1]],
                    wR: [[0, 3], [0, -3], [3, 0], [-3, 0], [0, 2], [2, 0]],
                    wQ: [[0, 2], [2, 2], [-2, 2], [2, 0], [-2, 0]],
                    wP: [[0, 1]],
                    wK: [[0, 1], [1, 1], [-1, 1]],
                }[piece] || [[-2, 1], [2, 1], [0, 2]];

                for (const [df, dr] of offsets) {
                    const sq = coordsToSquare(c.f + df, c.r + dr);
                    if (sq && sq !== 'g1' && sq !== 'g8') return sq;
                }
                return 'd4';
            }

            function buildTacticalBoard(puzzle) {
                const board = { g1: 'wK', f2: 'wP', g2: 'wP', h2: 'wP', g8: 'bK', f7: 'bP', g7: 'bP' };
                const answerHint = parseMoveHint(puzzle.answer);
                const qLower = String(puzzle.question || '').toLowerCase();

                let mainPiece = answerHint.piece;
                if (!mainPiece) {
                    if (qLower.includes('knight') || qLower.includes('fork')) mainPiece = 'wN';
                    else if (qLower.includes('queen')) mainPiece = 'wQ';
                    else if (qLower.includes('rook') || qLower.includes('back rank')) mainPiece = 'wR';
                    else if (qLower.includes('bishop') || qLower.includes('pin')) mainPiece = 'wB';
                    else mainPiece = 'wN';
                }

                const targetSq = answerHint.targetSquare || (mainPiece === 'wR' ? 'd8' : 'e5');
                const originSq = findOriginForPiece(mainPiece, targetSq);
                board[originSq] = mainPiece;

                const tc = squareToCoords(targetSq);
                if (tc && mainPiece === 'wN') {
                    const rookSq = coordsToSquare(tc.f - 2, tc.r - 1) || coordsToSquare(tc.f + 2, tc.r - 1);
                    const queenSq = coordsToSquare(tc.f + 1, tc.r - 2) || coordsToSquare(tc.f - 1, tc.r - 2);
                    if (rookSq && !board[rookSq]) board[rookSq] = 'bR';
                    if (queenSq && !board[queenSq]) board[queenSq] = 'bQ';
                } else if (tc && mainPiece !== 'wR') {
                    const targetEnemy = coordsToSquare(Math.min(7, tc.f + 1), Math.max(0, tc.r - 1));
                    if (targetEnemy && !board[targetEnemy]) board[targetEnemy] = 'bR';
                }

                // Map candidate options to clickable destination squares on the board
                const targets = {};
                const fallbackSquares = ['c5', 'd4', 'f5', 'h5', 'e4', 'b5'];
                let fallbackIdx = 0;

                puzzle.options.forEach((opt) => {
                    const hint = parseMoveHint(opt);
                    let dest = (opt === puzzle.answer) ? targetSq : hint.targetSquare;
                    if (!dest || dest === originSq || targets[dest]) {
                        while (fallbackIdx < fallbackSquares.length && (targets[fallbackSquares[fallbackIdx]] || fallbackSquares[fallbackIdx] === originSq || fallbackSquares[fallbackIdx] === targetSq)) {
                            fallbackIdx++;
                        }
                        dest = fallbackSquares[fallbackIdx++] || 'a4';
                    }
                    targets[dest] = opt;
                });

                return { board, originSq, targets };
            }

            function renderBoard() {
                boardElement.replaceChildren();
                ranks.forEach((rank, rIdx) => {
                    files.forEach((file, fIdx) => {
                        const sq = file + rank;
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'sq ' + ((rIdx + fIdx) % 2 === 0 ? 'light' : 'dark');
                        btn.dataset.square = sq;
                        btn.setAttribute('aria-label', `Square ${sq}`);

                        if (selectedSquare === sq) btn.classList.add('selected');
                        if (lastMoveSquares.includes(sq)) btn.classList.add('last-move');
                        if (resultHighlight[sq]) btn.classList.add(resultHighlight[sq]);

                        if (selectedSquare && candidateTargets[sq]) {
                            btn.classList.add(boardState[sq] ? 'legal-capture' : 'legal-dot');
                        }

                        if (fIdx === 0) {
                            const rl = document.createElement('span');
                            rl.className = 'sq-coord-rank';
                            rl.textContent = rank;
                            btn.appendChild(rl);
                        }
                        if (rIdx === 7) {
                            const fl = document.createElement('span');
                            fl.className = 'sq-coord-file';
                            fl.textContent = file;
                            btn.appendChild(fl);
                        }

                        const piece = boardState[sq];
                        if (piece && pieceGlyphs[piece]) {
                            const p = document.createElement('span');
                            p.className = 'piece ' + (piece.startsWith('w') ? 'white-piece' : 'black-piece');
                            p.textContent = pieceGlyphs[piece];
                            btn.appendChild(p);
                        }

                        btn.addEventListener('click', () => handleSquareClick(sq));
                        boardElement.appendChild(btn);
                    });
                });
            }

            function handleSquareClick(sq) {
                if (answered) return;

                if (sq === activePieceOrigin) {
                    selectedSquare = selectedSquare === sq ? null : sq;
                    renderBoard();
                    return;
                }

                if (selectedSquare && candidateTargets[sq]) {
                    const matchedOption = candidateTargets[sq];
                    const puzzle = puzzles[currentPuzzle];
                    const matchingBtn = [...optionsElement.querySelectorAll('button')]
                        .find((b) => b.textContent === matchedOption);
                    chooseAnswer(matchingBtn || null, matchedOption, puzzle.answer, sq);
                    return;
                }

                if (boardState[sq] && boardState[sq].startsWith('w')) {
                    selectedSquare = sq;
                    renderBoard();
                }
            }

            function showPuzzle() {
                const puzzle = puzzles[currentPuzzle];
                answered = false;
                lastMoveSquares = [];
                resultHighlight = {};
                document.getElementById('puzzleNumber').textContent = currentPuzzle + 1;
                questionElement.textContent = puzzle.question;
                feedbackElement.textContent = '';
                nextButton.style.display = 'none';
                optionsElement.replaceChildren();

                const setup = buildTacticalBoard(puzzle);
                boardState = setup.board;
                activePieceOrigin = setup.originSq;
                selectedSquare = setup.originSq;
                candidateTargets = setup.targets;
                moveNotationElement.textContent = `Active piece at ${activePieceOrigin}`;
                renderBoard();

                puzzle.options.forEach((option) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'option';
                    button.textContent = option;
                    button.addEventListener('click', () => {
                        const targetSq = Object.keys(candidateTargets).find((k) => candidateTargets[k] === option);
                        chooseAnswer(button, option, puzzle.answer, targetSq);
                    });
                    optionsElement.appendChild(button);
                });
            }

            function chooseAnswer(button, selected, answer, targetSq = null) {
                if (answered) return;
                answered = true;

                const isCorrect = selected === answer;
                if (targetSq && activePieceOrigin && boardState[activePieceOrigin]) {
                    boardState[targetSq] = boardState[activePieceOrigin];
                    delete boardState[activePieceOrigin];
                    lastMoveSquares = [activePieceOrigin, targetSq];
                    resultHighlight[targetSq] = isCorrect ? 'correct-target' : 'wrong-target';
                    selectedSquare = null;
                    moveNotationElement.textContent = `${activePieceOrigin} → ${targetSq}`;
                    renderBoard();
                }

                playChessSound(isCorrect);

                optionsElement.querySelectorAll('button').forEach((option) => {
                    option.disabled = true;
                    if (option.textContent === answer) option.classList.add('is-correct');
                    else if (option === button && !isCorrect) option.classList.add('is-wrong');
                });

                if (isCorrect) {
                    score += 1;
                    document.getElementById('score').textContent = score;
                    feedbackElement.textContent = 'Correct. You found the best move.';
                } else {
                    feedbackElement.textContent = `Not quite. The best move was: ${answer}`;
                }
                submittedAnswers[currentPuzzle] = selected;

                nextButton.textContent = currentPuzzle === puzzles.length - 1 ? 'Finish quest' : 'Next puzzle';
                nextButton.style.display = 'block';
            }

            async function finishQuest() {
                if (completionSent) return;
                completionSent = true;

                document.getElementById('puzzlePanel').hidden = true;
                document.getElementById('resultPanel').hidden = false;
                const resultMessage = document.getElementById('resultMessage');
                resultMessage.textContent = 'Saving your progress...';

                try {
                    const response = await fetch(@json(route('student.game.complete', $task->id)), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ answers: submittedAnswers })
                    });
                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Quest progress could not be saved.');
                    }

                    resultMessage.textContent = data.passed
                        ? `All ${data.correct_answers} puzzles are correct. You earned ${data.xp_earned} XP.`
                        : `You solved ${data.correct_answers} of ${data.total_questions} puzzles correctly. No XP was awarded; retry the quest.`;
                    if (data.passed && Array.isArray(data.badges) && data.badges.length > 0) {
                        const badgeNames = data.badges
                            .map((badge) => `${badge.icon ? `${badge.icon} ` : ''}${badge.name}`)
                            .join(', ');
                        resultMessage.textContent +=
                            ` New badge${data.badges.length === 1 ? '' : 's'} earned: ${badgeNames}.`;
                    }
                    if (data.certificate?.url) {
                        const certificateLink = document.createElement('a');
                        certificateLink.href = data.certificate.url;
                        certificateLink.textContent = ' View your interest certificate.';
                        resultMessage.appendChild(certificateLink);
                    } else if (data.certificate?.status === 'pending_review') {
                        resultMessage.textContent += ' Your course certificate is waiting for admin approval.';
                    }
                } catch (error) {
                    resultMessage.textContent = error.message;
                    resultMessage.classList.add('error');
                }
            }

            nextButton.addEventListener('click', () => {
                currentPuzzle += 1;
                if (currentPuzzle >= puzzles.length) {
                    finishQuest();
                    return;
                }
                showPuzzle();
            });

            showPuzzle();
        </script>
    @endif
</body>

</html>
