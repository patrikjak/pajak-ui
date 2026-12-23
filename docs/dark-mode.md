# Dark Mode

All components support dark mode via a `data-theme="dark"` attribute on any ancestor element (typically `<html>`).

## Activation

```html
{{-- Whole page --}}
<html data-theme="dark">

{{-- Scoped to a container --}}
<div data-theme="dark">
  <x-pajak-form::input name="email" label="Email" />
</div>
```

No additional CSS imports are required - the dark token overrides are included in the same bundle as the light theme.

## How it works

The package ships a `[data-theme="dark"]` CSS block in `variables.scss` that re-maps every semantic alias and palette token. All component styles consume those aliases exclusively, so they respond to dark mode automatically with no component-level changes.

### Token mapping

| Alias | Light | Dark |
|-------|-------|------|
| `--bg-page` | `#FAFAFB` | `#0F1012` |
| `--bg-surface` | `#FFFFFF` | `#17181B` |
| `--bg-elevated` | `#FFFFFF` | `#1F2024` |
| `--bg-input` | `--bg-surface` | `#0F1012` |
| `--bg-primary` | `#3366CC` | `#3F6FCA` |
| `--bg-primary-hover` | `#1E4A9E` | `#3366CC` |
| `--bg-danger` | `#D3302C` | `#C93A37` |
| `--bg-ink` | `#16181D` | `#1F2024` |
| `--border-default` | `#E4E6EA` | `rgba(255,255,255,0.10)` |
| `--border-strong` | `#D0D3D9` | `rgba(255,255,255,0.18)` |
| `--border-focus` | `#3366CC` | `#84A5E7` |
| `--fg-primary` | `#16181D` | `#F4F5F7` |
| `--fg-secondary` | `#474C56` | `#B9BDC6` |
| `--fg-tertiary` | `#676D79` | `#9A9FAA` |
| `--fg-disabled` | `#9EA3AD` | `#6E737D` |
| `--fg-link` | `#3366CC` | `#84A5E7` |
| `--color-success` | `#27AE60` | `#3DD68C` |
| `--color-warning` | `#C77C08` | `#F7B955` |
| `--color-error` | `#D3302C` | `#FF6B68` |

### Always-dark surfaces

The dark navbar and sidebar variants use `--bg-ink`, `--bg-ink-hover`, `--border-ink`, `--fg-on-ink` and `--fg-on-ink-muted`, so they stay dark in both themes.

### Focus rings

`--shadow-focus` is the ring for buttons, checkboxes and other controls; `--shadow-field` is the softer halo for text fields. Both have an `-error` version.

### Input backgrounds

Form controls (`input`, `textarea`, `select`, `checkbox`, `radio`) use `--bg-input` rather than `--bg-surface`. In dark mode this resolves to the page background (`#0F1012`) so controls sit visually inset below the card surface - matching the design.

## Toggling at runtime

```js
// Enable dark mode
document.documentElement.setAttribute('data-theme', 'dark');

// Revert to light mode
document.documentElement.removeAttribute('data-theme');

// Toggle
const html = document.documentElement;
html.toggleAttribute('data-theme') ||
  html.setAttribute('data-theme', 'dark');
```

Or drive it from a toggle component:

```blade
<x-pajak-form::toggle
    name="theme"
    label="Dark mode"
    id="theme-toggle"
/>
```

```js
document.getElementById('theme-toggle').addEventListener('change', e => {
    document.documentElement.setAttribute(
        'data-theme',
        e.target.checked ? 'dark' : 'light'
    );
});
```

## Light / dark / system switcher

`PajakTheme` (`js/theme/theme`, also in the main bundle) is a small helper for a three-way light / dark / system preference: it persists the choice to `localStorage` (key `pajak-theme`), falls back to the OS `prefers-color-scheme` for `system` (and follows OS changes live), and sets `data-theme="light|dark"` on `<html>`.

```ts
import { PajakTheme } from 'vendor/pajak/ui/js/theme/theme';

PajakTheme.get();         // 'light' | 'dark' | 'system' (stored; default 'system')
PajakTheme.resolved();    // 'light' | 'dark' (what is actually applied)
PajakTheme.set('dark');   // persist + apply + sync any bound switchers
```

The helper is opt-in: loading the bundle changes nothing for a visitor who has never picked a theme (your own `data-theme` is left alone). Once a preference is stored it is applied as soon as the script loads; call `PajakTheme.apply()` yourself if first-time visitors should follow the OS setting. To avoid a flash of the wrong theme, also apply it inline in `<head>` before first paint:

```html
<script>
    (function () {
        try {
            var mode = localStorage.getItem('pajak-theme') || 'system';
            var dark = mode === 'dark' || (mode === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
        } catch (e) {}
    })();
</script>
```

Drive it from a [segmented control](segmented.md) by adding `data-pajak-theme-switch` and using `light` / `dark` / `system` as the option values - the control is synced to the stored mode on load and picking an option calls `PajakTheme.set()`:

```blade
<x-pajak::segmented data-pajak-theme-switch>
    <x-pajak::segmented-option label="Light" value="light" />
    <x-pajak::segmented-option label="Dark" value="dark" />
    <x-pajak::segmented-option label="System" value="system" />
</x-pajak::segmented>
```

**Event:** `pajak:theme` is dispatched on `document` with `detail: { mode, resolved }` whenever `set()` is called.

## Source import

When using the source import approach, the dark token block lives in `variables.scss`. Import it once - the individual component partials inherit the overrides automatically:

```scss
@use 'vendor/pajak/ui/css/variables';   // includes both :root and [data-theme="dark"]
@use 'vendor/pajak/ui/css/form/form-standalone';
@use 'vendor/pajak/ui/css/button/index';
```
