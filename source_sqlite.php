<?php

declare(strict_types=1);

namespace Lab8;

require_once __DIR__ . '/source_json.php';

final class SourceSqlite implements SourceInterface
{
    private \PDO $pdo;

    public function __construct(string $path)
    {
        $this->pdo = new \PDO(
            'sqlite:' . $path,
            null,
            null,
            [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            ]
        );
        $this->pdo->exec('pragma foreign_keys = on');
        $this->pdo->exec('pragma journal_mode = delete');
    }

    public function sectionKeys(): array
    {
        $rows = $this->pdo->query(
            'SELECT key FROM sections ORDER BY rowid'
        )->fetchAll();

        return array_column($rows, 'key');
    }

    public function sectionData(string $key): array
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM sections WHERE key = :key'
        );
        $statement->execute(['key' => $key]);
        $row = $statement->fetch();

        if (!is_array($row)) {
            return [];
        }

        return [
            'title' => [
                'uk' => $row['title_uk'],
                'en' => $row['title_en'],
                'sp' => $row['title_sp'],
            ],
            'image' => $row['image'],
        ];
    }

    public function productKeys(string $sectionKey): array
    {
        $statement = $this->pdo->prepare(
            'SELECT key FROM products WHERE section_key = :section_key ORDER BY rowid'
        );
        $statement->execute(['section_key' => $sectionKey]);

        return array_column($statement->fetchAll(), 'key');
    }

    public function productData(string $sectionKey, string|int $productKey): array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.*, s.image
             FROM products p
             JOIN sections s ON s.key = p.section_key
             WHERE p.section_key = :section_key AND p.key = :key'
        );
        $statement->execute([
            'section_key' => $sectionKey,
            'key' => (string) $productKey,
        ]);
        $row = $statement->fetch();

        if (!is_array($row)) {
            return [];
        }

        return [
            'name' => [
                'uk' => $row['name_uk'],
                'en' => $row['name_en'],
                'sp' => $row['name_sp'],
            ],
            'price' => (float) $row['price'],
            'note' => [
                'uk' => $row['note_uk'],
                'en' => $row['note_en'],
                'sp' => $row['note_sp'],
            ],
            'image' => $row['image'],
        ];
    }
}
