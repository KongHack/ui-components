<?php

declare(strict_types=1);

namespace GCWorld\UIComponents;

use InvalidArgumentException;
use Stringable;

final class Button implements Stringable
{
    public private(set) ?string $href = null;
    public private(set) bool $isSubmit = false;
    public private(set) bool $isOutline = false;
    public private(set) bool $isSmall = false;
    public private(set) bool $isIconOnly = false;
    public private(set) bool $isDisabled = false;
    public private(set) ?string $accessibleName = null;

    public function __construct(public readonly Definition $definition, private readonly Renderer $renderer)
    {
    }

    public function url(string $url): self
    {
        $copy = clone $this;
        $copy->href = $url;
        $copy->isSubmit = false;

        return $copy;
    }

    public function submit(): self
    {
        $copy = clone $this;
        $copy->href = null;
        $copy->isSubmit = true;

        return $copy;
    }

    public function small(): self
    {
        $copy = clone $this;
        $copy->isSmall = true;

        return $copy;
    }

    public function outline(): self
    {
        $copy = clone $this;
        $copy->isOutline = true;

        return $copy;
    }

    public function disabled(): self
    {
        $copy = clone $this;
        $copy->isDisabled = true;

        return $copy;
    }

    public function iconOnly(): self
    {
        $copy = clone $this;
        $copy->isIconOnly = true;

        return $copy;
    }

    public function accessibleName(string $name): self
    {
        if (trim($name) === '') {
            throw new InvalidArgumentException('An accessible name cannot be blank.');
        }
        $copy = clone $this;
        $copy->accessibleName = $name;

        return $copy;
    }

    public function render(): string
    {
        return $this->renderer->button($this);
    }

    public function __toString(): string
    {
        return $this->render();
    }
}
