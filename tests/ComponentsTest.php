<?php

declare(strict_types=1);

namespace GCWorld\UIComponents\Tests;

use GCWorld\UIComponents\Action;
use GCWorld\UIComponents\Bootstrap\BootstrapRenderer;
use GCWorld\UIComponents\Definition;
use GCWorld\UIComponents\Registry;
use GCWorld\UIComponents\Tone;
use GCWorld\UIComponents\Twig\UIExtension;
use GCWorld\UIComponents\UI;
use InvalidArgumentException;
use OutOfBoundsException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use UnexpectedValueException;

final class ComponentsTest extends TestCase
{
    public function testEveryStandardActionRendersInAllForms(): void
    {
        $ui = new UI(Registry::standard());
        foreach (Action::cases() as $action) {
            $label = $ui->label($action);
            self::assertNotEmpty($label);
            self::assertStringContainsString($label, $ui->button($action)->render());
            self::assertStringContainsString($label, $ui->icon($action));
            self::assertStringContainsString($label, $ui->badge($action->value));
        }
    }

    public function testExplicitOverridesAndCustomDefinitionsSurviveCompilation(): void
    {
        $registry = Registry::standard()
            ->override(Action::Edit, new Definition('Revise', 'pencil', Tone::Info))
            ->register('foundry.open', new Definition('Open in Foundry', 'hammer', Tone::Success, 'Windows'));
        $compiled = $registry->compile();
        $loaded = Registry::fromCompiled($compiled);
        self::assertSame($compiled, $loaded->compile());
        $ui = new UI($loaded, new BootstrapRenderer(['foundry']));
        self::assertSame('Revise', $ui->label('edit'));
        self::assertSame('Edit', Registry::standard()->get('edit')->label);
        $link = $ui->button('foundry.open')->url('foundry://hack/42')->small()->render();
        self::assertStringContainsString('href="foundry://hack/42"', $link);
        self::assertStringContainsString('btn-success btn-sm', $link);
        self::assertStringContainsString('title="Windows"', $link);
    }

    public function testBuilderDoesNotChangeEarlierButtons(): void
    {
        $button = (new UI(Registry::standard()))->button('save');
        $link = $button->url('/save')->outline()->iconOnly();
        self::assertStringContainsString('type="button"', (string) $button);
        self::assertStringContainsString('type="submit"', (string) $button->submit());
        self::assertStringContainsString('aria-label="Save"', (string) $link);
        self::assertStringContainsString('btn-outline-success', (string) $link);
        self::assertStringContainsString(' disabled', (string) $link->disabled());
        self::assertStringNotContainsString('href=', (string) $link->disabled());
        self::assertStringNotContainsString('href=', (string) $link->submit());
        self::assertStringContainsString('href="/save"', (string) $link);
    }

    public function testHtmlEscapingAndTwigParity(): void
    {
        $ui = new UI(Registry::standard()->register(
            'example',
            new Definition('<Test> & "label"', 'link', tooltip: '"<test>'),
        ));
        $template = <<<'TWIG'
        {{ ui_button('example', url, small: true, accessible_name: name) }}
        {{ ui_icon('example') }}
        {{ ui_badge('example') }}
        {{ ui_label('example') }}
        {{ ui_button('save', submit: true) }}
        TWIG;
        $twig = new Environment(new ArrayLoader(['test' => $template]), ['autoescape' => 'html']);
        $twig->addExtension(new UIExtension($ui));
        $name = 'Read "details"';
        $url = '/page?a=1&b="test"';
        $html = $twig->render('test', compact('name', 'url'));
        self::assertSame(implode("\n", [
            $ui->button('example')->url($url)->small()->accessibleName($name)->render(),
            $ui->icon('example'),
            $ui->badge('example'),
            $ui->label('example'),
            $ui->button('save')->submit()->render(),
        ]), $html);
        self::assertStringContainsString('&lt;Test&gt; &amp; &quot;label&quot;', $html);
        self::assertStringContainsString('href="/page?a=1&amp;b=&quot;test&quot;"', $html);
        self::assertStringContainsString('title="&quot;&lt;test&gt;"', $html);
        self::assertStringContainsString('aria-label="Read &quot;details&quot;"', $html);
        self::assertStringNotContainsString('<Test>', $html);
    }

    /** @return iterable<array{string}> */
    public static function unsafeUrls(): iterable
    {
        $urls = [
            '', 'javascript:alert(1)', "java\nscript:alert(1)", 'data:text/html,x', '//host', '\\host',
            'foundry://game/42', 'https:///bad', ' https://host',
        ];
        foreach ($urls as $url) {
            yield [$url];
        }
    }

    #[DataProvider('unsafeUrls')]
    public function testRejectsUnsafeUrls(string $url): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new UI(Registry::standard()))->button('view')->url($url)->render();
    }

    public function testRejectsUnknownNames(): void
    {
        $this->expectException(OutOfBoundsException::class);
        Registry::standard()->get('typo');
    }

    public function testDuplicateRequiresExplicitOverride(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Registry::standard()->register('edit', new Definition('Other', 'pen'));
    }

    public function testRejectsMarkupInIconName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Definition('Edit', 'pen" onload="bad');
    }

    public function testRejectsUnknownRegistryVersions(): void
    {
        $this->expectException(UnexpectedValueException::class);
        Registry::fromCompiled('{"version":42,"definitions":[]}');
    }
}
