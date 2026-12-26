<?php

namespace Weblegko\UI\Tests\Support;

use Illuminate\Support\Arr;

/**
 * Минимальный репозиторий конфигурации для тестов без illuminate/config.
 */
final class ConfigRepository implements \ArrayAccess
{
    /** @param array<string, mixed> $items */
    public function __construct(private array $items = [])
    {
    }

    public function get(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->items;
        }

        return Arr::get($this->items, $key, $default);
    }

    /** @param string|array<string, mixed> $key */
    public function set(string|array $key, mixed $value = null): void
    {
        if (is_array($key)) {
            foreach ($key as $name => $item) {
                $this->set($name, $item);
            }

            return;
        }

        Arr::set($this->items, $key, $value);
    }

    public function has(string $key): bool
    {
        return Arr::has($this->items, $key);
    }

    /** @return array<string, mixed> */
    public function all(): array
    {
        return $this->items;
    }

    public function offsetExists(mixed $offset): bool
    {
        return $this->has((string) $offset);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->get((string) $offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->set((string) $offset, $value);
    }

    public function offsetUnset(mixed $offset): void
    {
        Arr::forget($this->items, (string) $offset);
    }
}
