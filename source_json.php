<?php

declare(strict_types=1);

namespace Lab8;

interface SourceInterface
{
    public function sectionKeys(): array;
    public function sectionData(string $key): array;
    public function productKeys(string $sectionKey): array;
    public function productData(string $sectionKey, string|int $productKey): array;
}

final class SourceJson implements SourceInterface
{
    private array $sections;

    public function __construct(string $path)
    {
        $json = file_get_contents($path);
        if ($json === false) {
            throw new \RuntimeException('Не вдалося прочитати файл даних.');
        }

        $sections = json_decode($json, true);
        if (!is_array($sections)) {
            throw new \RuntimeException('Файл даних містить некоректний JSON.');
        }

        $this->sections = $sections;
    }

    public function sectionKeys(): array
    {
        return array_keys($this->sections);
    }

    public function sectionData(string $key): array
    {
        return $this->sections[$key] ?? [];
    }

    public function productKeys(string $sectionKey): array
    {
        return array_keys($this->sections[$sectionKey]['products'] ?? []);
    }

    public function productData(string $sectionKey, string|int $productKey): array
    {
        $product = $this->sections[$sectionKey]['products'][$productKey] ?? [];
        $product['image'] = $this->sections[$sectionKey]['image'] ?? '';

        return $product;
    }
}
