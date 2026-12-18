<?php

declare(strict_types=1);

namespace GCWorld\UIComponents;

use GCWorld\UIComponents\Bootstrap\BootstrapRenderer;

final readonly class UI
{
    public function __construct(
        private Registry $registry,
        private Renderer $renderer = new BootstrapRenderer(),
    ) {
    }

    public function button(Action|string $key): Button
    {
        return new Button($this->registry->get($key), $this->renderer);
    }

    public function icon(Action|string $key): string
    {
        return $this->renderer->icon($this->registry->get($key));
    }

    public function badge(Action|string $key): string
    {
        return $this->renderer->badge($this->registry->get($key));
    }

    public function label(Action|string $key): string
    {
        return $this->renderer->label($this->registry->get($key));
    }
}
