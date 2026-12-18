<?php

declare(strict_types=1);

namespace GCWorld\UIComponents\Twig;

use GCWorld\UIComponents\Action;
use GCWorld\UIComponents\UI;
use InvalidArgumentException;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class UIExtension extends AbstractExtension
{
    public function __construct(private readonly UI $ui)
    {
    }

    /** @return list<TwigFunction> */
    public function getFunctions(): array
    {
        $html = ['is_safe' => ['html']];

        return [
            new TwigFunction('ui_button', $this->button(...), $html),
            new TwigFunction('ui_badge', $this->ui->badge(...), $html),
            new TwigFunction('ui_icon', $this->ui->icon(...), $html),
            new TwigFunction('ui_label', $this->ui->label(...), $html),
        ];
    }

    public function button(
        Action|string $key,
        ?string $url = null,
        bool $submit = false,
        bool $small = false,
        bool $outline = false,
        bool $iconOnly = false,
        bool $disabled = false,
        ?string $accessibleName = null,
    ): string {
        if ($url !== null && $submit) {
            throw new InvalidArgumentException('A submit button cannot have a URL.');
        }
        $button = $this->ui->button($key);
        if ($url !== null) {
            $button = $button->url($url);
        }
        if ($submit) {
            $button = $button->submit();
        }
        if ($small) {
            $button = $button->small();
        }
        if ($outline) {
            $button = $button->outline();
        }
        if ($iconOnly) {
            $button = $button->iconOnly();
        }
        if ($disabled) {
            $button = $button->disabled();
        }
        if ($accessibleName !== null) {
            $button = $button->accessibleName($accessibleName);
        }

        return $button->render();
    }
}
