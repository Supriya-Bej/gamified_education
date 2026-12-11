<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Math Speed Challenge | EcoQuest</title>

    <link rel="stylesheet"
        href="{{ asset('Asset/Bootstrap-5/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
        href="{{ asset('Asset/Bootstrap-5/icons/bootstrap-icons.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            color: #ffffff;
            overflow-x: hidden;

            background:
                radial-gradient(circle at 15% 15%, rgba(0, 255, 170, .18), transparent 30%),
                radial-gradient(circle at 85% 85%, rgba(0, 150, 255, .18), transparent 30%),
                linear-gradient(135deg, #06131a, #09242b, #06131a);
        }

        .game-shell {
            min-height: 100vh;
            padding: 25px;
        }

        /* TOP BAR */

        .game-topbar {
            max-width: 1100px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 1.2rem;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .15);
            font-size: 22px;
        }

        .quit-btn {
            border: 1px solid rgba(255, 255, 255, .15);
            background: rgba(255, 255, 255, .08);
            color: white;
            border-radius: 12px;
            padding: 10px 16px;
            text-decoration: none;
            transition: .25s;
        }

        .quit-btn:hover {
            background: rgba(255, 255, 255, .15);
            color: white;
        }

        /* GAME CARD */

        .game-container {
            max-width: 900px;
            margin: auto;
        }

        .game-card {
            position: relative;
            overflow: hidden;
            border-radius: 30px;
            padding: 35px;
            background: rgba(255, 255, 255, .07);
            border: 1px solid rgba(255, 255, 255, .13);
            backdrop-filter: blur(18px);
            box-shadow: 0 30px 80px rgba(0, 0, 0, .35);
        }

        .game-card::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(0, 255, 170, .08);
            top: -160px;
            right: -100px;
        }

        /* HEADER */

        .game-heading {
            position: relative;
            z-index: 1;
        }

        .game-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            border-radius: 50px;
            background: rgba(0, 255, 170, .1);
            border: 1px solid rgba(0, 255, 170, .2);
            color: #7dffd8;
            font-size: .85rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .game-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 900;
            margin-bottom: 10px;
        }

        .game-subtitle {
            color: rgba(255, 255, 255, .65);
            margin-bottom: 30px;
        }

        /* STATS */

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 35px;
        }

        .stat-box {
            padding: 18px;
            border-radius: 18px;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .stat-label {
            display: block;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, .5);
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 800;
        }

        /* TIMER */

        .timer-wrapper {
            margin-bottom: 30px;
        }

        .timer-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: .85rem;
            color: rgba(255, 255, 255, .65);
        }

        .timer-track {
            height: 8px;
            border-radius: 20px;
            background: rgba(255, 255, 255, .1);
            overflow: hidden;
        }

        .timer-bar {
            width: 100%;
            height: 100%;
            border-radius: 20px;
            background: #61f7bd;
            transition: width 1s linear;
        }

        /* QUESTION */

        .question-box {
            text-align: center;
            padding: 40px 25px;
            border-radius: 25px;
            background: rgba(0, 0, 0, .18);
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .question-number {
            color: #7dffd8;
            font-size: .85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .question {
            font-size: clamp(2rem, 7vw, 4rem);
            font-weight: 900;
            margin-bottom: 30px;
        }

        /* ANSWER */

        .answer-input {
            width: 100%;
            max-width: 400px;
            margin: auto;
            display: block;

            padding: 18px 20px;
            border-radius: 16px;

            border: 2px solid rgba(255, 255, 255, .1);
            background: rgba(255, 255, 255, .07);

            color: white;
            text-align: center;

            font-size: 1.5rem;
            font-weight: 700;

            outline: none;
        }

        .answer-input:focus {
            border-color: #61f7bd;
            box-shadow: 0 0 0 4px rgba(97, 247, 189, .08);
        }

        .answer-input::placeholder {
            color: rgba(255, 255, 255, .3);
        }

        .submit-btn {
            margin-top: 18px;
            border: none;
            border-radius: 15px;
            padding: 14px 35px;

            background: #61f7bd;
            color: #052018;

            font-weight: 800;
            font-size: 1rem;

            transition: .25s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(97, 247, 189, .2);
        }

        /* FEEDBACK */

        .feedback {
            min-height: 30px;
            margin-top: 20px;
            font-weight: 700;
        }

        .feedback.correct {
            color: #61f7bd;
        }

        .feedback.wrong {
            color: #ff8c8c;
        }

        /* RESULT */

        .result-screen {
            display: none;
            text-align: center;
            padding: 35px 20px;
        }

        .result-icon {
            font-size: 70px;
            margin-bottom: 15px;
        }

        .result-title {
            font-size: 2.5rem;
            font-weight: 900;
        }

        .final-score {
            font-size: 4rem;
            font-weight: 900;
            color: #61f7bd;
            margin: 15px 0;
        }

        .play-again-btn {
            border: none;
            border-radius: 14px;
            padding: 13px 25px;
            background: #61f7bd;
            color: #052018;
            font-weight: 800;
            margin-top: 15px;
        }

        @media (max-width: 700px) {

            .game-shell {
                padding: 15px;
            }

            .game-card {
                padding: 22px;
                border-radius: 22px;
            }

            .stats-row {
                grid-template-columns: 1fr;
            }

            .question-box {
                padding: 30px 15px;
            }

            .game-topbar {
                align-items: flex-start;
            }

            .brand span {
                display: none;
            }
        }

        .math-progress-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .math-dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .math-dot.is-current { background: #38bdf8; transform: scale(1.25); }
        .math-dot.is-correct { background: #61f7bd; border-color: #61f7bd; }
        .math-dot.is-wrong { background: #ff8c8c; border-color: #ff8c8c; }

        .math-numpad {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            max-width: 280px;
            margin: 18px auto 0;
        }
        .num-key {
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            border-radius: 12px;
            padding: 11px;
            font-size: 1.05rem;
            font-weight: 800;
            cursor: pointer;
            transition: background 0.14s ease, transform 0.1s ease;
        }
        .num-key:hover { background: rgba(97, 247, 189, 0.2); transform: translateY(-1px); }
    </style>
    @include('student.partials.theme-background', [
        'patternThemeKey' => 'mathematics',
        'patternColor' => '#61F7BD',
        'patternDarkMode' => true,
    ])
</head>

<body>

    <div class="game-shell">

        <!-- TOP BAR -->
        <div class="game-topbar">

            <div class="brand">
                <div class="brand-icon">
                    🧮
                </div>

                <span>EcoQuest</span>
            </div>

            <a href="{{ route('student.dashboard') }}"
                class="quit-btn">
                <i class="bi bi-arrow-left"></i>
                Quit Game
            </a>

        </div>


        <!-- GAME -->
        <div class="game-container">

            <div class="game-card">

                <!-- GAME HEADER -->

                <div class="game-heading">

                    <div class="game-badge">
                        <i class="bi bi-lightning-charge-fill"></i>
                        SPEED CHALLENGE
                    </div>

                    <h1 class="game-title">
                        Math Speed Challenge
                    </h1>

                    <p class="game-subtitle">
                        Solve as many problems as you can before the timer runs out.
                    </p>

                </div>


                <!-- STATS -->

                <div class="stats-row">

                    <div class="stat-box">

                        <span class="stat-label">
                            Question
                        </span>

                        <span class="stat-value">
                            <span id="currentQuestion">1</span>/<span id="totalQuestions">0</span>
                        </span>

                    </div>


                    <div class="stat-box">

                        <span class="stat-label">
                            Score
                        </span>

                        <span class="stat-value">
                            <span id="score">0</span>
                        </span>

                    </div>


                    <div class="stat-box">

                        <span class="stat-label">
                            Streak
                        </span>

                        <span class="stat-value">
                            🔥 <span id="streak">0</span>
                        </span>

                    </div>

                </div>


                <!-- TIMER -->

                <div class="timer-wrapper">

                    <div class="timer-label">

                        <span>
                            Time Remaining
                        </span>

                        <strong>
                            <span id="timer">60</span>s
                        </strong>

                    </div>

                    <div class="timer-track">
                        <div
                            class="timer-bar"
                            id="timerBar">
                        </div>
                    </div>
                </div>


                <!-- QUESTION AREA -->

                <div class="question-box" id="gameArea">
                    <div class="math-progress-dots" id="mathProgressDots" aria-hidden="true"></div>
                    <div class="question-number">
                        Question <span id="questionNumber">1</span>
                    </div>

                    <div
                        class="question"
                        id="question">
                        5 + 7 = ?
                    </div>

                    <input
                        type="number"
                        id="answer"
                        class="answer-input"
                        placeholder="Enter your answer"
                        autocomplete="off">

                    <div class="math-numpad" aria-label="Interactive number pad">
                        <button type="button" class="num-key" data-key="7">7</button>
                        <button type="button" class="num-key" data-key="8">8</button>
                        <button type="button" class="num-key" data-key="9">9</button>
                        <button type="button" class="num-key" data-key="4">4</button>
                        <button type="button" class="num-key" data-key="5">5</button>
                        <button type="button" class="num-key" data-key="6">6</button>
                        <button type="button" class="num-key" data-key="1">1</button>
                        <button type="button" class="num-key" data-key="2">2</button>
                        <button type="button" class="num-key" data-key="3">3</button>
                        <button type="button" class="num-key" data-key="-">−</button>
                        <button type="button" class="num-key" data-key="0">0</button>
                        <button type="button" class="num-key" data-key="back">⌫</button>
                    </div>

                    <button
                        type="button"
                        class="submit-btn"
                        id="submitBtn">

                        Submit Answer
                        <i class="bi bi-arrow-right"></i>

                    </button>

                    <div
                        id="feedback"
                        class="feedback">
                    </div>

                </div>


                <!-- RESULT -->

                <div
                    class="result-screen"
                    id="resultScreen">

                    <div class="result-icon">
                        🏆
                    </div>

                    <h2 class="result-title">
                        Challenge Complete!
                    </h2>

                    <p class="text-white-50">
                        Your final score
                    </p>

                    <div
                        class="final-score"
                        id="finalScore">
                        0
                    </div>

                    <p id="resultMessage">
                        Great work!
                    </p>

                    <button
                        type="button"
                        class="play-again-btn"
                        onclick="location.reload()">

                        <i class="bi bi-arrow-repeat"></i>
                        Play Again

                    </button>

                </div>

            </div>

        </div>

    </div>


    <script>
        /*
    |--------------------------------------------------------------------------
    | GAME SETTINGS
    |--------------------------------------------------------------------------
    */

        const taskQuestions = @json(data_get($task->game_data, 'questions', []));

        const totalQuestions = taskQuestions.length;

        const gameTime = 60;


        /*
        |--------------------------------------------------------------------------
        | GAME STATE
        |--------------------------------------------------------------------------
        */

        let currentQuestionIndex = 0;

        let score = 0;

        let streak = 0;

        let timeLeft = gameTime;

        let timerInterval;

        let currentAnswer;

        const submittedAnswers = Array(totalQuestions).fill('');
        let completionSent = false;


        /*
        |--------------------------------------------------------------------------
        | ELEMENTS
        |--------------------------------------------------------------------------
        */

        const questionElement =
            document.getElementById('question');

        const questionNumberElement =
            document.getElementById('questionNumber');

        const currentQuestionElement =
            document.getElementById('currentQuestion');

        const scoreElement =
            document.getElementById('score');

        const streakElement =
            document.getElementById('streak');

        const answerElement =
            document.getElementById('answer');

        const feedbackElement =
            document.getElementById('feedback');

        const timerElement =
            document.getElementById('timer');

        const timerBar =
            document.getElementById('timerBar');

        const submitButton =
            document.getElementById('submitBtn');

        const gameArea =
            document.getElementById('gameArea');

        const resultScreen =
            document.getElementById('resultScreen');

        const finalScoreElement =
            document.getElementById('finalScore');

        const resultMessage =
            document.getElementById('resultMessage');


        /*
        |--------------------------------------------------------------------------
        | GENERATE QUESTION
        |--------------------------------------------------------------------------
        */

        const dotsContainer = document.getElementById('mathProgressDots');
        const dotStates = Array(totalQuestions).fill('');

        function renderDots() {
            if (!dotsContainer) return;
            dotsContainer.replaceChildren();
            for (let i = 0; i < totalQuestions; i++) {
                const dot = document.createElement('span');
                dot.className = 'math-dot';
                if (dotStates[i] === 'correct') dot.classList.add('is-correct');
                else if (dotStates[i] === 'wrong') dot.classList.add('is-wrong');
                else if (i === currentQuestionIndex) dot.classList.add('is-current');
                dotsContainer.appendChild(dot);
            }
        }

        document.querySelectorAll('.num-key').forEach((btn) => {
            btn.addEventListener('click', () => {
                const k = btn.dataset.key;
                if (k === 'back') {
                    answerElement.value = answerElement.value.slice(0, -1);
                } else if (k === '-') {
                    answerElement.value = answerElement.value.startsWith('-')
                        ? answerElement.value.slice(1)
                        : '-' + answerElement.value;
                } else {
                    answerElement.value += k;
                }
                answerElement.focus();
            });
        });

        function generateQuestion() {

            const question = taskQuestions[currentQuestionIndex];
            currentAnswer = String(question.answer).trim();
            questionElement.textContent = question.question;
            renderDots();


            questionNumberElement.textContent =
                currentQuestionIndex + 1;

            currentQuestionElement.textContent =
                currentQuestionIndex + 1;
            document.getElementById('totalQuestions').textContent =
                totalQuestions;

            answerElement.value = '';

            answerElement.focus();

            feedbackElement.textContent = '';

            feedbackElement.className = 'feedback';
        }


        /*
        |--------------------------------------------------------------------------
        | SUBMIT ANSWER
        |--------------------------------------------------------------------------
        */

        function submitAnswer() {

            const userAnswer = answerElement.value.trim();


            if (
                answerElement.value.trim() === ''
            ) {
                feedbackElement.textContent =
                    'Please enter an answer.';

                feedbackElement.className =
                    'feedback wrong';

                return;
            }


            submittedAnswers[currentQuestionIndex] = userAnswer;

            if (userAnswer === String(currentAnswer).trim()) {

                score += 10;

                streak++;
                dotStates[currentQuestionIndex] = 'correct';

                feedbackElement.textContent =
                    '✓ Correct! +10 points';

                feedbackElement.className =
                    'feedback correct';

            } else {

                streak = 0;
                dotStates[currentQuestionIndex] = 'wrong';

                feedbackElement.textContent =
                    `✗ Wrong! Correct answer was ${currentAnswer}`;

                feedbackElement.className =
                    'feedback wrong';

            }
            renderDots();


            scoreElement.textContent =
                score;

            streakElement.textContent =
                streak;


            currentQuestionIndex++;


            if (
                currentQuestionIndex >= totalQuestions
            ) {

                setTimeout(
                    finishGame,
                    700
                );

                return;
            }


            setTimeout(
                generateQuestion,
                700
            );
        }


        /*
        |--------------------------------------------------------------------------
        | TIMER
        |--------------------------------------------------------------------------
        */

        function startTimer() {

            timerInterval =
                setInterval(function() {

                    timeLeft--;

                    timerElement.textContent =
                        timeLeft;


                    const percentage =
                        (timeLeft / gameTime) * 100;

                    timerBar.style.width =
                        percentage + '%';


                    if (timeLeft <= 0) {

                        clearInterval(timerInterval);

                        finishGame();
                    }

                }, 1000);
        }


        /*
        |--------------------------------------------------------------------------
        | FINISH GAME
        |--------------------------------------------------------------------------
        */

        function finishGame() {
            if (completionSent) {
                return;
            }
            completionSent = true;

            clearInterval(timerInterval);

            gameArea.style.display = 'none';

            resultScreen.style.display = 'block';

            finalScoreElement.textContent = score;


            if (score >= 80) {

                resultMessage.textContent =
                    '🔥 Amazing! You are a Math Speed Master!';

            } else if (score >= 50) {

                resultMessage.textContent =
                    '👏 Great job! Keep practicing!';

            } else {

                resultMessage.textContent =
                    '💪 Good attempt! Try again and improve your score!';

            }


            /*
            |--------------------------------------------------------------------------
            | SEND COMPLETION TO LARAVEL
            |--------------------------------------------------------------------------
            */

            fetch("{{ route('student.game.complete', $task->id) }}", {

                    method: 'POST',

                    headers: {

                        'Content-Type': 'application/json',

                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        )?.getAttribute('content'),

                        'Accept': 'application/json'

                    },

                    body: JSON.stringify({
                        answers: submittedAnswers
                    })

                })

                .then(response => {

                    if (!response.ok) {
                        throw new Error(
                            'Quest completion request failed.'
                        );
                    }

                    return response.json();

                })

                .then(data => {

                    console.log(
                        'Quest completion response:',
                        data
                    );


                    if (data.success) {
                        resultMessage.textContent = data.passed
                            ? `All ${data.correct_answers} answers are correct. You earned ${data.xp_earned} XP!`
                            : `You answered ${data.correct_answers} of ${data.total_questions} correctly. No XP was awarded; retry the quest.`;

                        if (data.passed && Array.isArray(data.badges) && data.badges.length > 0) {
                            const badgeNames = data.badges
                                .map((badge) => `${badge.icon ? `${badge.icon} ` : ''}${badge.name}`)
                                .join(', ');
                            resultMessage.textContent += ` New badge${data.badges.length === 1 ? '' : 's'} earned: ${badgeNames}.`;
                        }
                        if (data.certificate?.url) {
                            const certificateLink = document.createElement('a');
                            certificateLink.href = data.certificate.url;
                            certificateLink.textContent = ' View your interest certificate.';
                            resultMessage.appendChild(certificateLink);
                        } else if (data.certificate?.status === 'pending_review') {
                            resultMessage.textContent += ' Your course certificate is waiting for admin approval.';
                        }

                    }

                })

                .catch(error => {

                    console.error(
                        'Quest completion error:',
                        error
                    );

                });
        }


        /*
        |--------------------------------------------------------------------------
        | BUTTON
        |--------------------------------------------------------------------------
        */

        submitButton.addEventListener(
            'click',
            submitAnswer
        );


        /*
        |--------------------------------------------------------------------------
        | ENTER KEY
        |--------------------------------------------------------------------------
        */

        answerElement.addEventListener(
            'keydown',
            function(event) {

                if (event.key === 'Enter') {

                    submitAnswer();

                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | START GAME
        |--------------------------------------------------------------------------
        */

        generateQuestion();

        startTimer();
    </script>

</body>

</html>