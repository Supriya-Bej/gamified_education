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
     * Generate a seamless 240x240 tiled SVG data URI containing subject-specific
     * logos, symbols, and signs for full-page background branding.
     */
    public static function backgroundPatternDataUri(
        string $themeKey,
        string $color = '#6C5CE7',
        bool $isDarkMode = false
    ): string {
        $safeColor = preg_match('/\A#[0-9a-fA-F]{6}\z/', trim($color)) === 1
            ? strtoupper(trim($color))
            : ($isDarkMode ? '#FFFFFF' : '#4C3BCE');
        $opacity = $isDarkMode ? '0.11' : '0.13';
        $softOpacity = $isDarkMode ? '0.07' : '0.08';

        $shapes = match ($themeKey) {
            'coding' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M26 32 L14 44 L26 56 M46 32 L58 44 L46 56 M39 28 L33 60"/>
                    <rect x="134" y="22" width="54" height="38" rx="7"/>
                    <line x1="134" y1="33" x2="188" y2="33"/>
                    <path d="M144 43 L152 49 L144 54 M157 54 L172 54"/>
                    <path d="M36 140 C28 140 28 154 22 156 C28 158 28 172 36 172 M58 140 C66 140 66 154 72 156 C66 158 66 172 58 172"/>
                    <circle cx="152" cy="144" r="5"/>
                    <circle cx="182" cy="144" r="5"/>
                    <circle cx="167" cy="176" r="5"/>
                    <path d="M152 149 L152 161 Q152 168 167 168 L167 171 M182 149 L182 161 Q182 168 167 168"/>
                </g>
                <g fill="{$safeColor}" font-family="monospace" font-weight="800">
                    <text x="84" y="98" font-size="18" transform="rotate(-10 84 98)">01</text>
                    <text x="196" y="106" font-size="18" transform="rotate(12 196 106)">=&gt;</text>
                    <text x="92" y="214" font-size="18" transform="rotate(-8 92 214)">\$_</text>
                    <text x="192" y="218" font-size="17" transform="rotate(8 192 218)">fn()</text>
                </g>
SVG,
            'creative', 'art' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M46 22 C24 22 14 38 16 54 C18 68 32 72 40 66 C45 62 42 54 48 52 C56 50 62 64 72 56 C82 48 74 22 46 22 Z"/>
                    <circle cx="32" cy="38" r="3.5" fill="{$safeColor}"/>
                    <circle cx="46" cy="33" r="3.5" fill="{$safeColor}"/>
                    <circle cx="60" cy="40" r="3.5" fill="{$safeColor}"/>
                    <circle cx="28" cy="52" r="3" fill="{$safeColor}"/>
                    <path d="M142 64 L182 24 L190 32 L150 72 L138 76 Z"/>
                    <path d="M174 32 L182 40"/>
                    <path d="M138 76 C132 82 126 78 130 70 C134 64 140 68 138 76 Z" fill="{$safeColor}"/>
                    <rect x="26" y="138" width="44" height="36" rx="5"/>
                    <path d="M32 168 L44 152 L54 162 L62 154 L66 168"/>
                    <circle cx="56" cy="147" r="3.5"/>
                    <path d="M168 134 L173 147 L186 150 L175 159 L178 172 L168 165 L158 172 L161 159 L150 150 L163 147 Z"/>
                </g>
                <g fill="{$safeColor}" font-family="serif" font-weight="700">
                    <text x="98" y="114" font-size="22" transform="rotate(-14 98 114)">✦</text>
                    <text x="108" y="218" font-size="22" transform="rotate(10 108 218)">✿</text>
                    <text x="204" y="210" font-size="20" transform="rotate(-12 204 210)">✎</text>
                </g>
SVG,
            'chess' => <<<SVG
                <g fill="{$safeColor}" opacity="{$softOpacity}">
                    <rect x="0" y="0" width="60" height="60"/>
                    <rect x="120" y="0" width="60" height="60"/>
                    <rect x="60" y="60" width="60" height="60"/>
                    <rect x="180" y="60" width="60" height="60"/>
                    <rect x="0" y="120" width="60" height="60"/>
                    <rect x="120" y="120" width="60" height="60"/>
                    <rect x="60" y="180" width="60" height="60"/>
                    <rect x="180" y="180" width="60" height="60"/>
                </g>
                <g fill="{$safeColor}" font-family="serif">
                    <text x="18" y="42" font-size="28">♔</text>
                    <text x="138" y="42" font-size="28">♞</text>
                    <text x="78" y="102" font-size="28">♕</text>
                    <text x="198" y="102" font-size="28">♗</text>
                    <text x="18" y="162" font-size="28">♖</text>
                    <text x="138" y="162" font-size="28">♙</text>
                    <text x="78" y="222" font-size="28">♘</text>
                    <text x="198" y="222" font-size="28">♔</text>
                </g>
SVG,
            'music' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="1.6">
                    <path d="M0 44 Q60 36 120 44 T240 44" opacity="0.6"/>
                    <path d="M0 164 Q60 156 120 164 T240 164" opacity="0.6"/>
                    <circle cx="176" cy="54" r="22" stroke-width="2"/>
                    <circle cx="176" cy="54" r="7" stroke-width="2"/>
                    <circle cx="56" cy="176" r="18" stroke-width="2"/>
                    <path d="M40 176 A16 16 0 0 1 72 176"/>
                </g>
                <g fill="{$safeColor}" font-family="Georgia, serif">
                    <text x="26" y="56" font-size="30" transform="rotate(-10 26 56)">𝄞</text>
                    <text x="104" y="104" font-size="26" transform="rotate(10 104 104)">♫</text>
                    <text x="192" y="128" font-size="24" transform="rotate(-8 192 128)">♪</text>
                    <text x="132" y="206" font-size="26" transform="rotate(8 132 206)">♬</text>
                    <text x="26" y="124" font-size="22" transform="rotate(12 26 124)">♩</text>
                </g>
SVG,
            'technology' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="28" y="28" width="32" height="32" rx="6"/>
                    <rect x="37" y="37" width="14" height="14" rx="2"/>
                    <path d="M36 20 V28 M44 20 V28 M52 20 V28 M36 60 V68 M44 60 V68 M52 60 V68 M20 36 H28 M20 44 H28 M20 52 H28 M60 36 H68 M60 44 H68 M60 52 H68"/>
                    <circle cx="172" cy="52" r="14"/>
                    <circle cx="172" cy="52" r="5"/>
                    <path d="M172 32 V38 M172 66 V72 M152 52 H158 M186 52 H192 M158 38 L162 42 M182 62 L186 66 M186 38 L182 42 M162 62 L158 66"/>
                    <path d="M44 166 A22 22 0 0 1 76 166 M50 174 A13 13 0 0 1 70 174"/>
                    <circle cx="60" cy="182" r="3" fill="{$safeColor}"/>
                    <path d="M138 160 H164 L176 146 H198"/>
                    <circle cx="138" cy="160" r="3.5" fill="{$safeColor}"/>
                    <circle cx="198" cy="146" r="3.5" fill="{$safeColor}"/>
                </g>
                <g fill="{$safeColor}" font-family="monospace" font-weight="800">
                    <text x="104" y="114" font-size="18">0101</text>
                    <text x="150" y="206" font-size="17">⚡ AI</text>
                </g>
SVG,
            'science' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <ellipse cx="48" cy="48" rx="24" ry="10" transform="rotate(30 48 48)"/>
                    <ellipse cx="48" cy="48" rx="24" ry="10" transform="rotate(-30 48 48)"/>
                    <ellipse cx="48" cy="48" rx="10" ry="24"/>
                    <circle cx="48" cy="48" r="3.5" fill="{$safeColor}"/>
                    <path d="M162 24 H182 M167 24 V42 L152 68 Q149 74 156 74 H188 Q195 74 192 68 L177 42 V24"/>
                    <line x1="158" y1="60" x2="186" y2="60"/>
                    <path d="M36 144 C52 152 52 164 36 172 C20 180 20 192 36 200"/>
                    <path d="M56 144 C40 152 40 164 56 172 C72 180 72 192 56 200"/>
                    <line x1="38" y1="154" x2="54" y2="154"/>
                    <line x1="38" y1="190" x2="54" y2="190"/>
                    <circle cx="168" cy="162" r="14"/>
                    <line x1="178" y1="172" x2="192" y2="186" stroke-width="3"/>
                </g>
                <g fill="{$safeColor}" font-family="sans-serif" font-weight="700">
                    <text x="98" y="112" font-size="16">H₂O</text>
                    <text x="102" y="212" font-size="18">⚗</text>
                </g>
SVG,
            'mathematics' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linejoin="round">
                    <polygon points="154,68 194,68 154,28"/>
                    <rect x="154" y="58" width="10" height="10"/>
                    <circle cx="54" cy="170" r="20"/>
                    <line x1="34" y1="170" x2="74" y2="170"/>
                    <line x1="54" y1="150" x2="54" y2="190"/>
                </g>
                <g fill="{$safeColor}" font-family="Georgia, serif" font-weight="700">
                    <text x="26" y="56" font-size="28" transform="rotate(-10 26 56)">∑</text>
                    <text x="98" y="98" font-size="28" transform="rotate(12 98 98)">π</text>
                    <text x="148" y="148" font-size="26" transform="rotate(-8 148 148)">√x</text>
                    <text x="176" y="206" font-size="28" transform="rotate(8 176 206)">∞</text>
                    <text x="98" y="210" font-size="22">x² + y²</text>
                    <text x="196" y="106" font-size="24">Δ</text>
                </g>
SVG,
            'sports' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M34 28 H62 V44 C62 54 55 60 48 60 C41 60 34 54 34 44 Z"/>
                    <path d="M34 33 H25 C25 43 29 47 34 47 M62 33 H71 C71 43 67 47 62 47"/>
                    <line x1="48" y1="60" x2="48" y2="70"/>
                    <line x1="37" y1="70" x2="59" y2="70"/>
                    <circle cx="170" cy="52" r="20"/>
                    <polygon points="170,42 178,48 175,58 165,58 162,48"/>
                    <circle cx="54" cy="166" r="20"/>
                    <circle cx="54" cy="166" r="10"/>
                    <circle cx="54" cy="166" r="3" fill="{$safeColor}"/>
                    <circle cx="170" cy="166" r="18"/>
                    <path d="M164 142 H176 M170 166 L178 158"/>
                </g>
                <g fill="{$safeColor}" font-family="sans-serif" font-weight="800">
                    <text x="104" y="112" font-size="22" transform="rotate(-12 104 112)">⚡</text>
                    <text x="108" y="214" font-size="20">★ #1</text>
                </g>
SVG,
            'reading' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 36 Q42 28 52 38 Q62 28 82 36 V70 Q62 62 52 72 Q42 62 22 70 Z"/>
                    <line x1="52" y1="38" x2="52" y2="72"/>
                    <path d="M156 26 H184 V72 L170 60 L156 72 Z"/>
                    <path d="M40 184 L74 142 C80 134 86 140 80 148 L48 188 L36 192 Z"/>
                    <rect x="148" y="144" width="46" height="44" rx="5"/>
                    <line x1="158" y1="156" x2="184" y2="156"/>
                    <line x1="158" y1="166" x2="184" y2="166"/>
                    <line x1="158" y1="176" x2="176" y2="176"/>
                </g>
                <g fill="{$safeColor}" font-family="Georgia, serif" font-weight="700">
                    <text x="104" y="110" font-size="28">“ ”</text>
                    <text x="104" y="214" font-size="20">✦</text>
                </g>
SVG,
            'puzzles' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M28 32 H44 A6 6 0 1 1 56 32 H70 V48 A6 6 0 1 1 70 60 V74 H28 V60 A6 6 0 1 0 28 48 Z"/>
                    <circle cx="162" cy="48" r="11"/>
                    <path d="M173 48 H198 M188 48 V58 M196 48 V56"/>
                    <polygon points="48,144 68,156 68,180 48,192 28,180 28,156"/>
                    <polyline points="28,156 48,168 68,156"/>
                    <line x1="48" y1="168" x2="48" y2="192"/>
                    <rect x="146" y="146" width="44" height="44" rx="8"/>
                    <path d="M168 146 V168 H190 M146 172 H164"/>
                </g>
                <g fill="{$safeColor}" font-family="sans-serif" font-weight="800">
                    <text x="106" y="114" font-size="26" transform="rotate(-10 106 114)">?</text>
                    <text x="108" y="214" font-size="22">❖</text>
                </g>
SVG,
            'general_knowledge', 'geography' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="50" cy="50" r="24"/>
                    <ellipse cx="50" cy="50" rx="11" ry="24"/>
                    <line x1="26" y1="50" x2="74" y2="50"/>
                    <path d="M30 38 H70 M30 62 H70"/>
                    <circle cx="172" cy="52" r="22"/>
                    <polygon points="172,34 177,48 190,52 177,56 172,70 167,56 154,52 167,48"/>
                    <path d="M34 184 L52 150 L66 174 L76 160 L90 184 Z"/>
                    <path d="M152 184 H192 M158 154 V184 M172 154 V184 M186 154 V184 M148 154 L172 140 L196 154 Z"/>
                </g>
                <g fill="{$safeColor}" font-family="sans-serif" font-weight="700">
                    <text x="104" y="112" font-size="20">N · E</text>
                    <text x="108" y="214" font-size="20">✦</text>
                </g>
SVG,
            'environment' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M30 68 C30 38 56 26 74 26 C74 52 56 68 30 68 Z"/>
                    <path d="M30 68 C42 56 54 44 68 32"/>
                    <circle cx="172" cy="50" r="22"/>
                    <path d="M162 40 C168 46 162 56 170 62 M178 36 C182 44 176 52 184 56"/>
                    <path d="M46 154 L58 176 H34 Z"/>
                    <path d="M52 188 C52 172 52 162 52 154 M52 168 C40 166 36 158 38 152 M52 162 C64 160 68 152 66 146"/>
                    <path d="M172 144 C186 164 186 184 172 184 C158 184 158 164 172 144 Z"/>
                </g>
                <g fill="{$safeColor}" font-family="sans-serif" font-weight="700">
                    <text x="104" y="114" font-size="22">♻</text>
                    <text x="108" y="214" font-size="20">🌱</text>
                </g>
SVG,
            'business' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="28" y="54" width="10" height="20" rx="2"/>
                    <rect x="44" y="42" width="10" height="32" rx="2"/>
                    <rect x="60" y="28" width="10" height="46" rx="2"/>
                    <polyline points="26,44 46,30 68,20"/>
                    <rect x="148" y="38" width="46" height="34" rx="6"/>
                    <path d="M162 38 V32 H180 V38 M148 52 H194"/>
                    <polygon points="52,148 72,168 52,188 32,168"/>
                    <circle cx="172" cy="168" r="20"/>
                </g>
                <g fill="{$safeColor}" font-family="sans-serif" font-weight="800">
                    <text x="104" y="114" font-size="24">↗</text>
                    <text x="165" y="175" font-size="20">$</text>
                </g>
SVG,
            'gaming' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M30 42 H70 C78 42 82 54 78 66 C76 72 68 72 64 64 L60 58 H40 L36 64 C32 72 24 72 22 66 C18 54 22 42 30 42 Z"/>
                    <path d="M36 48 V56 M32 52 H40"/>
                    <circle cx="63" cy="50" r="2" fill="{$safeColor}"/>
                    <circle cx="68" cy="54" r="2" fill="{$safeColor}"/>
                    <polygon points="172,30 190,52 172,74 154,52"/>
                    <path d="M48 148 L54 160 L67 162 L57 171 L60 184 L48 178 L36 184 L39 171 L29 162 L42 160 Z"/>
                    <rect x="150" y="148" width="40" height="34" rx="6"/>
                    <line x1="158" y1="164" x2="182" y2="164"/>
                </g>
                <g fill="{$safeColor}" font-family="monospace" font-weight="800">
                    <text x="104" y="114" font-size="20">XP+</text>
                    <text x="106" y="214" font-size="20">◆ ★</text>
                </g>
SVG,
            'history' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M36 28 H72 V70 H36 Z M30 28 A6 6 0 0 1 36 22 H66 A6 6 0 0 1 72 28 M30 70 A6 6 0 0 0 36 76 H66 A6 6 0 0 0 72 70"/>
                    <line x1="44" y1="42" x2="64" y2="42"/>
                    <line x1="44" y1="52" x2="64" y2="52"/>
                    <path d="M150 74 H194 M156 44 V74 M172 44 V74 M188 44 V74 M146 44 L172 28 L198 44 Z"/>
                    <path d="M38 144 H68 L53 166 L68 188 H38 L53 166 Z"/>
                    <circle cx="172" cy="166" r="20"/>
                    <path d="M172 154 V166 L181 172"/>
                </g>
                <g fill="{$safeColor}" font-family="Georgia, serif" font-weight="700">
                    <text x="104" y="114" font-size="22">⚔</text>
                    <text x="104" y="216" font-size="18">MMXXVI</text>
                </g>
SVG,
            'psychology' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M50 30 C36 30 28 40 30 52 C26 60 32 70 42 70 H50 M50 30 C64 30 72 40 70 52 C74 60 68 70 58 70 H50 M50 30 V70"/>
                    <path d="M152 34 H192 C198 34 202 38 202 44 V62 C202 68 198 72 192 72 H170 L158 82 V72 H152 C146 72 142 68 142 62 V44 C142 38 146 34 152 34 Z"/>
                    <circle cx="52" cy="164" r="18"/>
                    <circle cx="52" cy="164" r="9"/>
                    <circle cx="172" cy="158" r="16"/>
                    <path d="M164 176 H180 M166 182 H178"/>
                </g>
                <g fill="{$safeColor}" font-family="sans-serif" font-weight="700">
                    <text x="106" y="116" font-size="22">Ψ</text>
                    <text x="108" y="216" font-size="20">✦</text>
                </g>
SVG,
            'self_improvement' => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="52" cy="52" r="22"/>
                    <circle cx="52" cy="52" r="13"/>
                    <circle cx="52" cy="52" r="4" fill="{$safeColor}"/>
                    <path d="M148 74 L172 34 L196 74 Z"/>
                    <path d="M172 34 V20 H188 L182 26 L188 32 H172"/>
                    <polyline points="32,182 48,164 60,172 78,146"/>
                    <polyline points="68,146 78,146 78,156"/>
                    <polygon points="172,144 162,168 172,168 168,188 186,162 175,162"/>
                </g>
                <g fill="{$safeColor}" font-family="sans-serif" font-weight="800">
                    <text x="104" y="114" font-size="20">100%</text>
                    <text x="108" y="214" font-size="20">▲</text>
                </g>
SVG,
            default => <<<SVG
                <g fill="none" stroke="{$safeColor}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="48,28 66,38 66,58 48,68 30,58 30,38"/>
                    <circle cx="172" cy="50" r="18"/>
                    <path d="M164 68 H180 M166 74 H178"/>
                    <path d="M48 144 L54 158 L69 160 L58 170 L61 184 L48 177 L35 184 L38 170 L27 160 L42 158 Z"/>
                    <polygon points="172,146 192,166 172,186 152,166"/>
                </g>
                <g fill="{$safeColor}" font-family="sans-serif" font-weight="700">
                    <text x="106" y="114" font-size="22">✦</text>
                    <text x="108" y="214" font-size="20">◇</text>
                </g>
SVG,
        };

        $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='240' height='240' viewBox='0 0 240 240'><g opacity='{$opacity}'>{$shapes}</g></svg>";

        return 'data:image/svg+xml,'.rawurlencode($svg);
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
