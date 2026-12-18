<?php

declare(strict_types=1);

namespace GCWorld\UIComponents;

interface Renderer
{
    public function button(Button $button): string;

    public function icon(Definition $definition): string;

    public function badge(Definition $definition): string;

    public function label(Definition $definition): string;
}
