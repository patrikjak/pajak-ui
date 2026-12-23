# Error Page Component

A full-viewport error page component. The code is set very large and its zero is drawn as the ring from the pajak logo, which acts out the error. Below it sit a title, a description and optional action buttons. Five HTTP codes have their own ring, colour and copy.

The page is plain HTML, inline SVG and CSS. It needs no JavaScript, follows [dark mode](dark-mode.md) and shows a still picture when the visitor prefers reduced motion.

## Asset inclusion

**Full bundle** (already included when using `main.css` / `main.js`):
```html
<link rel="stylesheet" href="/vendor/pajak/ui/main.css">
```

**Standalone bundle** (error page only):
```html
<link rel="stylesheet" href="/vendor/pajak/ui/error-page-standalone.css">
```

## Basic usage

```blade
{{-- 404 with all defaults --}}
<x-pajak::error-page :code="404" />

{{-- 500 with custom copy --}}
<x-pajak::error-page
    :code="500"
    title="We'll be right back"
    description="Our engineers are on it. Please try again in a few minutes."
/>
```

## Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `code` | `int` | `404` | HTTP status code. Supported: `401`, `403`, `404`, `500`, `503`. Any other code renders a neutral variant. |
| `title` | `?string` | `null` | Overrides the default title for that code. |
| `description` | `?string` | `null` | Overrides the default description for that code. |

## Slots

| Slot | Required | Description |
|------|----------|-------------|
| `brand` | No | Brand corner content (top-left). Pass your logo mark and app name. Hidden when omitted. |
| `actions` | No | Action buttons below the description. Hidden when omitted. |
| `footer` | No | Support text at the bottom: on the right in wide landscape layouts, on the left otherwise. Hidden when omitted. |

## Default copy per code

| Code | Title | Ring | Colour |
|------|-------|------|--------|
| 404 | Page not found | Hangs out of line from a thread | Blue |
| 500 | Something went wrong | Snapped in two | Red |
| 403 | Access denied | Closed by a bar | Amber |
| 401 | Session expired | Run down to a short arc | Neutral |
| 503 | Back very shortly | Being redrawn | Blue |

When a code has two zeros, the last one carries the state. Any other code shows plain digits, and its zeros are ordinary rings.

Titles and descriptions are translated into English, Slovak and Czech, and so is the label screen readers announce for the code (`pajak::ui.error_page.label`, "Error 404").

## Sizing

The page is at least one viewport high. To embed it in a smaller box, reset the minimum height; the digits scale to the room that is left:

```blade
<div style="height: 420px;">
    <x-pajak::error-page :code="404" style="min-height: 0;" />
</div>
```

## Styling

Override `--ep-color` to change the colour of the ring:

```css
.pajak-error-page--maintenance { --ep-color: var(--color-accent-400); }
```

The digits use `--font-body` (Outfit). The package does not load the font, so include it in the page's `<head>`.

## Full example with all slots

```blade
<x-pajak::error-page :code="404">
    <x-slot:brand>
        <div class="my-brand-mark">A</div>
        <span class="my-brand-name">Acme</span>
    </x-slot:brand>

    <x-slot:actions>
        <a href="/" class="btn btn-primary">Go to dashboard</a>
        <button type="button" onclick="history.back()" class="btn btn-ghost">Go back</button>
    </x-slot:actions>

    <x-slot:footer>
        Having trouble? <a href="mailto:support@example.com">Contact support</a>
    </x-slot:footer>
</x-pajak::error-page>
```

## Laravel error pages

To use this component as Laravel's error pages, publish the views and create `resources/views/errors/404.blade.php`:

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $exception->getMessage() ?: 'Page not found' }}</title>
    <link rel="stylesheet" href="/vendor/pajak/ui/error-page-standalone.css">
</head>
<body>
    <x-pajak::error-page :code="404">
        <x-slot:footer>
            Having trouble? <a href="mailto:support@example.com">Contact support</a>
        </x-slot:footer>
    </x-pajak::error-page>
</body>
</html>
```

Repeat for `500.blade.php`, `403.blade.php`, `401.blade.php`, and `503.blade.php` with the matching `:code` value.
