<?php

declare(strict_types=1);

function language(): string
{
    $supported = ['uk', 'en', 'sp'];
    $lang = $_GET['lang'] ?? 'uk';

    return is_string($lang) && in_array($lang, $supported, true) ? $lang : 'en';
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
        $links[] = '<a href="?lang=' . $code . '" lang="' . $code . '">' . htmlspecialchars($label) . '</a>';
    }

    return '<nav class="language-menu" aria-label="Language">' . implode('', $links) . '</nav>';
}

function text(string $uk, string $en, string $sp): array
{
    return ['uk' => $uk, 'en' => $en, 'sp' => $sp];
}

$lang = language();

$siteTitle = text(
    'Молочна фабрика «Молочний край»',
    'Dairy Factory «Milky Region»',
    'Fábrica láctea «Tierras Lecheras»'
)[$lang];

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

$sections = [
    'yogurt' => [
        'title' => text('Полуничні йогурти', 'Strawberry yogurts', 'Yogures de fresa'),
        'image' => 'images/yogurt.svg',
        'products' => [
            [
                'name' => text('Йогурт 300 г', 'Yogurt 300 g', 'Yogur 300 g'),
                'price' => '28',
                'note' => text('Ніжний йогурт із натурального молока та полуничних шматочків.', 'Delicate yogurt with natural milk and strawberry pieces.', 'Suave yogur con leche natural y trozos de fresa.')
            ],
            [
                'name' => text('Йогурт 500 г', 'Yogurt 500 g', 'Yogur 500 g'),
                'price' => '42',
                'note' => text('Збільшена упаковка для всієї родини.', 'A larger pack for the whole family.', 'Envase grande para toda la familia.')
            ],
            [
                'name' => text('Йогурт 900 г', 'Yogurt 900 g', 'Yogur 900 g'),
                'price' => '68',
                'note' => text('Сімейний формат із соковитою полуницею.', 'Family size with juicy strawberries.', 'Formato familiar con jugosas fresas.')
            ],
            [
                'name' => text('Йогурт без цукру', 'Sugar-free yogurt', 'Yogur sin azúcar'),
                'price' => '35',
                'note' => text('Легкий йогурт без доданого цукру.', 'Light yogurt with no added sugar.', 'Yogur ligero sin azúcar añadido.')
            ],
        ],
    ],
    'cheese' => [
        'title' => text('Домашній сир', 'Homemade cheese', 'Queso casero'),
        'image' => 'images/cheese.svg',
        'products' => [
            [
                'name' => text('Сир класичний', 'Classic cheese', 'Queso clásico'),
                'price' => '55',
                'note' => text('М’який сир із природним молочним смаком.', 'Soft cheese with a natural milk flavor.', 'Queso suave con sabor natural a leche.')
            ],
            [
                'name' => text('Сир із зеленню', 'Cheese with herbs', 'Queso con hierbas'),
                'price' => '62',
                'note' => text('Сир із кропом та петрушкою.', 'Cheese with dill and parsley.', 'Queso con eneldo y perejil.')
            ],
            [
                'name' => text('Сир 5% жирності', '5% fat cheese', 'Queso con 5% de grasa'),
                'price' => '58',
                'note' => text('Легкий сир із високим вмістом білка.', 'Light cheese with a high protein content.', 'Queso ligero con alto contenido de proteína.')
            ],
            [
                'name' => text('Сир у брикеті', 'Cheese brick', 'Queso en bloque'),
                'price' => '64',
                'note' => text('Щільний сир для сніданку та бутербродів.', 'Firm cheese for breakfast and sandwiches.', 'Queso firme para el desayuno y los bocadillos.')
            ],
        ],
    ],
    'kefir' => [
        'title' => text('Кефір та молочні напої', 'Kefir and dairy drinks', 'Kéfir y bebidas lácteas'),
        'image' => 'images/kefir.svg',
        'products' => [
            [
                'name' => text('Кефір 1% 500 г', '1% kefir 500 g', 'Kéfir 1% 500 g'),
                'price' => '24',
                'note' => text('Легкий кефір із живими культурами.', 'Light kefir with live cultures.', 'Kéfir ligero con cultivos vivos.')
            ],
            [
                'name' => text('Кефір 2.5% 500 г', '2.5% kefir 500 g', 'Kéfir 2.5% 500 g'),
                'price' => '26',
                'note' => text('Насиченіший смак для напоїв і млинців.', 'A richer taste for drinks and pancakes.', 'Sabor más intenso para bebidas y panqueques.')
            ],
            [
                'name' => text('Кефір 1% 900 г', '1% kefir 900 g', 'Kéfir 1% 900 g'),
                'price' => '38',
                'note' => text('Сімейний формат із нежирним складом.', 'Family-size pack with a low-fat formula.', 'Formato familiar con fórmula baja en grasa.')
            ],
            [
                'name' => text('Кефір із корицею', 'Cinnamon kefir', 'Kéfir con canela'),
                'price' => '31',
                'note' => text('Ароматний кефір із натуральною корицею.', 'Aromatic kefir with natural cinnamon.', 'Kéfir aromático con canela natural.')
            ],
        ],
    ],
];
?>
<!doctype html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($siteTitle) ?></title>
    <style>
        :root {
            --blue: #1d5b73;
            --blue-dark: #123e50;
            --cream: #fffaf0;
            --ink: #263238;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            min-width: 280px;
            color: var(--ink);
            background: linear-gradient(145deg, #eff8f7 0%, var(--cream) 55%, #fff 100%);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.6;
        }
        .page { width: min(1120px, calc(100% - 32px)); margin: 0 auto; }
        header {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 1px solid rgba(29, 91, 115, 0.18);
        }
        .brand { color: var(--blue-dark); font-size: 22px; font-weight: 800; }
        .language-menu { display: flex; gap: 8px; }
        .language-menu a {
            color: var(--blue);
            padding: 6px 10px;
            border: 1px solid rgba(29, 91, 115, 0.2);
            border-radius: 999px;
            font-weight: 700;
            text-decoration: none;
        }
        main { padding: 44px 0 30px; }
        h1, h2, h3 {
            color: var(--blue-dark);
            font-family: Georgia, "Times New Roman", serif;
            line-height: 1.15;
        }
        h1 { margin: 0 0 12px; font-size: clamp(38px, 7vw, 68px); }
        h2 { margin: 0 0 22px; font-size: clamp(27px, 4vw, 38px); }
        h3 { margin: 0 0 10px; font-size: 22px; }
        .intro { max-width: 760px; margin: 0 0 28px; color: #5a6a70; font-size: 18px; }
        nav.catalog {
            margin: 26px 0 44px;
            padding: 22px 26px;
            border: 1px solid rgba(29, 91, 115, 0.12);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.82);
        }
        nav.catalog a, .back-link { color: var(--blue); font-weight: 700; }
        section {
            padding: 42px 0;
            border-top: 1px solid rgba(29, 91, 115, 0.12);
            scroll-margin-top: 20px;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .card {
            overflow: hidden;
            border: 1px solid rgba(29, 91, 115, 0.12);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.88);
            box-shadow: 0 14px 34px rgba(18, 62, 80, 0.08);
        }
        .card a { display: block; background: #eef7f6; }
        .card img {
            width: 100%;
            height: 220px;
            display: block;
            object-fit: contain;
        }
        .card-body { padding: 20px; }
        .card p { min-height: 78px; margin: 0 0 16px; color: #5a6a70; }
        .price { color: var(--blue); font-size: 24px; font-weight: 800; }
        .back-link { display: inline-block; margin-top: 24px; }
        footer {
            min-height: 84px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-top: 1px solid rgba(29, 91, 115, 0.16);
            color: #6b7c81;
            font-size: 14px;
        }
        @media (max-width: 900px) { .product-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 560px) {
            .page { width: min(100% - 24px, 1120px); }
            header { min-height: 68px; align-items: flex-start; padding: 12px 0; }
            .language-menu { flex-wrap: wrap; justify-content: flex-end; }
            main { padding-top: 32px; }
            .product-grid { grid-template-columns: 1fr; }
            .card p { min-height: 0; }
            footer { padding: 20px 0; align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="page">
    <header id="top">
        <div class="brand"><?= htmlspecialchars($siteTitle) ?></div>
        <?= languageMenu($lang) ?>
    </header>

    <main>
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
        <p class="intro"><?= htmlspecialchars($intro) ?></p>

        <nav class="catalog" aria-label="<?= htmlspecialchars($catalogTitle) ?>">
            <h2><?= htmlspecialchars($catalogTitle) ?></h2>
            <ol>
                <?php foreach ($sections as $id => $section): ?>
                    <li>
                        <a href="#<?= htmlspecialchars($id) ?>">
                            <?= htmlspecialchars($section['title'][$lang]) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>

        <?php foreach ($sections as $id => $section): ?>
            <section id="<?= htmlspecialchars($id) ?>">
                <h2><?= htmlspecialchars($section['title'][$lang]) ?></h2>
                <div class="product-grid">
                    <?php foreach ($section['products'] as $product): ?>
                        <article class="card">
                            <a href="<?= htmlspecialchars($section['image']) ?>" target="_blank">
                                <img
                                    src="<?= htmlspecialchars($section['image']) ?>"
                                    width="360"
                                    height="220"
                                    alt="<?= htmlspecialchars($product['name'][$lang]) ?>"
                                >
                            </a>
                            <div class="card-body">
                                <h3><?= htmlspecialchars($product['name'][$lang]) ?></h3>
                                <p><?= htmlspecialchars($product['note'][$lang]) ?></p>
                                <strong class="price">
                                    <?= htmlspecialchars($priceText) ?>:
                                    <?= htmlspecialchars($product['price']) ?> грн
                                </strong>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <a class="back-link" href="#top"><?= htmlspecialchars($backText) ?></a>
            </section>
        <?php endforeach; ?>
    </main>

    <footer>
        <span><?= htmlspecialchars($siteTitle) ?></span>
        <span><?= htmlspecialchars(text('Свіжість · Якість · Натуральність', 'Freshness · Quality · Naturalness', 'Frescura · Calidad · Naturalidad')[$lang]) ?></span>
    </footer>
</div>
</body>
</html>
