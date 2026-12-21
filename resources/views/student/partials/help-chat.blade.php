{{-- Floating help chatbot. Include once per student page, just before </body>. --}}
@php
$helpStudent = auth('student')->user();
$helpStudentId = $helpStudent?->id;
$helpPref = $helpStudent?->preferences;
$helpProg = $helpStudent?->progress;
$helpProfile = is_array($helpPref?->ai_profile) ? $helpPref->ai_profile : [];
$helpInterests = is_array($helpPref?->interests) ? $helpPref->interests : [];
$helpPrimaryInterest = collect($helpInterests)->first(fn ($i) => is_string($i) && trim($i) !== '')
    ?? ($helpProfile['visual_theme'] ?? null);
$helpThemeKey = $themeKey
    ?? app(\App\Services\StudentThemeService::class)->resolveThemeKey(is_string($helpPrimaryInterest) ? $helpPrimaryInterest : null);
$helpThemeConfig = $themeConfig ?? config("learning_themes.{$helpThemeKey}", config('learning_themes.general', []));
$helpThemeIcon = $themeIcon ?? ($helpThemeConfig['icon'] ?? '✦');
$helpThemeName = $helpThemeConfig['name'] ?? 'Learning';
$helpRankTitle = $rankTitle
    ?? (is_string($helpProfile['rank_title'] ?? null) && trim($helpProfile['rank_title']) !== '' ? trim($helpProfile['rank_title']) : null)
    ?? ($helpThemeConfig['gamified_rank'] ?? 'Explorer');
$helpLevel = (int) ($helpProg?->level ?? 1);
$helpXp = (int) ($helpProg?->total_xp ?? 0);
$helpPersonaTags = [
    'chess' => 'TACTICAL SPIRIT',
    'coding' => 'CODE SPRITE',
    'technology' => 'CYBER GUIDE',
    'creative' => 'STUDIO MUSE',
    'art' => 'STUDIO MUSE',
    'music' => 'MELODY SPIRIT',
    'science' => 'LAB COMPANION',
    'mathematics' => 'LOGIC ORACLE',
    'sports' => 'COACH SPIRIT',
    'reading' => 'STORY KEEPER',
    'history' => 'TIME KEEPER',
    'puzzles' => 'RIDDLE SPRITE',
    'gaming' => 'QUEST CO-OP',
    'environment' => 'ECO GUARDIAN',
    'general_knowledge' => 'WORLD ATLAS',
    'geography' => 'COMPASS SPIRIT',
    'business' => 'VENTURE GUIDE',
    'psychology' => 'MIND GUIDE',
    'self_improvement' => 'GROWTH SPIRIT',
    'general' => 'QUEST SPIRIT',
];
$helpPersonaTag = $helpPersonaTags[$helpThemeKey] ?? 'QUEST SPIRIT';
@endphp
<style>
    #ecoHelp {
        --eh-primary: var(--primary, #6C5CE7);
        --eh-secondary: var(--secondary, #8E44AD);
        --eh-accent: var(--accent, var(--secondary, #38BDF8));
        --eh-surface: var(--surface, #1E293B);
        --eh-surface-alt: var(--surface-alt, #27354D);
        --eh-border: var(--border, rgba(255, 255, 255, .16));
        --eh-text: var(--text-main, #F8FAFC);
        --eh-muted: var(--text-muted, #94A3B8);
        --eh-on-primary: var(--on-primary, #FFFFFF);
        --eh-on-secondary: var(--on-secondary, #FFFFFF);
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 1080;
        font-family: inherit;
    }

    #ecoHelpToggle {
        position: relative;
        display: grid;
        place-items: center;
        width: 72px;
        height: 72px;
        border: 1px solid rgba(255, 255, 255, .45);
        border-radius: 50%;
        cursor: pointer;
        background: linear-gradient(
            140deg,
            var(--eh-primary),
            color-mix(in srgb, var(--eh-primary) 64%, var(--eh-accent)),
            color-mix(in srgb, var(--eh-primary) 48%, var(--eh-secondary))
        );
        color: var(--eh-on-primary);
        box-shadow: 0 14px 34px color-mix(in srgb, var(--eh-primary) 38%, transparent), inset 0 1px 0 rgba(255, 255, 255, .38);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    #ecoHelpToggle::after {
        position: absolute;
        inset: -6px;
        border: 1px solid color-mix(in srgb, var(--eh-accent) 52%, transparent);
        border-radius: 50%;
        content: "";
        pointer-events: none;
        animation: ehPulse 2.8s ease-out infinite;
    }

    #ecoHelpToggle:hover {
        transform: translateY(-4px) rotate(3deg);
        box-shadow: 0 18px 40px color-mix(in srgb, var(--eh-primary) 48%, transparent), inset 0 1px 0 rgba(255, 255, 255, .42);
    }

    .eh-orb {
        position: relative;
        display: block;
        width: 52px;
        height: 52px;
        filter: drop-shadow(0 3px 5px color-mix(in srgb, var(--eh-primary) 38%, transparent));
        animation: ehDrift 3.4s ease-in-out infinite;
    }

    .eh-orb::before {
        position: absolute;
        inset: 9px;
        border: 1px solid color-mix(in srgb, var(--eh-on-primary) 42%, transparent);
        border-radius: 50%;
        background: radial-gradient(
            circle at 31% 25%,
            color-mix(in srgb, var(--eh-on-primary) 86%, var(--eh-accent)) 0%,
            color-mix(in srgb, var(--eh-accent) 58%, var(--eh-primary)) 24%,
            var(--eh-primary) 78%
        );
        box-shadow:
            inset -3px -4px 8px color-mix(in srgb, var(--eh-primary) 72%, #000),
            0 0 18px color-mix(in srgb, var(--eh-accent) 42%, transparent);
        content: "";
    }

    .eh-orbit-track {
        position: absolute;
        inset: 3px 0;
        border: 1px solid color-mix(in srgb, var(--eh-accent) 72%, transparent);
        border-radius: 50%;
        transform: rotate(-28deg) scaleX(.78);
        animation: ehOrbit 6s linear infinite;
    }

    .eh-orbit-track::before,
    .eh-orbit-track::after {
        position: absolute;
        border-radius: 50%;
        content: "";
    }

    .eh-orbit-track::before {
        top: 3px;
        left: 50%;
        width: 7px;
        height: 7px;
        background: var(--eh-accent);
        box-shadow: 0 0 9px color-mix(in srgb, var(--eh-accent) 72%, transparent);
    }

    .eh-orbit-track::after {
        right: 7px;
        bottom: 7px;
        width: 4px;
        height: 4px;
        background: var(--eh-secondary);
    }

    .eh-orb-core {
        position: absolute;
        top: 50%;
        left: 50%;
        display: grid;
        place-items: center;
        width: 18px;
        height: 18px;
        border: 1px solid color-mix(in srgb, var(--eh-on-secondary) 42%, transparent);
        border-radius: 50%;
        background: linear-gradient(145deg, var(--eh-secondary), var(--eh-accent));
        box-shadow: 0 0 12px color-mix(in srgb, var(--eh-accent) 66%, transparent);
        transform: translate(-50%, -50%);
    }

    .eh-orb-core svg {
        width: 10px;
        height: 10px;
        fill: var(--eh-on-secondary);
    }

    .eh-orb-spark {
        position: absolute;
        top: 3px;
        right: 5px;
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--eh-on-primary);
        box-shadow: 0 0 7px color-mix(in srgb, var(--eh-on-primary) 72%, transparent);
        animation: ehTwinkle 1.8s ease-in-out infinite alternate;
    }

    .eh-avatar .eh-orb {
        width: 36px;
        height: 36px;
        animation-duration: 4.2s;
    }

    .eh-avatar .eh-orb::before {
        inset: 7px;
    }

    .eh-avatar .eh-orbit-track {
        inset: 3px 0;
    }

    @keyframes ehDrift {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }

    @keyframes ehOrbit {
        from { transform: rotate(-28deg) scaleX(.78); }
        to { transform: rotate(332deg) scaleX(.78); }
    }

    @keyframes ehTwinkle {
        from { opacity: .45; transform: scale(.75); }
        to { opacity: 1; transform: scale(1.25); }
    }

    .eh-bot-status {
        position: absolute;
        right: 1px;
        bottom: 1px;
        width: 16px;
        height: 16px;
        border: 3px solid var(--eh-surface);
        border-radius: 50%;
        background: var(--eh-accent);
        box-shadow: 0 0 9px color-mix(in srgb, var(--eh-accent) 65%, transparent);
    }

    @keyframes ehPulse {
        0% { opacity: .8; transform: scale(.96); }
        75%, 100% { opacity: 0; transform: scale(1.16); }
    }

    #ecoHelpToggle:focus-visible,
    #ecoHelp button:focus-visible,
    #ecoHelpInput:focus-visible {
        outline: 3px solid var(--eh-accent);
        outline-offset: 4px;
    }

    #ecoHelpPanel {
        position: absolute;
        right: 0;
        bottom: 82px;
        width: min(400px, calc(100vw - 32px));
        height: min(590px, calc(100vh - 118px));
        display: none;
        flex-direction: column;
        background:
            radial-gradient(ellipse at 92% 0%, color-mix(in srgb, var(--eh-accent) 16%, transparent), transparent 40%),
            linear-gradient(160deg, color-mix(in srgb, var(--eh-surface-alt) 74%, var(--eh-surface)), var(--eh-surface));
        color: var(--eh-text);
        border: 1px solid var(--eh-border);
        border-radius: 34px 34px 28px 28px;
        box-shadow: 0 28px 80px rgba(3, 7, 18, .58), 0 0 0 1px rgba(255, 255, 255, .035);
        backdrop-filter: blur(20px);
        overflow: hidden;
        transform-origin: bottom right;
    }

    #ecoHelp.open #ecoHelpPanel {
        display: flex;
        animation: ehPanelIn .22s cubic-bezier(.2, .8, .2, 1) both;
    }

    @keyframes ehPanelIn {
        from { opacity: 0; transform: translateY(10px) scale(.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    #ecoHelpHead {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 17px 18px 16px;
        background: linear-gradient(
            112deg,
            color-mix(in srgb, var(--eh-primary) 92%, #000),
            color-mix(in srgb, var(--eh-primary) 72%, var(--eh-secondary)) 62%,
            color-mix(in srgb, var(--eh-primary) 70%, var(--eh-accent))
        );
        color: var(--eh-on-primary);
        box-shadow: 0 10px 24px color-mix(in srgb, var(--eh-primary) 24%, transparent);
    }

    #ecoHelpHead::after {
        position: absolute;
        right: 56px;
        bottom: -1px;
        left: 18px;
        height: 1px;
        background: linear-gradient(90deg, color-mix(in srgb, var(--eh-on-primary) 42%, transparent), transparent);
        content: "";
    }

    .eh-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .eh-avatar {
        display: grid;
        flex: 0 0 44px;
        place-items: center;
        width: 44px;
        height: 44px;
        border: 1px solid color-mix(in srgb, var(--eh-on-primary) 42%, transparent);
        border-radius: 16px;
        background: linear-gradient(
            145deg,
            color-mix(in srgb, var(--eh-on-primary) 27%, transparent),
            color-mix(in srgb, var(--eh-on-primary) 8%, transparent)
        );
        box-shadow: inset 0 1px 0 color-mix(in srgb, var(--eh-on-primary) 30%, transparent);
    }

    .eh-brand-copy {
        display: block;
        min-width: 0;
    }

    .eh-title-line {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .eh-ai-tag {
        padding: 3px 6px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 6px;
        background: color-mix(in srgb, var(--eh-on-primary) 14%, transparent);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .12em;
    }

    #ecoHelpHead small {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 3px;
        color: color-mix(in srgb, var(--eh-on-primary) 82%, transparent);
        font-size: 11px;
        font-weight: 500;
    }

    .eh-online-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--eh-accent);
        box-shadow: 0 0 10px color-mix(in srgb, var(--eh-accent) 75%, transparent);
    }

    #ecoHelpHead button {
        display: grid;
        flex: 0 0 34px;
        place-items: center;
        width: 34px;
        height: 34px;
        border: 1px solid color-mix(in srgb, var(--eh-on-primary) 20%, transparent);
        border-radius: 11px;
        background: color-mix(in srgb, var(--eh-on-primary) 10%, transparent);
        color: var(--eh-on-primary);
        cursor: pointer;
        transition: background .18s ease, transform .18s ease;
    }

    #ecoHelpHead button:hover {
        background: color-mix(in srgb, var(--eh-on-primary) 20%, transparent);
        transform: rotate(6deg);
    }

    #ecoHelpMsgs {
        flex: 1;
        overflow-y: auto;
        padding: 18px 16px 14px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        scrollbar-color: color-mix(in srgb, var(--eh-accent) 38%, transparent) transparent;
        scrollbar-width: thin;
    }

    .eh-msg {
        max-width: 86%;
        padding: 11px 14px;
        border: 1px solid transparent;
        border-radius: 18px;
        font-size: 13px;
        line-height: 1.55;
        word-wrap: break-word;
        animation: ehMessageIn .18s ease both;
    }

    @keyframes ehMessageIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .eh-bot {
        align-self: flex-start;
        border-color: color-mix(in srgb, var(--eh-border) 72%, transparent);
        border-bottom-left-radius: 6px;
        background: linear-gradient(
            145deg,
            color-mix(in srgb, var(--eh-surface-alt) 88%, transparent),
            color-mix(in srgb, var(--eh-surface) 94%, transparent)
        );
        box-shadow: 0 7px 18px rgba(3, 8, 24, .12);
    }

    .eh-bot::before {
        display: block;
        margin-bottom: 5px;
        color: var(--eh-accent);
        content: "LUMI · QUEST SPIRIT";
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .12em;
    }

    .eh-user {
        align-self: flex-end;
        border-color: color-mix(in srgb, var(--eh-on-primary) 18%, transparent);
        border-bottom-right-radius: 6px;
        background: linear-gradient(
            135deg,
            var(--eh-primary),
            color-mix(in srgb, var(--eh-primary) 76%, var(--eh-secondary))
        );
        color: var(--eh-on-primary);
        box-shadow: 0 8px 18px color-mix(in srgb, var(--eh-primary) 24%, transparent);
    }

    .eh-msg p {
        margin: 0 0 6px;
    }

    .eh-msg p:last-child {
        margin: 0;
    }

    .eh-msg ul,
    .eh-msg ol {
        margin: 4px 0 6px 18px;
        padding: 0;
    }

    .eh-msg pre {
        background: color-mix(in srgb, var(--eh-surface) 84%, #000);
        color: #f4f6ff;
        padding: 10px;
        border: 1px solid color-mix(in srgb, var(--eh-border) 38%, transparent);
        border-radius: 11px;
        overflow-x: auto;
        font-size: 12.5px;
        margin: 6px 0;
    }

    .eh-msg code {
        background: color-mix(in srgb, var(--eh-surface-alt) 72%, transparent);
        padding: 1px 4px;
        border-radius: 5px;
    }

    .eh-msg pre code {
        background: none;
        padding: 0;
    }

    #ecoHelpChips {
        padding: 0 16px 13px;
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    #ecoHelpChips button {
        font-size: 11px;
        font-weight: 600;
        padding: 7px 10px;
        border-radius: 999px;
        cursor: pointer;
        background: color-mix(in srgb, var(--eh-accent) 7%, transparent);
        color: var(--eh-text);
        border: 1px solid color-mix(in srgb, var(--eh-accent) 24%, var(--eh-border));
        transition: background .18s ease, border-color .18s ease, transform .18s ease;
    }

    #ecoHelpChips button:hover {
        transform: translateY(-1px);
        background: color-mix(in srgb, var(--eh-accent) 14%, transparent);
        border-color: color-mix(in srgb, var(--eh-accent) 55%, var(--eh-border));
    }

    #ecoHelpForm {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 12px 14px 14px;
        border-top: 1px solid color-mix(in srgb, var(--eh-border) 72%, transparent);
        background: color-mix(in srgb, var(--eh-surface) 88%, var(--eh-primary));
    }

    #ecoHelpInput {
        flex: 1;
        min-width: 0;
        height: 44px;
        border-radius: 14px;
        border: 1px solid var(--eh-border);
        background: var(--eh-surface);
        color: inherit;
        padding: 0 13px;
        font-size: 12px;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    #ecoHelpInput::placeholder {
        color: var(--eh-muted);
    }

    #ecoHelpInput:focus {
        border-color: var(--eh-accent);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--eh-accent) 14%, transparent);
        outline: 0;
    }

    #ecoHelpSend {
        display: grid;
        flex: 0 0 44px;
        place-items: center;
        width: 44px;
        height: 44px;
        border: 0;
        border-radius: 14px;
        background: linear-gradient(
            145deg,
            var(--eh-secondary),
            color-mix(in srgb, var(--eh-secondary) 70%, var(--eh-accent))
        );
        color: var(--eh-on-secondary);
        box-shadow: 0 6px 16px color-mix(in srgb, var(--eh-secondary) 26%, transparent);
        cursor: pointer;
        transition: transform .18s ease, filter .18s ease;
    }

    #ecoHelpSend:hover:not(:disabled) {
        transform: translateY(-1px);
        filter: brightness(1.08);
    }

    #ecoHelpSend svg {
        width: 19px;
        height: 19px;
    }

    #ecoHelpSend:disabled {
        opacity: .55;
        cursor: not-allowed;
        box-shadow: none;
    }

    .eh-typing {
        display: inline-flex;
        align-items: center;
        min-height: 16px;
        padding: 3px 0;
    }

    .eh-typing span {
        display: inline-block;
        width: 6px;
        height: 6px;
        margin: 0 2px;
        border-radius: 50%;
        background: var(--eh-accent);
        opacity: .5;
        animation: ehBlink 1s infinite;
    }

    .eh-typing span:nth-child(2) {
        animation-delay: .2s;
    }

    .eh-typing span:nth-child(3) {
        animation-delay: .4s;
    }

    @keyframes ehBlink {
        0%, 80%, 100% { opacity: .25; transform: translateY(0); }
        40% { opacity: 1; transform: translateY(-3px); }
    }

    @media (max-width: 480px) {
        #ecoHelp {
            right: 12px;
            bottom: 14px;
        }

        #ecoHelpToggle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
        }

        #ecoHelpPanel {
            right: -2px;
            bottom: 74px;
            width: min(400px, calc(100vw - 24px));
            height: min(590px, calc(100vh - 102px));
            border-radius: 28px 28px 22px 22px;
        }
    }

    /* Living Lumi face, mood states, theme badge & study mode bar */
    .eh-orb-face {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        width: 100%;
        height: 100%;
    }

    .eh-orb-eyes {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .eh-orb-eyes i {
        display: block;
        width: 4.5px;
        height: 5.5px;
        border-radius: 99px;
        background: var(--eh-on-primary);
        box-shadow: 0 0 6px color-mix(in srgb, var(--eh-on-primary) 75%, transparent);
        animation: ehFaceBlink 4.6s ease-in-out infinite;
    }

    .eh-orb-smile {
        width: 10px;
        height: 4px;
        border-bottom: 2px solid var(--eh-on-primary);
        border-radius: 0 0 10px 10px;
        opacity: .9;
        transition: transform .2s ease;
    }

    .eh-theme-badge {
        position: absolute;
        top: -2px;
        right: -2px;
        display: grid;
        place-items: center;
        width: 22px;
        height: 22px;
        border: 1.5px solid var(--eh-surface);
        border-radius: 50%;
        background: var(--eh-accent);
        color: var(--eh-on-secondary);
        font-size: 11px;
        line-height: 1;
        box-shadow: 0 3px 8px rgba(0, 0, 0, .28);
        pointer-events: none;
    }

    .eh-launcher-hint {
        position: absolute;
        right: 82px;
        top: 50%;
        padding: 6px 12px;
        border: 1px solid var(--eh-border);
        border-radius: 999px;
        background: var(--eh-surface);
        color: var(--eh-text);
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
        box-shadow: 0 10px 24px rgba(0, 0, 0, .22);
        opacity: 0;
        transform: translate(6px, -50%);
        pointer-events: none;
        transition: opacity .2s ease, transform .2s ease;
    }

    #ecoHelpToggle:hover .eh-launcher-hint,
    #ecoHelpToggle:focus-visible .eh-launcher-hint {
        opacity: 1;
        transform: translate(0, -50%);
    }

    #ecoHelp.open .eh-launcher-hint {
        display: none;
    }

    #ecoHelp[data-mood="thinking"] .eh-orbit-track {
        animation-duration: 1.4s;
    }

    #ecoHelp[data-mood="thinking"] .eh-orb-eyes i {
        animation: ehBlink 1s infinite;
    }

    #ecoHelp[data-mood="excited"] .eh-orb {
        animation: ehExcitedBounce .55s ease-in-out 2;
    }

    #ecoHelp[data-mood="excited"] .eh-orb-smile {
        transform: scaleX(1.25) scaleY(1.25);
    }

    .eh-head-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    #ecoHelpSound.is-muted {
        opacity: .62;
    }

    #ecoHelpModes {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px 6px;
        border-bottom: 1px solid color-mix(in srgb, var(--eh-border) 65%, transparent);
        background: color-mix(in srgb, var(--eh-surface-alt) 52%, transparent);
        overflow-x: auto;
        scrollbar-width: none;
    }

    #ecoHelpModes::-webkit-scrollbar {
        display: none;
    }

    .eh-mode-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border: 1px solid var(--eh-border);
        border-radius: 999px;
        background: var(--eh-surface);
        color: var(--eh-muted);
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        transition: all .18s ease;
    }

    .eh-mode-btn:hover {
        color: var(--eh-text);
        border-color: color-mix(in srgb, var(--eh-accent) 55%, var(--eh-border));
    }

    .eh-mode-btn.is-active {
        background: linear-gradient(135deg, var(--eh-primary), color-mix(in srgb, var(--eh-primary) 55%, var(--eh-accent)));
        color: var(--eh-on-primary);
        border-color: transparent;
        box-shadow: 0 4px 12px color-mix(in srgb, var(--eh-primary) 34%, transparent);
    }

    .eh-msg-copy {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 6px;
        padding: 3px 8px;
        border: 1px solid var(--eh-border);
        border-radius: 999px;
        background: color-mix(in srgb, var(--eh-surface) 80%, transparent);
        color: var(--eh-muted);
        font-size: 10.5px;
        font-weight: 700;
        cursor: pointer;
    }

    .eh-msg-copy:hover {
        color: var(--eh-text);
        border-color: var(--eh-accent);
    }

    @keyframes ehFaceBlink {
        0%, 45%, 49%, 94%, 100% { transform: scaleY(1); }
        47%, 96% { transform: scaleY(.12); }
    }

    @keyframes ehExcitedBounce {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-6px) scale(1.08); }
    }

    @media (prefers-reduced-motion: reduce) {
        #ecoHelpToggle,
        #ecoHelpHead button,
        #ecoHelpChips button,
        #ecoHelpSend,
        .eh-mode-btn {
            transition: none;
        }

        #ecoHelpToggle::after,
        #ecoHelp.open #ecoHelpPanel,
        .eh-msg,
        .eh-orb,
        .eh-orbit-track,
        .eh-orb-spark,
        .eh-orb-eyes i,
        .eh-typing span {
            animation: none;
        }
    }
</style>

<div id="ecoHelp" data-mood="idle" data-theme="{{ $helpThemeKey }}">
    <div id="ecoHelpPanel" role="dialog" aria-label="Lumi learning companion" aria-modal="false">
        <div id="ecoHelpHead">
            <div class="eh-brand">
                <span class="eh-avatar" aria-hidden="true">
                    <span class="eh-orb">
                        <span class="eh-orbit-track"></span>
                        <span class="eh-orb-core">
                            <span class="eh-orb-face">
                                <span class="eh-orb-eyes"><i></i><i></i></span>
                                <span class="eh-orb-smile"></span>
                            </span>
                        </span>
                        <span class="eh-orb-spark"></span>
                    </span>
                </span>
                <span class="eh-brand-copy">
                    <span class="eh-title-line">Lumi <span class="eh-ai-tag">{{ $helpPersonaTag }}</span></span>
                    <small><span class="eh-online-dot" aria-hidden="true"></span>Level {{ $helpLevel }} · {{ number_format($helpXp) }} XP · {{ $helpRankTitle }}</small>
                </span>
            </div>
            <div class="eh-head-actions">
                <button type="button" id="ecoHelpSound" aria-label="Toggle Lumi sound chime" title="Toggle reply chime">
                    <svg viewBox="0 0 20 20" width="15" height="15" aria-hidden="true">
                        <path d="M9 4.5 5.2 7.5H2.8v5h2.4L9 15.5V4.5Zm3.8 2.6a4 4 0 0 1 0 5.8m2.2-8a7 7 0 0 1 0 10.2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <button type="button" id="ecoHelpClear" aria-label="Clear chat history" title="Start fresh chat">
                    <svg viewBox="0 0 20 20" width="15" height="15" aria-hidden="true">
                        <path d="M4.5 9.5a5.5 5.5 0 0 1 9.6-3.7l1.4 1.2M15.5 4.2v2.8h-2.8M15.5 10.5a5.5 5.5 0 0 1-9.6 3.7L4.5 13" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <button type="button" id="ecoHelpClose" aria-label="Close help chat">
                    <svg viewBox="0 0 20 20" width="17" height="17" aria-hidden="true">
                        <path d="m5 5 10 10M15 5 5 15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>
        <div id="ecoHelpModes" role="tablist" aria-label="Companion modes">
            <button type="button" class="eh-mode-btn is-active" data-mode="guide" role="tab" aria-selected="true">🧭 Guide</button>
            <button type="button" class="eh-mode-btn" data-mode="simple" role="tab" aria-selected="false">✨ Explain Simply</button>
            <button type="button" class="eh-mode-btn" data-mode="quiz" role="tab" aria-selected="false">⚡ Quiz Me</button>
            <button type="button" class="eh-mode-btn" data-mode="coach" role="tab" aria-selected="false">🏆 XP Coach</button>
        </div>
        <div id="ecoHelpMsgs" aria-live="polite"></div>
        <div id="ecoHelpChips" role="group" aria-label="Suggested questions"></div>
        <form id="ecoHelpForm" autocomplete="off">
            <input id="ecoHelpInput" type="text" maxlength="1000" placeholder="Ask Lumi anything about {{ $helpThemeName }} or EcoQuest..." aria-label="Your question" required>
            <button id="ecoHelpSend" type="submit" aria-label="Send message">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M4.5 12h14m-5.5-5.5L18.5 12 13 17.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </form>
    </div>
    <button type="button" id="ecoHelpToggle" aria-label="Chat with Lumi, your quest companion" aria-expanded="false">
        <span class="eh-launcher-hint" aria-hidden="true">{{ $helpThemeIcon }} Ask Lumi · {{ $helpThemeName }}</span>
        <span class="eh-orb" aria-hidden="true">
            <span class="eh-orbit-track"></span>
            <span class="eh-orb-core">
                <span class="eh-orb-face">
                    <span class="eh-orb-eyes"><i></i><i></i></span>
                    <span class="eh-orb-smile"></span>
                </span>
            </span>
            <span class="eh-orb-spark"></span>
        </span>
        <span class="eh-theme-badge" aria-hidden="true">{{ $helpThemeIcon }}</span>
        <span class="eh-bot-status" aria-hidden="true"></span>
    </button>
</div>

<script>
    (() => {
        const root = document.getElementById('ecoHelp');
        const toggle = document.getElementById('ecoHelpToggle');
        const closeBtn = document.getElementById('ecoHelpClose');
        const clearBtn = document.getElementById('ecoHelpClear');
        const soundBtn = document.getElementById('ecoHelpSound');
        const modeBar = document.getElementById('ecoHelpModes');
        const msgs = document.getElementById('ecoHelpMsgs');
        const chips = document.getElementById('ecoHelpChips');
        const form = document.getElementById('ecoHelpForm');
        const input = document.getElementById('ecoHelpInput');
        const send = document.getElementById('ecoHelpSend');
        const url = @json(route('student.help-chat'));
        const csrf = @json(csrf_token());
        const KEY = 'ecoHelpHistory:' + @json($helpStudentId);
        const SOUND_KEY = 'ecoHelpMuted:' + @json($helpStudentId);
        const LOGOUT_URL = @json(route('logout-user'));
        const activeTheme = @json($helpThemeKey);
        const themeName = @json($helpThemeName);

        // Remove the old shared key from the earlier version, and any other student's saved chat
        try {
            Object.keys(sessionStorage).forEach(k => {
                if (k.startsWith('ecoHelpHistory') && k !== KEY) sessionStorage.removeItem(k);
            });
        } catch (e) {}

        let muted = false;
        try {
            muted = sessionStorage.getItem(SOUND_KEY) === '1';
        } catch (e) {}
        if (soundBtn && muted) soundBtn.classList.add('is-muted');

        let activeMode = 'guide';
        const themeQuizPrompt = {
            chess: 'Quiz me on chess tactics!',
            coding: 'Quiz me on coding fundamentals!',
            creative: 'Quiz me on art & color theory!',
            art: 'Quiz me on art & color theory!',
            music: 'Quiz me on music & rhythm!',
            science: 'Quiz me on science concepts!',
            mathematics: 'Give me a quick math sprint puzzle!',
            environment: 'Quiz me on protecting our planet!',
        };

        const modeSuggestions = {
            guide: [
                'How do I start a quest?',
                'How do I earn XP?',
                themeQuizPrompt[activeTheme] || 'Explain my recommended topics',
                'Give me a study tip'
            ],
            simple: [
                `Explain ${themeName} like I am 10`,
                'Why do loops or patterns matter?',
                'Explain how XP leveling works simply'
            ],
            quiz: [
                themeQuizPrompt[activeTheme] || 'Quiz me with 1 fun challenge!',
                'Give me another quick mini challenge',
                'Give me a tough bonus question!'
            ],
            coach: [
                'Build a 10-minute XP plan for me',
                'How should I unlock more badges?',
                'What quest or topic should I pick next?'
            ],
        };

        const modePlaceholders = {
            guide: `Ask Lumi anything about ${themeName} or EcoQuest...`,
            simple: 'Ask any concept — Lumi will explain it simply...',
            quiz: 'Say "quiz me" or reply A, B, C to Lumi’s challenge...',
            coach: 'Ask Lumi for an XP plan, study habit, or streak tip...',
        };

        let history = [];

        try {
            history = JSON.parse(sessionStorage.getItem(KEY) || '[]');
        } catch (e) {
            history = [];
        }
        if (!Array.isArray(history)) history = [];

        const esc = s => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

        function setMood(mood, revertMs = 0) {
            root.setAttribute('data-mood', mood);
            if (revertMs > 0) {
                setTimeout(() => {
                    if (root.getAttribute('data-mood') === mood) {
                        root.setAttribute('data-mood', 'idle');
                    }
                }, revertMs);
            }
        }

        function chimeReply() {
            if (muted) return;
            try {
                const Ctx = window.AudioContext || window.webkitAudioContext;
                if (!Ctx) return;
                const ctx = new Ctx();
                const now = ctx.currentTime;
                [587.33, 783.99].forEach((freq, idx) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, now + idx * 0.07);
                    gain.gain.setValueAtTime(0.03, now + idx * 0.07);
                    gain.gain.exponentialRampToValueAtTime(0.0001, now + idx * 0.07 + 0.16);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now + idx * 0.07);
                    osc.stop(now + idx * 0.07 + 0.18);
                });
            } catch (e) {}
        }

        // Tiny, safe markdown: escape first, then format.
        function render(text) {
            const blocks = [];
            let t = esc(text).replace(/```(?:\w+)?\n?([\s\S]*?)```/g, (_, code) => {
                blocks.push('<pre><code>' + code.replace(/\n$/, '') + '</code></pre>');
                return '\u0000' + (blocks.length - 1) + '\u0000';
            });
            t = t.replace(/`([^`\n]+)`/g, '<code>$1</code>')
                .replace(/\*\*([^*\n]+)\*\*/g, '<strong>$1</strong>');
            const out = [];
            let list = null;
            t.split('\n').forEach(line => {
                const ul = line.match(/^\s*[-*•]\s+(.*)/),
                    ol = line.match(/^\s*\d+[.)]\s+(.*)/);
                const kind = ul ? 'ul' : ol ? 'ol' : null;
                if (kind) {
                    if (list !== kind) {
                        if (list) out.push('</' + list + '>');
                        out.push('<' + kind + '>');
                        list = kind;
                    }
                    out.push('<li>' + (ul || ol)[1] + '</li>');
                } else {
                    if (list) {
                        out.push('</' + list + '>');
                        list = null;
                    }
                    if (line.trim()) out.push(/^\u0000\d+\u0000$/.test(line.trim()) ? line.trim() : '<p>' + line + '</p>');
                }
            });
            if (list) out.push('</' + list + '>');
            return out.join('').replace(/\u0000(\d+)\u0000/g, (_, i) => blocks[i]);
        }

        function add(role, text, html) {
            const el = document.createElement('div');
            el.className = 'eh-msg ' + (role === 'user' ? 'eh-user' : 'eh-bot');
            if (role === 'user') {
                el.textContent = text;
            } else {
                el.innerHTML = html || render(text);
                if (!html && text && text.includes('```') && navigator.clipboard) {
                    const copyBtn = document.createElement('button');
                    copyBtn.type = 'button';
                    copyBtn.className = 'eh-msg-copy';
                    copyBtn.textContent = 'Copy code';
                    copyBtn.addEventListener('click', () => {
                        const match = text.match(/```(?:\w+)?\n?([\s\S]*?)```/);
                        if (!match) return;
                        navigator.clipboard.writeText(match[1].trim()).then(() => {
                            copyBtn.textContent = 'Copied!';
                            setTimeout(() => { copyBtn.textContent = 'Copy code'; }, 1400);
                        }).catch(() => {});
                    });
                    el.appendChild(copyBtn);
                }
            }
            msgs.appendChild(el);
            msgs.scrollTop = msgs.scrollHeight;
            return el;
        }

        function renderChips() {
            chips.innerHTML = '';
            const items = modeSuggestions[activeMode] || modeSuggestions.guide;
            items.forEach(s => {
                const b = document.createElement('button');
                b.type = 'button';
                b.textContent = s;
                b.addEventListener('click', () => ask(s));
                chips.appendChild(b);
            });
            chips.style.display = '';
        }

        function save() {
            history = history.slice(-10);
            try {
                sessionStorage.setItem(KEY, JSON.stringify(history));
            } catch (e) {}
        }

        function open(state) {
            root.classList.toggle('open', state);
            toggle.setAttribute('aria-expanded', state ? 'true' : 'false');
            if (state) input.focus();
        }

        function formatOutgoingMessage(raw) {
            if (activeMode === 'simple') return `[Mode: Simple] ${raw}`;
            if (activeMode === 'quiz') return `[Mode: Quiz] ${raw}`;
            if (activeMode === 'coach') return `[Mode: Coach] ${raw}`;
            return raw;
        }

        async function ask(displayMessage) {
            const payloadMessage = formatOutgoingMessage(displayMessage);
            chips.style.display = 'none';
            add('user', displayMessage);
            const typing = add('bot', '', '<span class="eh-typing" aria-label="Typing"><span></span><span></span><span></span></span>');
            setMood('thinking');
            send.disabled = true;
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        message: payloadMessage,
                        history
                    })
                });
                const data = await res.json().catch(() => ({}));
                typing.remove();
                if (res.status === 429) {
                    setMood('idle');
                    add('bot', 'You are sending messages too fast. Please wait a moment.');
                    return;
                }
                if (!res.ok || !data.success) {
                    setMood('idle');
                    add('bot', data.message || 'Sorry, something went wrong. Please try again.');
                    return;
                }
                add('bot', data.reply);
                setMood('excited', 1400);
                chimeReply();
                history.push({
                    role: 'user',
                    content: displayMessage
                }, {
                    role: 'assistant',
                    content: data.reply
                });
                save();
            } catch (e) {
                typing.remove();
                setMood('idle');
                add('bot', 'I could not reach the server. Check your connection and try again.');
            } finally {
                send.disabled = false;
                input.focus();
            }
        }

        if (modeBar) {
            modeBar.addEventListener('click', (event) => {
                const btn = event.target.closest('.eh-mode-btn');
                if (!btn) return;
                activeMode = btn.dataset.mode || 'guide';
                modeBar.querySelectorAll('.eh-mode-btn').forEach(b => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                input.placeholder = modePlaceholders[activeMode] || modePlaceholders.guide;
                renderChips();
                if (activeMode === 'quiz' && history.length === 0) {
                    ask(themeQuizPrompt[activeTheme] || 'Quiz me with 1 fun challenge!');
                } else {
                    input.focus();
                }
            });
        }

        if (soundBtn) {
            soundBtn.addEventListener('click', () => {
                muted = !muted;
                soundBtn.classList.toggle('is-muted', muted);
                try { sessionStorage.setItem(SOUND_KEY, muted ? '1' : '0'); } catch (e) {}
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                history = [];
                try { sessionStorage.removeItem(KEY); } catch (e) {}
                msgs.innerHTML = '';
                add('bot', `Fresh start! I'm **Lumi**, your ${themeName} spirit companion. Pick a mode above or ask me anything!`);
                renderChips();
                setMood('excited', 1000);
                input.focus();
            });
        }

        toggle.addEventListener('click', () => open(!root.classList.contains('open')));
        closeBtn.addEventListener('click', () => {
            open(false);
            toggle.focus();
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && root.classList.contains('open')) open(false);
        });
        form.addEventListener('submit', e => {
            e.preventDefault();
            const m = input.value.trim();
            if (!m || send.disabled) return;
            input.value = '';
            ask(m);
        });

        document.addEventListener('submit', e => {
            if (e.target.action === LOGOUT_URL) {
                try {
                    sessionStorage.removeItem(KEY);
                    sessionStorage.removeItem(SOUND_KEY);
                } catch (err) {}
            }
        });

        if (history.length) {
            history.forEach(h => add(h.role === 'user' ? 'user' : 'bot', h.content));
            chips.style.display = 'none';
        } else {
            add('bot', `Hey, explorer! I'm **Lumi**, your ${themeName} companion. Try **Quiz Me**, **Explain Simply**, or ask about quests and XP!`);
            renderChips();
        }
    })();
</script>