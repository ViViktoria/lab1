<?php

declare(strict_types=1);

namespace Lab8;

require_once __DIR__ . '/site.php';

final class SiteWithBasket extends Site
{
    public function __construct(private SourceInterface $sourceObject)
    {
        parent::__construct($sourceObject);

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION['visits'] = (int) ($_SESSION['visits'] ?? 0) + 1;
        $_SESSION['session_started'] = (int) ($_SESSION['session_started'] ?? time());

        $language = $_GET['lang'] ?? null;
        if (is_string($language) && in_array($language, ['uk', 'en', 'sp'], true)) {
            $_SESSION['lang'] = $language;
        }

        if ($this->param('object') === 'basket') {
            if ($this->param('action') === 'push') {
                $this->pushBasket();
            } elseif ($this->param('action') === 'pop') {
                $this->popBasket();
            }

            if (in_array($this->param('action'), ['push', 'pop'], true)) {
                header('Location: ?object=basket&lang=' . urlencode(self::language()));
                exit;
            }
        }

        $key = $this->param('view');
        if ($key !== '') {
            $this->rememberViewed($key);
        }
    }

    public function param(string $name): string
    {
        $value = $_REQUEST[$name] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    private function pushBasket(): void
    {
        $key = $this->param('key');
        $quantity = filter_var($this->param('quantity'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 99],
        ]);

        if ($key === '' || $quantity === false) {
            return;
        }

        $_SESSION['basket'] = is_array($_SESSION['basket'] ?? null) ? $_SESSION['basket'] : [];
        $_SESSION['basket'][$key] = (int) ($_SESSION['basket'][$key] ?? 0) + (int) $quantity;
    }

    private function popBasket(): void
    {
        $key = $this->param('key');
        if ($key === '' || !isset($_SESSION['basket'][$key])) {
            return;
        }

        unset($_SESSION['basket'][$key]);
        if ($_SESSION['basket'] === []) {
            unset($_SESSION['basket']);
        }
    }

    private function rememberViewed(string $key): void
    {
        if (!str_contains($key, '/')) {
            return;
        }

        $_SESSION['viewed'] = is_array($_SESSION['viewed'] ?? null) ? $_SESSION['viewed'] : [];
        $_SESSION['viewed'] = array_values(array_diff($_SESSION['viewed'], [$key]));
        array_unshift($_SESSION['viewed'], $key);
        $_SESSION['viewed'] = array_slice($_SESSION['viewed'], 0, 5);
    }

    public function product(Product $product): string
    {
        $key = htmlspecialchars($product->key());
        $html = parent::product($product);

        $html .= '<form class="basket-form" method="get">';
        $html .= '<input type="hidden" name="object" value="basket">';
        $html .= '<input type="hidden" name="action" value="push">';
        $html .= '<input type="hidden" name="key" value="' . $key . '">';
        $html .= '<input type="hidden" name="lang" value="' . htmlspecialchars(self::language()) . '">';
        $html .= '<input type="number" name="quantity" value="1" min="1" max="99" aria-label="Quantity">';
        $html .= '<button type="submit">Кошик</button>';
        $html .= '</form>';

        return $html;
    }

    private function basket(): string
    {
        $basketTitle = match (self::language()) {
            'uk' => 'Кошик замовлення',
            'sp' => 'Cesta de pedidos',
            default => 'Shopping basket',
        };
        $empty = match (self::language()) {
            'uk' => 'Кошик порожній',
            'sp' => 'La cesta está vacía',
            default => 'The basket is empty',
        };

        $html = '<h1>' . htmlspecialchars($basketTitle) . '</h1>';
        $basket = is_array($_SESSION['basket'] ?? null) ? $_SESSION['basket'] : [];
        $sections = new Sections($this->sourceObject);
        $total = 0.0;

        if ($basket === []) {
            return $html . '<p class="intro">' . htmlspecialchars($empty) . '</p>';
        }

        foreach ($basket as $key => $quantity) {
            [$sectionKey, $productKey] = explode('/', (string) $key, 2);
            $product = $sections->product($sectionKey, $productKey);
            if ($product === false) {
                continue;
            }

            $cost = (int) $quantity * $product->price();
            $total += $cost;
            $html .= '<article class="basket-item">';
            $html .= '<img src="' . htmlspecialchars($product->image()) . '" alt="' .
                htmlspecialchars($product->name()) . '">';
            $html .= '<div><h3>' . htmlspecialchars($product->name()) . '</h3>';
            $html .= '<p>' . (int) $quantity . ' × ' . number_format($product->price(), 0) .
                ' грн = <strong>' . number_format($cost, 0) . ' грн</strong></p></div>';
            $html .= '<a class="remove-link" href="?object=basket&amp;action=pop&amp;key=' .
                urlencode((string) $key) . '&amp;lang=' . urlencode(self::language()) .
                '">Видалити</a></article>';
        }

        $html .= '<p class="basket-total"><strong>' .
            number_format($total, 0, '.', ' ') . ' грн</strong></p>';

        return $html;
    }

    private function sessionInfo(): string
    {
        $minutes = (int) floor((time() - (int) $_SESSION['session_started']) / 60);
        $visits = (int) ($_SESSION['visits'] ?? 1);

        $labels = match (self::language()) {
            'uk' => ['visits' => 'Звернення до сайту', 'time' => 'Час відвідування'],
            'sp' => ['visits' => 'Visitas al sitio', 'time' => 'Tiempo de visita'],
            default => ['visits' => 'Site visits', 'time' => 'Visit time'],
        };

        return '<div class="session-info"><span>' . htmlspecialchars($labels['visits']) .
            ': <strong>' . $visits . '</strong></span><span>' .
            htmlspecialchars($labels['time']) . ': <strong>' . $minutes . ' хв</strong></span></div>';
    }

    public function contents(): string
    {
        $object = $this->param('object');

        $html = '<p class="intro">' . htmlspecialchars($this->slogan()) . '</p>';
        $html .= $this->sessionInfo();

        if ($object !== 'basket') {
            $html .= '<p><a class="basket-link" href="?object=basket&amp;lang=' .
                urlencode(self::language()) . '">Кошик (' .
                count(is_array($_SESSION['basket'] ?? null) ? $_SESSION['basket'] : []) .
                ')</a></p>';
        } else {
            $html .= '<p><a class="basket-link" href="?lang=' .
                urlencode(self::language()) . '">← Каталог</a></p>';
        }

        $html .= '<h1>' . htmlspecialchars($this->productsTitle()) . '</h1>';

        if ($object === 'basket') {
            return $html . $this->basket();
        }

        return $html . $this->sectionsMenu() . $this->sections();
    }
}
