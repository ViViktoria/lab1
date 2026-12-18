<?php

declare(strict_types=1);

$database = __DIR__ . '/data.db';
$jsonPath = __DIR__ . '/data.json';

if (file_exists($database)) {
    unlink($database);
}

$pdo = new PDO(
    'sqlite:' . $database,
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
$pdo->exec('pragma journal_mode = delete');
$pdo->exec('pragma foreign_keys = on');

$pdo->exec(<<<SQL
CREATE TABLE sections (
    key TEXT NOT NULL PRIMARY KEY,
    title_uk TEXT NOT NULL,
    title_en TEXT NOT NULL,
    title_sp TEXT NOT NULL,
    image TEXT NOT NULL
);

CREATE TABLE products (
    key TEXT NOT NULL,
    section_key TEXT NOT NULL,
    name_uk TEXT NOT NULL,
    name_en TEXT NOT NULL,
    name_sp TEXT NOT NULL,
    price REAL NOT NULL,
    note_uk TEXT NOT NULL,
    note_en TEXT NOT NULL,
    note_sp TEXT NOT NULL,
    PRIMARY KEY (section_key, key),
    FOREIGN KEY (section_key) REFERENCES sections(key)
);
SQL);

$sections = json_decode(file_get_contents($jsonPath), true, 512, JSON_THROW_ON_ERROR);
$sectionStatement = $pdo->prepare(
    'INSERT INTO sections
     (key, title_uk, title_en, title_sp, image)
     VALUES (:key, :title_uk, :title_en, :title_sp, :image)'
);
$productStatement = $pdo->prepare(
    'INSERT INTO products
     (key, section_key, name_uk, name_en, name_sp, price, note_uk, note_en, note_sp)
     VALUES
     (:key, :section_key, :name_uk, :name_en, :name_sp, :price,
      :note_uk, :note_en, :note_sp)'
);

foreach ($sections as $sectionKey => $section) {
    $sectionStatement->execute([
        'key' => $sectionKey,
        'title_uk' => $section['title']['uk'],
        'title_en' => $section['title']['en'],
        'title_sp' => $section['title']['sp'],
        'image' => $section['image'],
    ]);

    foreach ($section['products'] as $productKey => $product) {
        $productStatement->execute([
            'key' => (string) $productKey,
            'section_key' => $sectionKey,
            'name_uk' => $product['name']['uk'],
            'name_en' => $product['name']['en'],
            'name_sp' => $product['name']['sp'],
            'price' => (float) $product['price'],
            'note_uk' => $product['note']['uk'],
            'note_en' => $product['note']['en'],
            'note_sp' => $product['note']['sp'],
        ]);
    }
}

echo "Створено базу даних: {$database}\n";
