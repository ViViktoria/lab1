<?php

declare(strict_types=1);

namespace Lab8;

abstract class Collection
{
    protected array $items;
    protected bool $begin = true;

    public function __construct(array $items)
    {
        $this->items = $items;
    }

    public function reset(): void
    {
        $this->begin = true;
        reset($this->items);
    }

    protected function nextItem(): false|array
    {
        if ($this->begin) {
            reset($this->items);
        } else {
            next($this->items);
        }

        $this->begin = false;
        $key = key($this->items);
        if ($key === null) {
            return false;
        }

        return ['key' => $key, 'value' => current($this->items)];
    }
}

final class Product
{
    public function __construct(
        private SourceInterface $source,
        private string $sectionKey,
        private int|string $key
    ) {
    }

    public function key(): string
    {
        return $this->sectionKey . '/' . $this->key;
    }

    public function name(): string
    {
        $data = $this->source->productData($this->sectionKey, $this->key);
        $name = $data['name'] ?? [];

        return $name[Site::language()] ?? $name['en'] ?? '';
    }

    public function image(): string
    {
        $data = $this->source->productData($this->sectionKey, $this->key);

        return $data['image'] ?? '';
    }

    public function price(): float
    {
        $data = $this->source->productData($this->sectionKey, $this->key);

        return (float) ($data['price'] ?? 0);
    }

    public function note(): string
    {
        $data = $this->source->productData($this->sectionKey, $this->key);
        $note = $data['note'] ?? [];

        return $note[Site::language()] ?? $note['en'] ?? '';
    }
}

final class Products extends Collection
{
    public function __construct(
        private SourceInterface $source,
        private string $sectionKey
    ) {
        parent::__construct($source->productKeys($sectionKey));
    }

    public function fetch(): Product|false
    {
        $item = $this->nextItem();
        if ($item === false) {
            return false;
        }

        return new Product($this->source, $this->sectionKey, $item['key']);
    }
}

final class Section
{
    public readonly Products $products;
    private array $data;

    public function __construct(
        private SourceInterface $source,
        private string $key
    ) {
        $this->data = $source->sectionData($key);
        $this->products = new Products($source, $key);
    }

    public function key(): string
    {
        return $this->key;
    }

    public function title(): string
    {
        $title = $this->data['title'] ?? [];

        return $title[Site::language()] ?? $title['en'] ?? '';
    }
}

final class Sections extends Collection
{
    public function __construct(private SourceInterface $source)
    {
        parent::__construct($source->sectionKeys());
    }

    public function fetch(): Section|false
    {
        $item = $this->nextItem();
        if ($item === false) {
            return false;
        }

        return new Section($this->source, (string) $item['value']);
    }

    public function product(string $sectionKey, string|int $productKey): Product|false
    {
        $keys = $this->source->productKeys($sectionKey);
        if (!in_array((string) $productKey, array_map('strval', $keys), true)) {
            return false;
        }

        return new Product($this->source, $sectionKey, $productKey);
    }
}
