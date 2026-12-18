# GCWorld UI Components

Define an action once and use its label, icon and color in PHP and Twig.
The default renderer targets Bootstrap 5 and Font Awesome 6 Solid. The host
application supplies those assets, route URLs, permissions and form handling.

### Version
1.0.0

[Release notes](CHANGELOG.md) · [GitHub release](https://github.com/KongHack/ui-components/releases/tag/1.0.0)

## Install

The core requires PHP 8.4 or later and has no runtime Composer dependencies.

If your Composer repository already lists `gcworld/ui-components`, run
`composer require "gcworld/ui-components:^1.0"`.

To install directly from the public GitHub repository, run these commands
from your application's root directory.

```sh
composer config repositories.ui-components vcs https://github.com/KongHack/ui-components
composer require "gcworld/ui-components:^1.0"
```

Use `gcworld/ui-components:1.0.0` to pin this release. For Twig support, also
install `twig/twig:^3.19`. Load Bootstrap 5 and Font Awesome 6 Solid in your
application when using the default renderer.

## Try it locally

From this checkout, use Docker Compose to run the checks and print the Foundry
example as a viewer or manager.

```sh
./dc run --rm php composer install
./dc run --rm php composer check
./dc run --rm php php examples/foundry.php
./dc run --rm php php examples/foundry.php --manage
```

## PHP

Use the Composer autoloader and supply the edit URL, title and hack ID from
your application. The Foundry definitions below are application examples.

```php
use GCWorld\UIComponents\Action;
use GCWorld\UIComponents\Bootstrap\BootstrapRenderer;
use GCWorld\UIComponents\Definition;
use GCWorld\UIComponents\Registry;
use GCWorld\UIComponents\Tone;
use GCWorld\UIComponents\UI;

$registry = Registry::standard()
    ->register('foundry.open', new Definition('Open in Foundry', 'hammer', Tone::Success))
    ->register('foundry.reviewed', new Definition('Foundry reviewed', 'circle-check', Tone::Success))
    ->override(Action::Edit, new Definition('Edit details', 'pen-to-square'));

$ui = new UI($registry, new BootstrapRenderer(['foundry']));
$edit = $ui->button(Action::Edit)->url($editUrl)->small();
$compact = $edit->iconOnly()->accessibleName('Edit details for ' . $title);

$html = $ui->button('foundry.open')->url('foundry://hack/' . $hackId)->render();
$save = $ui->button(Action::Save)->submit()->render();
$badge = $ui->badge('foundry.reviewed');
$icon = $ui->icon('edit');
$label = $ui->label('edit');
```

Use [Action](src/Action.php) for the built-in keys. Custom keys start with
a lowercase letter and may contain lowercase letters, digits, dots, underscores
and hyphens. Use a bare icon name such as `pen`. Duplicate registrations and
unknown lookups throw exceptions. Each application owns its registry.

Buttons are immutable and stringable. A plain button uses `type="button"`.
Use `url()` for navigation or `submit()` for a form. The most recent of these
two calls selects the behavior. Use `small()`, `outline()`, `disabled()` and
`iconOnly()` to change presentation. Disabled links render as disabled buttons
without a destination. Icon-only buttons retain an accessible name.

The renderer accepts relative URLs, HTTP and HTTPS. Explicitly opt in to trusted
desktop schemes. Generate destinations with your router and validate any external
hosts your application accepts. Always enforce permissions and CSRF checks on
the server.

## Twig

Install `twig/twig:^3.19` in the host application and register the extension on
its Twig environment before rendering templates.

```php
$twig->addExtension(new GCWorld\UIComponents\Twig\UIExtension($ui));
```

```twig
{{ ui_button('foundry.open', 'foundry://hack/' ~ hack.id, small: true) }}
{{ ui_button(can_manage ? 'manage' : 'view', details_url, outline: true) }}
{{ ui_button('edit', edit_url, icon_only: true, accessible_name: 'Edit ' ~ hack.title) }}
{{ ui_button('save', submit: true, disabled: saving) }}
{{ ui_badge('foundry.reviewed') }}
{{ ui_icon('help') }}
{{ ui_label('edit') }}
```

These functions return escaped HTML for element content. Use them directly
without a raw filter. For a plain text value in an attribute, pass the
definition's label to Twig and let Twig escape it for that context.

## Deployment and customization

A build can persist the merged definitions as deterministic JSON. Load that
artifact from a trusted deployment directory to reuse the same definitions
without rerunning application registration.

```php
file_put_contents($buildPath, $registry->compile());
$loaded = Registry::fromCompiled(file_get_contents($buildPath));
```

The registry contains definitions only. Pass the desired renderer when creating
the UI instance. Implement [Renderer](src/Renderer.php) to change the HTML
framework or icon library. Custom renderers own escaping, link validation and
accessibility for their output. The Twig extension trusts their HTML.

## License

[Zero-Clause BSD (0BSD)](LICENSE)

### A little something from us

We built this because it made our lives a little easier.
If it makes yours a little easier too, that's enough for us.

Use it however you like. Build something cool. And hopefully, somewhere
along the way, it'll put a smile on your face.

Happy coding. ❤️
