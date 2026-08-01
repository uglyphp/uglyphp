<?php

declare(strict_types=1);

/**
 * Generates real, rendered previews of every predesigned component for the docs.
 *
 * Boots the actual UglyPHP components, resolves each showcase's Style through the
 * engine, and emits the true compiled HTML + scoped CSS to a JSON file the
 * VitePress <ComponentPreview> reads. The previews are therefore exactly what the
 * engine produces — not a hand-drawn approximation.
 *
 * Run:  php docs/.vitepress/generate-previews.php
 */

require __DIR__.'/../../vendor/autoload.php';

use Illuminate\Container\Container;
use UglyPHP\Compilation\ClassNameGenerator;
use UglyPHP\Components\Alert;
use UglyPHP\Components\Badge;
use UglyPHP\Components\Button;
use UglyPHP\Components\Card;
use UglyPHP\Components\Input;
use UglyPHP\Components\Modal;
use UglyPHP\Components\Table;
use UglyPHP\Components\Text;
use UglyPHP\Components\UglyComponent;
use UglyPHP\Registry\StyleRegistry;
use UglyPHP\StyleFactory;

$factory = new StyleFactory(new ClassNameGenerator, new StyleRegistry, new Container);

/**
 * Render one component instance for a given selection: returns [html, css].
 * The HTML mirrors the component's Blade view; CSS is the real compiled output.
 *
 * @param  array<string, string>  $selection
 * @return array{html: string, css: string, class: string}
 */
$render = function (UglyComponent $component, array $selection, string $tag, string $inner, array $attrs = []) use ($factory): array {
    $style = $component->styleFor($factory, $selection);
    $class = $style->className();
    $css = $style->compile();

    $attrString = '';
    foreach ($attrs as $name => $value) {
        $attrString .= sprintf(' %s="%s"', $name, htmlspecialchars($value, ENT_QUOTES));
    }

    if ($tag === 'input') {
        $html = sprintf('<input class="%s"%s />', $class, $attrString);
    } elseif ($tag === 'textarea') {
        $html = sprintf('<textarea class="%s"%s>%s</textarea>', $class, $attrString, $inner);
    } else {
        $html = sprintf('<%1$s class="%2$s"%3$s>%4$s</%1$s>', $tag, $class, $attrString, $inner);
    }

    return ['html' => $html, 'css' => $css, 'class' => $class];
};

/**
 * A showcase groups one or more rendered variants under a Blade snippet.
 *
 * @param  list<array{html: string, css: string, class: string}>  $rendered
 */
$showcase = function (string $title, string $blade, array $rendered): array {
    $html = implode("\n", array_map(static fn (array $r): string => $r['html'], $rendered));
    // Deduplicate CSS blocks (identical variants share a rule).
    $css = implode("\n\n", array_values(array_unique(array_map(
        static fn (array $r): string => trim($r['css']),
        $rendered,
    ))));

    return ['title' => $title, 'blade' => $blade, 'html' => $html, 'css' => $css];
};

$previews = [];

// ── Button ────────────────────────────────────────────────────────────────
$previews['button'] = [
    $showcase('Tones', <<<'BLADE'
        <x-ugly-button tone="primary">Primary</x-ugly-button>
        <x-ugly-button tone="secondary">Secondary</x-ugly-button>
        <x-ugly-button tone="danger">Danger</x-ugly-button>
        <x-ugly-button tone="ghost">Ghost</x-ugly-button>
        BLADE, [
        $render(new Button, ['tone' => 'primary', 'size' => 'md'], 'button', 'Primary'),
        $render(new Button, ['tone' => 'secondary', 'size' => 'md'], 'button', 'Secondary'),
        $render(new Button, ['tone' => 'danger', 'size' => 'md'], 'button', 'Danger'),
        $render(new Button, ['tone' => 'ghost', 'size' => 'md'], 'button', 'Ghost'),
    ]),
    $showcase('Sizes', <<<'BLADE'
        <x-ugly-button size="sm">Small</x-ugly-button>
        <x-ugly-button size="md">Medium</x-ugly-button>
        <x-ugly-button size="lg">Large</x-ugly-button>
        BLADE, [
        $render(new Button, ['tone' => 'primary', 'size' => 'sm'], 'button', 'Small'),
        $render(new Button, ['tone' => 'primary', 'size' => 'md'], 'button', 'Medium'),
        $render(new Button, ['tone' => 'primary', 'size' => 'lg'], 'button', 'Large'),
    ]),
];

// ── Badge ─────────────────────────────────────────────────────────────────
$previews['badge'] = [
    $showcase('Tones', <<<'BLADE'
        <x-ugly-badge tone="neutral">Neutral</x-ugly-badge>
        <x-ugly-badge tone="info">Info</x-ugly-badge>
        <x-ugly-badge tone="success">Success</x-ugly-badge>
        <x-ugly-badge tone="warning">Warning</x-ugly-badge>
        <x-ugly-badge tone="danger">Danger</x-ugly-badge>
        BLADE, [
        $render(new Badge, ['tone' => 'neutral'], 'span', 'Neutral'),
        $render(new Badge, ['tone' => 'info'], 'span', 'Info'),
        $render(new Badge, ['tone' => 'success'], 'span', 'Success'),
        $render(new Badge, ['tone' => 'warning'], 'span', 'Warning'),
        $render(new Badge, ['tone' => 'danger'], 'span', 'Danger'),
    ]),
];

// ── Alert ─────────────────────────────────────────────────────────────────
$previews['alert'] = [
    $showcase('Tones', <<<'BLADE'
        <x-ugly-alert tone="info">A neutral, informational message.</x-ugly-alert>
        <x-ugly-alert tone="success">Your changes have been saved.</x-ugly-alert>
        <x-ugly-alert tone="warning">This action needs your attention.</x-ugly-alert>
        <x-ugly-alert tone="error">Something went wrong.</x-ugly-alert>
        BLADE, [
        $render(new Alert, ['tone' => 'info'], 'div', 'A neutral, informational message.'),
        $render(new Alert, ['tone' => 'success'], 'div', 'Your changes have been saved.'),
        $render(new Alert, ['tone' => 'warning'], 'div', 'This action needs your attention.'),
        $render(new Alert, ['tone' => 'error'], 'div', 'Something went wrong.'),
    ]),
];

// ── Text ──────────────────────────────────────────────────────────────────
$previews['text'] = [
    $showcase('Variants', <<<'BLADE'
        <x-ugly-text variant="h1">Heading one</x-ugly-text>
        <x-ugly-text variant="h2">Heading two</x-ugly-text>
        <x-ugly-text variant="h3">Heading three</x-ugly-text>
        <x-ugly-text variant="body">Body copy for reading.</x-ugly-text>
        <x-ugly-text variant="caption">Caption text</x-ugly-text>
        BLADE, [
        $render(new Text, ['variant' => 'h1'], 'h1', 'Heading one'),
        $render(new Text, ['variant' => 'h2'], 'h2', 'Heading two'),
        $render(new Text, ['variant' => 'h3'], 'h3', 'Heading three'),
        $render(new Text, ['variant' => 'body'], 'p', 'Body copy for reading.'),
        $render(new Text, ['variant' => 'caption'], 'span', 'Caption text'),
    ]),
];

// ── Card ──────────────────────────────────────────────────────────────────
$cardInner = '<strong style="display:block;margin-bottom:6px;">Card title</strong><span>A surface for grouped content.</span>';
$previews['card'] = [
    $showcase('Elevations', <<<'BLADE'
        <x-ugly-card elevation="flat">…</x-ugly-card>
        <x-ugly-card elevation="raised">…</x-ugly-card>
        <x-ugly-card elevation="floating">…</x-ugly-card>
        BLADE, [
        $render(new Card, ['elevation' => 'flat'], 'div', $cardInner),
        $render(new Card, ['elevation' => 'raised'], 'div', $cardInner),
        $render(new Card, ['elevation' => 'floating'], 'div', $cardInner),
    ]),
];

// ── Input ─────────────────────────────────────────────────────────────────
$previews['input'] = [
    $showcase('Sizes', <<<'BLADE'
        <x-ugly-input size="sm" placeholder="Small" />
        <x-ugly-input size="md" placeholder="Medium" />
        <x-ugly-input size="lg" placeholder="Large" />
        BLADE, [
        $render(new Input, ['size' => 'sm'], 'input', '', ['placeholder' => 'Small']),
        $render(new Input, ['size' => 'md'], 'input', '', ['placeholder' => 'Medium']),
        $render(new Input, ['size' => 'lg'], 'input', '', ['placeholder' => 'Large']),
    ]),
];

// ── Table ─────────────────────────────────────────────────────────────────
$th = 'style="text-align:left;padding:12px 16px;background:#6d4aff;color:#fff;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;font-size:12px;"';
$td = 'style="padding:12px 16px;border-top:1.5px solid #0b1220;"';
$tableRows = "<thead><tr><th {$th}>Name</th><th {$th}>Role</th></tr></thead>"
    ."<tbody><tr><td {$td}>Ada</td><td {$td}>Engineer</td></tr>"
    ."<tr><td {$td}>Grace</td><td {$td}>Admiral</td></tr></tbody>";
$previews['table'] = [
    $showcase('Densities', <<<'BLADE'
        <x-ugly-table density="default">…</x-ugly-table>
        BLADE, [
        $render(new Table, ['density' => 'default'], 'table', $tableRows),
    ]),
];

// ── Modal (shown as its panel, inline) ─────────────────────────────────────
$modalInner = '<h2 style="margin:0 0 12px;font-size:20px;font-weight:700;">Delete this?</h2>'
    .'<p style="margin:0;">This action cannot be undone.</p>';
$previews['modal'] = [
    $showcase('Panel', <<<'BLADE'
        <x-ugly-modal id="confirm" title="Delete this?">
            This action cannot be undone.
            <x-slot:trigger>Delete…</x-slot:trigger>
        </x-ugly-modal>
        BLADE, [
        $render(new Modal, ['size' => 'md'], 'div', $modalInner),
    ]),
];

$outputDir = __DIR__.'/data';
if (! is_dir($outputDir)) {
    mkdir($outputDir, 0777, true);
}

$json = json_encode($previews, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
file_put_contents($outputDir.'/component-previews.json', $json."\n");

$count = array_sum(array_map('count', $previews));
echo "Wrote {$count} showcase(s) across ".count($previews)." component(s) to data/component-previews.json\n";
