<?php

declare(strict_types=1);

namespace Lab8;

require_once __DIR__ . '/classes.php';
require_once __DIR__ . '/source_json.php';

class Site
{
    public function __construct(private SourceInterface $source)
    {
    }

    public static function language(): string
    {
        $lang = $_GET['lang'] ?? 'uk';
        $supported = ['uk', 'en', 'sp'];
        $result = is_string($lang) && in_array($lang, $supported, true)
            ? $lang
            : ($_SESSION['lang'] ?? 'uk');

        if (!in_array($result, $supported, true)) {
            $result = 'uk';
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['lang'] = $result;
        }

        return $result;
    }

    public function title(): string
    {
        return match (self::language()) {
            'uk' => 'Молочна фабрика «Молочний край»',
            'sp' => 'Fábrica láctea «Tierras Lecheras»',
            default => 'Dairy Factory «Milky Region»',
        };
    }

    public static function languageMenu(): string
    {
        $labels = [
            'uk' => 'Українська',
            'en' => 'English',
            'sp' => 'Español',
        ];
        $html = '<nav class="language-menu" aria-label="Language">';

        foreach ($labels as $code => $label) {
            $html .= '<a href="?lang=' . urlencode($code) . '">' .
                htmlspecialchars($label) . '</a>';
        }

        return $html . '</nav>';
    }

    public static function priceWord(): string
    {
        return match (self::language()) {
            'uk' => 'Ціна',
            'sp' => 'Precio',
            default => 'Price',
        };
    }

    public static function toBegin(): string
    {
        return match (self::language()) {
            'uk' => 'На початок сторінки',
            'sp' => 'Volver al inicio',
            default => 'Back to top',
        };
    }

    public function productsTitle(): string
    {
        return match (self::language()) {
            'uk' => 'Продукція молочної фабрики',
            'sp' => 'Productos de la fábrica láctea',
            default => 'Dairy factory products',
        };
    }

    public function slogan(): string
    {
        return match (self::language()) {
            'uk' => 'Ми виробляємо щоденні молочні продукти зі свіжого молока.',
            'sp' => 'Producemos productos lácteos frescos con leche natural.',
            default => 'We produce fresh dairy products from natural milk.',
        };
    }

    public function sectionsMenu(): string
    {
        $sections = new Sections($this->source);
        $html = '<nav class="catalog"><h2>' . htmlspecialchars(
            match (self::language()) {
                'uk' => 'Каталог продукції',
                'sp' => 'Catálogo de productos',
                default => 'Product catalog',
            }
        ) . '</h2><ol>';

        while ($section = $sections->fetch()) {
            $html .= '<li><a href="#' . urlencode($section->key()) . '">' .
                htmlspecialchars($section->title()) . '</a></li>';
        }

        return $html . '</ol></nav>';
    }

    public function sections(): string
    {
        $sections = new Sections($this->source);
        $html = '';

        while ($section = $sections->fetch()) {
            $html .= $this->section($section);
        }

        return $html;
    }

    public function section(Section $section): string
    {
        $html = '<section id="' . htmlspecialchars($section->key()) . '">';
        $html .= '<h2>' . htmlspecialchars($section->title()) . '</h2>';
        $html .= '<div class="product-grid">';

        while ($product = $section->products->fetch()) {
            $html .= $this->product($product);
        }

        $html .= '</div></section>';
        $html .= '<a class="back-link" href="#top">' . htmlspecialchars(self::toBegin()) . '</a>';

        return $html;
    }

    public function product(Product $product): string
    {
        $image = htmlspecialchars($product->image());
        $name = htmlspecialchars($product->name());
        $note = htmlspecialchars($product->note());
        $price = number_format($product->price(), 0, '.', ' ');

        return '<article class="card">' .
            '<a href="' . $image . '" target="_blank">' .
            '<img src="' . $image . '" width="360" height="220" alt="' . $name . '">' .
            '</a><div class="card-body">' .
            '<h3>' . $name . '</h3><p>' . $note . '</p>' .
            '<strong class="price">' . htmlspecialchars(self::priceWord()) . ': ' .
            $price . ' грн</strong></div></article>';
    }

    public function contents(): string
    {
        return '<h1>' . htmlspecialchars($this->productsTitle()) . '</h1>' .
            '<p class="intro">' . htmlspecialchars($this->slogan()) . '</p>' .
            $this->sectionsMenu() .
            $this->sections();
    }
}
