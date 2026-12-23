# Sidebar

A vertical navigation sidebar supporting six layout variants. No JavaScript required - active state and variant differences are controlled via props and CSS.

> All components support dark mode - see [dark-mode.md](dark-mode.md).

## Assets

### Pre-built (no build step required)

```html
<link rel="stylesheet" href="{{ asset('vendor/pajak/ui/main.css') }}">
<script type="module" src="{{ asset('vendor/pajak/ui/main.js') }}"></script>
```

Or use the sidebar-only bundle:

```html
<link rel="stylesheet" href="{{ asset('vendor/pajak/ui/sidebar-standalone.css') }}">
```

### Source import (recommended for production)

```bash
php artisan vendor:publish --tag=pajak-ui-sources
```

```scss
@use 'vendor/pajak/ui/css/sidebar/sidebar';
```

---

## Basic usage

```blade
<x-pajak::sidebar>
    <x-slot:brand>
        <span class="my-mark">P</span>
        <span class="my-word">pajak</span>
    </x-slot:brand>

    <x-pajak::sidebar-section label="Workspace" />
    <x-pajak::sidebar-item href="/" label="Dashboard" :active="true">
        <x-slot:icon><svg …>…</svg></x-slot:icon>
    </x-pajak::sidebar-item>
    <x-pajak::sidebar-item href="/returns" label="Returns" :count="12">
        <x-slot:icon><svg …>…</svg></x-slot:icon>
    </x-pajak::sidebar-item>
    <x-pajak::sidebar-item href="/docs" label="Documents" :dot="true">
        <x-slot:icon><svg …>…</svg></x-slot:icon>
    </x-pajak::sidebar-item>

    <x-slot:footer>
        {{-- User card --}}
    </x-slot:footer>
</x-pajak::sidebar>
```

---

## Variants

### Standard (default)

264 px wide, white background, grouped sections, footer user card.

### Rail

72 px icon-only collapsed rail. Labels are visually hidden (screen readers still announce them) and a tooltip with the item label appears on mouse hover and keyboard focus; Escape dismisses it. The tooltip is one shared element appended to `<body>` by the package JS, so make sure the sidebar JS (`sidebar.js` or `main.js`) is loaded. Sub-items (`.pajak-sb__sub`) are hidden too - the rail variant doesn't support inline sub-nav. The `icon` slot of `SidebarItem` is required for this variant to be useful.

```blade
<x-pajak::sidebar variant="rail">
    <x-slot:brand>…mark only…</x-slot:brand>
    <x-pajak::sidebar-item href="/" label="Dashboard" :active="true">
        <x-slot:icon><svg …>…</svg></x-slot:icon>
    </x-pajak::sidebar-item>
</x-pajak::sidebar>
```

### Dark

Same structure as Standard with dark background - for admin or high-contrast app shells.

```blade
<x-pajak::sidebar variant="dark">…</x-pajak::sidebar>
```

### Workspace

Standard width with a `header` slot above the scroll area - used for workspace switchers, primary CTA buttons, or similar.

```blade
<x-pajak::sidebar variant="workspace">
    <x-slot:brand>…</x-slot:brand>
    <x-slot:header>
        {{-- Workspace switcher --}}
        {{-- Primary CTA button --}}
    </x-slot:header>
    …items…
</x-pajak::sidebar>
```

### Wide

296 px - same as Standard but wider. Used when items have sub-nav expanded inline.

```blade
<x-pajak::sidebar variant="wide">
    <x-pajak::sidebar-item href="/returns" label="Returns" :active="true">
        <x-slot:icon>…</x-slot:icon>
    </x-pajak::sidebar-item>
    <div class="pajak-sb__sub">
        <x-pajak::sidebar-sub-item href="/all" label="All returns" :count="24" />
        <x-pajak::sidebar-sub-item href="/progress" label="In progress" :active="true" :count="8" />
        <x-pajak::sidebar-sub-item href="/submitted" label="Submitted" />
    </div>
    <x-pajak::sidebar-item href="/clients" label="Clients">
        <x-slot:icon>…</x-slot:icon>
    </x-pajak::sidebar-item>
</x-pajak::sidebar>
```

### Filters

264 px, subtle page background. The scroll slot holds free-form filter content (checkboxes, chips, sliders) - no filter-specific sub-components are provided.

```blade
<x-pajak::sidebar variant="filters">
    <x-slot:brand>Filter returns</x-slot:brand>
    {{-- Your filter groups here --}}
    <x-slot:footer>
        <button>Cancel</button>
        <button>Apply</button>
    </x-slot:footer>
</x-pajak::sidebar>
```

---

## Mobile overlay

On screens narrower than `$bp-mobile` (768 px) the sidebar hides and an animated overlay dialog is used instead.

### Markup

Wrap the sidebar in a `<dialog>` with a unique `id` and `data-pajak-sidebar`. Place a toggle button anywhere with `data-pajak-sidebar-trigger="<id>"`. The JS bundle handles open/close and syncs the `is-open` class on the trigger for the hamburger → ✕ morph.

```blade
{{-- Toggle button - place in your navbar or header --}}
<button class="pajak-sb-toggle" data-pajak-sidebar-trigger="main-nav">
    <span class="pajak-sb-toggle__icon">
        <span></span>
        <span></span>
        <span></span>
    </span>
</button>

{{-- Sidebar wrapped in a dialog --}}
<dialog id="main-nav" data-pajak-sidebar>
    <x-pajak::sidebar>
        …
    </x-pajak::sidebar>
</dialog>
```

### JS

```js
import { PajakSidebar } from 'vendor/pajak/ui/js/sidebar/sidebar';
PajakSidebar.initAll();

// Programmatic control
PajakSidebar.open('main-nav');
PajakSidebar.close('main-nav');
```

### Behaviour

- Sidebar slides in from the left with a spring easing (320 ms).
- Nav items stagger in with a fade-up animation (12 items supported, 28 ms per step).
- Backdrop fades in separately from the panel.
- Clicking outside the panel or any `[data-pajak-sidebar-close]` element closes the dialog.
- The toggle button gains `is-open` when open, morphing the three-bar icon to ✕.

---

## Rail toggle

Any button inside the sidebar with `data-pajak-sidebar-rail` becomes a rail toggle. The package JS wires the click listener automatically in `initAll()`, persists the preference to `localStorage` (key: `pajak-sb-rail:<id>`), keeps `aria-expanded` in sync and adds `is-rail` to the button when the sidebar is collapsed. When collapsed, the button's `aria-label` is also shown as its tooltip.

### Markup

```blade
<dialog id="main-nav" data-pajak-sidebar>
    <x-pajak::sidebar>
        <x-slot:brand>
            <img src="/logo.svg" alt="Logo">
            <button type="button" class="pajak-sb-rail-btn" data-pajak-sidebar-rail aria-label="Toggle sidebar"></button>
        </x-slot:brand>
        …
    </x-pajak::sidebar>
</dialog>
```

### Standalone (non-dialog) sidebar

The rail toggle works the same for a persistent desktop sidebar that is not wrapped in a `<dialog>`: give the `<x-pajak::sidebar>` an `id` (the rail state is persisted per id) and put the toggle button in its `brand` slot.

```blade
<x-pajak::sidebar id="main-nav">
    <x-slot:brand>
        <img src="/logo.svg" alt="Logo">
        <button type="button" class="pajak-sb-rail-btn" data-pajak-sidebar-rail aria-label="Toggle sidebar"></button>
    </x-slot:brand>
    …
</x-pajak::sidebar>
```

### CSS

`.pajak-sb-rail-btn` is always visible (not mobile-only). In the expanded state it sits at the end of the brand row. In rail mode (`.pajak-sb--rail`) it takes the place of the logo, at the same size as the item icons: the other children of the `brand` slot are hidden. The panel icon is drawn by the CSS, so the button needs no content, and an `<svg>` inside it is hidden. Keep the button a direct child of the `brand` slot.

### JS

```js
// Programmatic toggle
PajakSidebar.rail('main-nav');
```

### Behaviour

- Clicking `[data-pajak-sidebar-rail]` toggles `pajak-sb--rail` on the `<aside>` and flips the `is-rail` class on the button.
- The change is animated: the width slides while labels fade, about a quarter of a second. The package adds `pajak-sb--animating` to the `<aside>` for that time only, so page load never animates. It is skipped below 768px and for visitors who prefer reduced motion.
- State is persisted to `localStorage` and restored on the next `initAll()` call.
- If no saved preference exists, the sidebar starts in whatever state the server renders (standard or rail via the `variant` prop).

---

## Sidebar props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `variant` | `SidebarVariant` | `Standard` | Layout variant. |

## Sidebar slots

| Slot | Description |
|------|-------------|
| `brand` | Top brand/logo area. |
| `header` | Optional area between brand and scroll body - workspace switcher, CTA, etc. |
| `$slot` (default) | Scrollable body - section labels, nav items, sub-nav. |
| `footer` | Bottom pinned area - user card, action buttons. A flex column with a small gap, so several `sidebar-item`s stack cleanly (the `filters` variant lays its footer out as a row). |

---

## SidebarItem props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `label` | `string` | - | **Required.** Nav item text (also the rail tooltip and the item's accessible name in rail mode). |
| `href` | `string` | `'#'` | Link URL. |
| `active` | `bool` | `false` | Marks the item as the current page. |
| `count` | `int\|null` | `null` | Pill badge with a number. |
| `dot` | `bool` | `false` | Small red notification dot (replaces count). |
| `warn` | `bool` | `false` | Applies red/warning color to the count badge. |
| `disabled` | `bool` | `false` | Dims the item (`opacity: .4`), blocks pointer events, and adds `aria-disabled="true"` + `tabindex="-1"` so it's also unreachable by keyboard. |
| `danger` | `bool` | `false` | Colours the whole item in the destructive (error) colour - e.g. for "Log out". Unlike `warn`, which only tints the count badge. |
| `action` | `string\|null` | `null` | When set, the item renders as a `<form>` + `<button type="submit">` (CSRF field included) instead of an `<a>`; `href` is ignored. |
| `method` | `Method` | `Method::Post` | HTTP method of the form when `action` is set. `Put` / `Patch` / `Delete` are spoofed via `@method`. |

```blade
<x-pajak::sidebar-item label="Log out" :danger="true" action="{{ route('logout') }}">
    <x-slot:icon><svg …>…</svg></x-slot:icon>
</x-pajak::sidebar-item>
```

## SidebarItem slots

| Slot | Description |
|------|-------------|
| `icon` | SVG icon rendered before the label. Required for rail variant. |

---

## SidebarSection props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `label` | `string` | - | **Required.** Section heading text. Hidden in rail variant. |

---

## SidebarSubItem props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `label` | `string` | - | **Required.** Sub-item link text. |
| `href` | `string` | `'#'` | Link URL. |
| `active` | `bool` | `false` | Marks as current page. |
| `count` | `int\|null` | `null` | Count shown at the right (muted, or primary when active). |

Sub-items must be wrapped in `<div class="pajak-sb__sub">` to get the correct indent and gap.
