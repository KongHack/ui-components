<?php

declare(strict_types=1);

namespace GCWorld\UIComponents\Bootstrap;

use GCWorld\UIComponents\Button;
use GCWorld\UIComponents\Definition;
use GCWorld\UIComponents\Renderer;
use InvalidArgumentException;

final readonly class BootstrapRenderer implements Renderer
{
    /** @param list<string> $appSchemes Lowercase application protocols such as "foundry". */
    public function __construct(private array $appSchemes = [])
    {
        foreach ($appSchemes as $scheme) {
            if (
                !preg_match('/^[a-z][a-z0-9+.-]*$/D', $scheme)
                || in_array($scheme, ['javascript', 'data', 'vbscript', 'file', 'blob'], true)
            ) {
                throw new InvalidArgumentException('Invalid application protocol.');
            }
        }
    }

    public function button(Button $button): string
    {
        $definition = $button->definition;
        $class = 'btn btn-' . ($button->isOutline ? 'outline-' : '') . $definition->tone->value;
        if ($button->isSmall) {
            $class .= ' btn-sm';
        }
        $tag = 'button';
        $attributes = $button->isSubmit ? ' type="submit"' : ' type="button"';
        if ($button->isDisabled) {
            $attributes = ' type="button" disabled';
        } elseif ($button->href !== null) {
            $tag = 'a';
            $attributes = ' href="' . $this->safeUrl($button->href) . '"';
        }
        $name = $button->accessibleName;
        if ($button->isIconOnly) {
            $name ??= $definition->label;
        }
        if ($name !== null) {
            $attributes .= ' aria-label="' . self::escape($name) . '"';
        }
        $title = $definition->tooltip ?? ($button->isIconOnly ? $name : null);
        if ($title !== null) {
            $attributes .= ' title="' . self::escape($title) . '"';
        }

        return '<' . $tag . ' class="' . $class . '"' . $attributes . '>'
            . self::glyph($definition)
            . ($button->isIconOnly ? '' : ' ' . $this->label($definition))
            . '</' . $tag . '>';
    }

    public function icon(Definition $definition): string
    {
        return self::glyph($definition) . '<span class="visually-hidden">' . $this->label($definition) . '</span>';
    }

    public function badge(Definition $definition): string
    {
        return '<span class="badge text-bg-' . $definition->tone->value . '">'
            . self::glyph($definition) . ' ' . $this->label($definition) . '</span>';
    }

    public function label(Definition $definition): string
    {
        return self::escape($definition->label);
    }

    private static function glyph(Definition $definition): string
    {
        return '<i class="fa-solid fa-' . $definition->icon . '" aria-hidden="true"></i>';
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    private function safeUrl(string $url): string
    {
        if (
            $url === '' || preg_match('/[\x00-\x20\x7f]/', $url)
            || str_contains($url, '\\') || str_starts_with($url, '//')
        ) {
            throw new InvalidArgumentException('Expected a relative or absolute URL without whitespace.');
        }
        if (preg_match('~^[^/?#]*:~', $url)) {
            $scheme = strtolower(explode(':', $url, 2)[0]);
            if (
                !in_array($scheme, ['http', 'https', ...$this->appSchemes], true)
                || !preg_match('~^[a-z][a-z0-9+.-]*://[^/?#]~i', $url)
            ) {
                throw new InvalidArgumentException('Unsupported URL or protocol.');
            }
        }

        return self::escape($url);
    }
}
