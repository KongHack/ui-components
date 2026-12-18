<?php

declare(strict_types=1);

namespace GCWorld\UIComponents;

use InvalidArgumentException;
use OutOfBoundsException;
use UnexpectedValueException;

final class Registry
{
    /** @var array<string, Definition> */
    private array $definitions = [];

    public static function standard(): self
    {
        $registry = new self();
        foreach (Action::cases() as $action) {
            $registry->register($action->value, $action->definition());
        }

        return $registry;
    }

    public function register(string $key, Definition $definition): self
    {
        if (!preg_match('/^[a-z][a-z0-9_.-]*$/D', $key)) {
            throw new InvalidArgumentException("Invalid component key '$key'.");
        }
        if (isset($this->definitions[$key])) {
            throw new InvalidArgumentException("Component '$key' already exists. Use override() to replace it.");
        }
        $this->definitions[$key] = $definition;

        return $this;
    }

    public function override(Action|string $key, Definition $definition): self
    {
        $this->get($key);
        $this->definitions[$key instanceof Action ? $key->value : $key] = $definition;

        return $this;
    }

    public function get(Action|string $key): Definition
    {
        $name = $key instanceof Action ? $key->value : $key;

        return $this->definitions[$name] ?? throw new OutOfBoundsException("Unknown component '$name'.");
    }

    /** Produce a deterministic, non-executable deployment artifact. */
    public function compile(): string
    {
        $definitions = $this->definitions;
        ksort($definitions);

        return json_encode(['version' => 1, 'definitions' => $definitions], JSON_THROW_ON_ERROR);
    }

    public static function fromCompiled(string $json): self
    {
        $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        if (($data['version'] ?? null) !== 1 || !is_array($data['definitions'] ?? null)) {
            throw new UnexpectedValueException('Invalid or unsupported component registry.');
        }
        $registry = new self();
        foreach ($data['definitions'] as $key => $row) {
            if (
                !is_string($key) || !is_string($row['label'] ?? null) || !is_string($row['icon'] ?? null)
                || !is_string($row['tone'] ?? null) || (isset($row['tooltip']) && !is_string($row['tooltip']))
            ) {
                throw new UnexpectedValueException('Malformed component definition.');
            }
            $registry->register($key, new Definition(
                $row['label'],
                $row['icon'],
                Tone::from($row['tone']),
                $row['tooltip'] ?? null,
            ));
        }

        return $registry;
    }
}
