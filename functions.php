<?php

declare(strict_types=1);

function language(): string
{
    $supported = ['uk', 'en', 'sp'];
    $lang = $_GET['lang'] ?? 'uk';

    return is_string($lang) && in_array($lang, $supported, true) ? $lang : 'en';
}

function text(string $uk, string $en, string $sp): array
{
    return ['uk' => $uk, 'en' => $en, 'sp' => $sp];
}

function languageMenu(string $lang): string
{
    $labels = [
        'uk' => ['uk' => 'Українська', 'en' => 'English', 'sp' => 'Español'],
        'en' => ['uk' => 'Українська', 'en' => 'English', 'sp' => 'Español'],
        'sp' => ['uk' => 'Ucraniano', 'en' => 'Inglés', 'sp' => 'Español'],
    ];

    $links = [];
    foreach ($labels[$lang] as $code => $label) {
        $links[] = '<a href="?lang=' . urlencode($code) . '" lang="' . $code . '">' .
            htmlspecialchars($label) . '</a>';
    }

    return '<nav class="language-menu" aria-label="Language">' . implode('', $links) . '</nav>';
}

function loadSections(): array
{
    $path = __DIR__ . '/data.json';
    $json = file_get_contents($path);
    if ($json === false) {
        throw new RuntimeException('Не вдалося прочитати файл даних.');
    }

    $sections = json_decode($json, true);
    if (!is_array($sections)) {
        throw new RuntimeException('Файл data.json містить некоректний JSON.');
    }

    return $sections;
}

function contents(): string
{
    $lang = language();
    $sections = loadSections();

    $pageTitle = text(
        'Продукція молочної фабрики',
        'Dairy factory products',
        'Productos de la fábrica láctea'
    )[$lang];
    $intro = text(
        'Ми виробляємо щоденні молочні продукти зі свіжого молока.',
        'We produce fresh dairy products from natural milk.',
        'Producemos productos lácteos frescos con leche natural.'
    )[$lang];
    $catalogTitle = text('Каталог продукції', 'Product catalog', 'Catálogo de productos')[$lang];
    $backText = text('На початок сторінки', 'Back to top', 'Volver al inicio')[$lang];
    $priceText = text('Ціна', 'Price', 'Precio')[$lang];

    $html = '<h1>' . htmlspecialchars($pageTitle) . '</h1>';
    $html .= '<p class="intro">' . htmlspecialchars($intro) . '</p>';
    $html .= '<nav class="catalog" aria-label="' . htmlspecialchars($catalogTitle) . '">';
    $html .= '<h2>' . htmlspecialchars($catalogTitle) . '</h2><ol>';

    foreach ($sections as $id => $section) {
        $html .= '<li><a href="#' . urlencode((string) $id) . '">' .
            htmlspecialchars($section['title'][$lang]) . '</a></li>';
    }
    $html .= '</ol></nav>';

    foreach ($sections as $id => $section) {
        $safeId = htmlspecialchars((string) $id);
        $html .= '<section id="' . $safeId . '">';
        $html .= '<h2>' . htmlspecialchars($section['title'][$lang]) . '</h2>';
        $html .= '<div class="product-grid">';

        foreach ($section['products'] as $product) {
            $image = htmlspecialchars($section['image']);
            $name = htmlspecialchars($product['name'][$lang]);
            $note = htmlspecialchars($product['note'][$lang]);
            $price = htmlspecialchars((string) $product['price']);

            $html .= '<article class="card">';
            $html .= '<a href="' . $image . '" target="_blank">';
            $html .= '<img src="' . $image . '" width="360" height="220" alt="' . $name . '">';
            $html .= '</a><div class="card-body">';
            $html .= '<h3>' . $name . '</h3><p>' . $note . '</p>';
            $html .= '<strong class="price">' . htmlspecialchars($priceText) . ': ' .
                $price . ' грн</strong>';
            $html .= '</div></article>';
        }

        $html .= '</div><a class="back-link" href="#top">' .
            htmlspecialchars($backText) . '</a></section>';
    }

    return $html;
}
