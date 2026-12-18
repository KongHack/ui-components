<?php

declare(strict_types=1);

namespace GCWorld\UIComponents;

use InvalidArgumentException;

final readonly class Definition
{
    public function __construct(
        public string $label,
        public string $icon,
        public Tone $tone = Tone::Primary,
        public ?string $tooltip = null,
    ) {
        if (trim($label) === '' || !preg_match('/^[a-z0-9][a-z0-9-]*$/D', $icon)) {
            throw new InvalidArgumentException('Supply a nonempty label and a single icon name.');
        }
    }
}
