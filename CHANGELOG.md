# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.11.1] - 2026-12-23

### Fixed

- **Table row actions** line up in every row when only some rows have the "…" menu

## [0.11.0] - 2026-12-23

### Added

- **Hint and optional marker** - `hint` and `optional` props on input, email, number, tel, url, password, select, textarea, OTP, file, colour picker and date picker
- **Prefix and suffix** - `prefix` and `suffix` props on input, number, tel and url show text such as `€` or `days` inside the field
- **Joined group** - `<x-pajak-form::group :joined="true">` puts related fields into one shared frame with the labels inside
- **Toggle** `description` and `row` props - secondary text, and a setting row with the switch on the right edge
- **`--border-control` token** - outline of form controls, at least 3:1 against the surface
- **Nav tab** `href` prop - renders the bottom tab bar item as a link, with `aria-current="page"` on the active one. Tabs without it are unchanged
- **New tokens** - `--bg-danger(-hover)`, `--bg-ink(-hover)`, `--border-ink`, `--fg-on-ink(-muted)`, `--shadow-focus(-error)`, `--shadow-field(-error)` and `--duration-fast`

### Changed

- **Form fields are easier to see** - inputs, selects, checkboxes, radios, radio cards, pickers, file fields, dropzones, the table search box and table checkboxes use the stronger `--border-control` outline, focus is a solid 2px edge, errors have an icon, and a selected radio card has a blue edge instead of a tinted background. Field text is 16px on phones, so iOS no longer zooms in on focus
- **Select keyboard support** - the arrow keys open a closed select and start at the selected option, and long lists scroll with the focused option
- **New look for all web components** - neutral greys instead of blue-tinted backgrounds, borders and shadows; blue is kept for actions, selection and focus. Blade tags, props, class names and markup are unchanged. Email components are listed separately below. Projects that override or hardcode the old token values should check their pages
- **Token values** - `--bg-primary` and `--fg-link` are now `#3366CC` (were `#5386E4`) so text on and in blue reaches 4.5:1. `--fs-xs` is 12px (was 11px), `--fs-sm` 14px (was 13px), `--radius-md` 8px (was 10px), `--radius-lg` 12px (was 16px) and `--radius-xl` 16px (was 24px)
- **Flat surfaces** - cards, tiles, lists, tables and fields have a border and no shadow, and no longer lift on hover. Shadows are used only by floating elements
- **Icons** in cards, stat cards, action tiles, empty states and dialogs are shown in their variant colour without a tinted box
- **Secondary and outline buttons** are neutral instead of blue
- **Labels and badges** are no longer forced to uppercase; table badges show the text as given
- **Bottom tab bar** is a flat 64px bar with one line on top instead of a floating rounded box; the active tab has a bold label, a coloured icon and a coloured part of the line
- **Vertical tabs** use a thin line with a coloured marker instead of a filled box
- **Segmented controls**, pill and segmented tabs and pill breadcrumbs sit on a lighter track
- **Simpler email templates** - the blue header and hero bands are gone: every email is now one white card with dark text, a single left edge, larger type and AA-contrast colours. Buttons and the footer are left-aligned, alerts lose their icon (Gmail strips inline SVG) and layouts use presentation tables with inline styles instead of flexbox, so they also hold up in Outlook. Component tags, props and slots are unchanged, but:
  - **Breaking:** `<x-pajak::email-header>` now sits on white, so white logos must be swapped for a dark or coloured version
  - **Breaking:** the `color` prop of `<x-pajak::email-hero>` colours the eyebrow instead of the background, and its default is now `#3366CC`
  - The default `<x-pajak::email-cta>` background is `#3366CC` instead of `#5386E4`, so white labels are readable
- **Simpler tables** - no header band, 14px text, roomier rows aligned with the heading and toolbar, borderless row actions and pager. `StatusColumn` shows a coloured dot with the label instead of a pill, `BadgeColumn` chips are no longer uppercase, and selected rows are tinted
- **Simpler sidebar** - the active item is marked by a soft neutral fill only (no blue text or edge bar), section labels are 13px sentence case instead of tiny capitals, items are 14px, counts are plain numbers, the lines around the brand and footer are gone, and there is more space between items. Widths grew slightly: standard, workspace and dark 240 → 264px, wide 280 → 296px, filters 260 → 264px
- **Rail toggle takes the logo's place** - when the sidebar is collapsed, `.pajak-sb-rail-btn` replaces the brand content instead of sitting below it, and shows its `aria-label` as a tooltip. The package now draws a panel icon for it, so an `<svg>` inside the button is hidden. The script keeps `aria-expanded` in sync
- **Rail toggle is animated** - the width slides while labels fade and icons stay in place, on desktop widths only and not with `prefers-reduced-motion`
- **Toasts** have a solid status icon, a larger close button and neutral text, drop in from the top and span the screen width on phones. The countdown bar is gone (`.pajak-toast__progress` and `--pajak-toast-duration` no longer exist); instead the countdown pauses while a toast is hovered or focused, and the remaining toasts slide up when one leaves
- **Badges match table badges** - `<x-pajak::badge>` has small rounded corners instead of a full pill, and slightly larger text (`sm` 12px, `md` 13px, `lg` 14px)
- **Error page redesign** - `<x-pajak::error-page>` now sets the code very large and draws its zero as the ring from the pajak logo, which acts out the error: hanging from a thread (404), snapped (500), closed (403), run down (401) or being redrawn (503). The dot grid, watermark, icon tile and status pill are gone. It scales to its container, needs no JavaScript and respects `prefers-reduced-motion`. Props and slots are unchanged
- **Error page copy** - the default 401, 500 and 503 descriptions no longer claim that progress was saved, that a team was notified or that maintenance takes a few minutes
- **Error page label is translated** - screen readers get `pajak::ui.error_page.label` ("Error 404", "Chyba 404") instead of a hardcoded English text

### Fixed

- **Table headers printed PHP source** - the sortable header cells sent a block of uncompiled Blade and PHP into the HTML
- **Table filter fields had no accessible name** - the text and number filter fields were identified by their placeholder only
- **Field errors were not announced** - controls with an error now have `aria-invalid` and are linked to the message with `aria-describedby`, for server-rendered and AJAX errors
- **Selects had two tab stops and no accessible name** - the hidden native select left in the tab order is skipped, and the visible control takes over its label
- **AJAX errors on selects** did not turn the visible select red and stayed after a new option was chosen
- **Modal, drawer and dialog ignored the `title` attribute** - `<x-pajak::modal title="...">`, `<x-pajak::drawer title="...">` and `<x-pajak::dialog title="...">` rendered no heading and put a native `title` tooltip on the `<dialog>` element instead. The attribute now renders as the heading, and `description="..."` works the same way. The `<x-slot:title>` and `<x-slot:description>` forms are unchanged and win when both are given
- **Dark navbar and sidebar variants** turned light in dark mode
- **Dark navbar and sidebar controls** - the mobile menu and close buttons and ghost buttons were too dark to read on the dark variants
- **Mobile sidebar in dark mode** showed black brand text, because the browser sets its own text colour on `<dialog>`
- **Async overlay** had no background because of an invalid colour value
- **Sidebar, navbar and popover transitions** and some borders used tokens that were not defined
- **Avatar colours** now give white initials at least 4.5:1 contrast
- **Table controls used the browser font** - sort headers, buttons, inputs and menus now inherit the page font
- **Icon-only row actions were unreachable without a mouse** - they now also appear on keyboard focus and are always visible on touch screens, and table buttons have a visible focus ring
- **Table pagination broke on phones** - the summary was squeezed into a narrow column and the next button was cut off; it now stacks above the pager
- **Amount column headers** without sorting were left-aligned above right-aligned numbers
- **Sidebar hover changes were not animated** - the transitions used an undefined `--duration-fast` token; items and sub-items also have a visible focus ring now

### Removed

- **Error page progress bar** - the 503 page showed a bar fixed at 62%. The `pajak::ui.error_page.maintenance_progress` translation is removed with it
- **Error page internals** - the `__wm`, `__icon`, `__pill`, `__dot`, `__stripe`, `__progress` and `__progress-fill` elements, the `--ep-icon-bg`, `--ep-pill-bg`, `--ep-pill-fg` and `--ep-dot` custom properties, `ErrorPageCode::pillLabel()` and `ErrorPage::$pillLabel` are removed. Projects that style or read them need to update

## [0.10.0] - 2026-11-08

### Added

- **Select search keywords** - `<x-pajak-form::select>` takes a `keywords` prop (`value => string|string[]`) with extra search terms per option (synonyms, other spellings), rendered as `data-keywords` on the `<option>`. The dropdown filter matches the label and the keywords, so `rajcina` finds `Paradajka` when its keywords contain `rajčina`
- **`pajak:repeater:add` carries the new row** - `event.detail.row` is the row element that was just added

### Changed

- **Select filtering ignores accents and case** - the dropdown filter of searchable and multiple selects now compares text after Unicode decomposition and mark removal, so `mrkva` also finds `Mŕkva` and `syr` finds `Sýr`, with or without keywords

### Fixed

- **Errors broke the inline field group** - in `<x-pajak-form::group :inline="true">` the fields were bottom-aligned, so an error under one field pushed the neighbouring inputs out of line, and a long message could make the columns unequal. Fields are now top-aligned in equal columns (`min-width: 0`), and long error text wraps instead of stretching its field
- **Components in new repeater rows stayed un-upgraded** - a row added with the repeater's add button kept the browser's native `<select>` (no Pajak dropdown or search) and un-upgraded toggles, checkboxes, colour pickers and other components, because only rows rendered by the server were initialised. The form bundle now initialises every component in a new row
- **Validation errors on multi-selects were lost** - an error such as `animal_origins` was attached to the hidden `name="animal_origins[]"` marker input that sits outside the `.pajak-field`, so no message appeared and the toast fallback was skipped. The form submit now prefers an input inside a `.pajak-field`, and an error counts as shown only once its message is rendered, so one that cannot be placed next to a field falls back to the error toast

## [0.9.1] - 2026-10-31

### Fixed

- **OTP boxes now span the full width** - the boxes were capped at 56px, so a wider form left the row shorter than the inputs and buttons around it. They now share the available width equally

## [0.9.0] - 2026-10-29

### Added

- **Table row selection across pages** - checked rows stay selected while paging, sorting, changing the per-page size or toggling columns, and are re-checked when their page is shown again. The bulk bar counts the whole selection and `pajak:table:bulk-action` `detail.ids` now contains the ids from every page. Changing the search or filters clears the selection; it is kept in memory only. New `PajakTable.getSelection(wrapper)` and `PajakTable.clearSelection(wrapper)`
- **`<x-pajak-form::otp>` + `PajakOtp`** - segmented one-time-code input: one box per character feeding a single hidden field, so the form posts one value. Props `name`, `length` (default 6), `label`, `error`, `autofocus`, `disabled`, `size`, `autosubmit` and `numeric` (`false` allows letters, e.g. recovery codes). Typing advances, Backspace and the arrow keys move between boxes, paste and `autocomplete="one-time-code"` autofill are spread across the boxes, and `autosubmit` submits the form (or its `data-pajak-form` button) when the last box is filled. A server-rejected code gets the error style, clears the boxes and refocuses the first. Translations for en, sk and cs

### Fixed

- **Popover arrow on narrow triggers** - the arrow now points at the centre of the trigger that opened the popover instead of sitting at a fixed 24px from the edge, so an icon-only button with `bottom-end` is no longer missed. The offset can still be pinned with the `--pajak-pop-arrow-offset` custom property
- **Sidebar rail tooltips** - the item label tooltip in the `rail` variant was clipped by the nav list and only appeared on mouse hover. It is now a single shared tooltip positioned next to the hovered or focused item (so it is never cut off), shown on mouse hover and keyboard focus, and dismissed with Escape. In rail mode the label is visually hidden instead of `display: none`, so each item keeps its accessible name. The unused `.pajak-sb-item__tooltip` span was removed from the item markup

## [0.8.1] - 2026-10-28

### Fixed

- **Table `SelectFilter` popover** - a filter with many options no longer runs off the bottom of the screen; the option list is capped at `min(320px, 50vh)` and scrolls.

## [0.8.0] - 2026-10-28

### Added

- **`<x-pajak::command-palette>` + `PajakCommandPalette`** - ⌘K / Ctrl+K command palette on a native `<dialog>`: `<x-pajak::command-palette-group>` and `<x-pajak::command-palette-item>` (`label`, `hint`, `keywords`, `icon` slot, and one target: `href`, `action` + `method` for a CSRF form, or `event`, which dispatches a `pajak:command` `CustomEvent` on `document`). Case- and diacritic-insensitive filtering (label prefix > word prefix > substring, plus hint and keywords), arrow / Enter / Esc keyboard handling and combobox / listbox ARIA. `<x-pajak::command-palette-trigger>` renders the topbar button with a platform-aware shortcut hint; `PajakCommandPalette.open(id?)`, `close(id?)` and `initAll(root?)` are available in JS

## [0.7.0] - 2026-10-25

### Added

- **`BadgeColumn` / `StatusColumn` `labels()` and `value()`** - `->labels(array|Closure)` maps the raw value to display text and `->value(Closure $resolver)` computes the cell value from the row (a boolean, an enum, a derived status); colour maps now accept `int|string` keys and normalise booleans (`1`/`0`) and backed enums, so `[1 => ..., 0 => ...]` maps work
- **`BadgeListColumn`** - renders an array cell value as one badge per item, with the same `labels()` / `colors()` / `value()` methods plus `->empty(string)` text for a row with no items
- **`AvatarColumn` `name()` and `initials()`** - compute the displayed name and the initials from the row (closure, or a row key for initials); the default initials are now two letters (first + last word) instead of one
- **`DateColumn` `timezone()`** - `->timezone(string|Closure)` converts the value to a display timezone without changing PHP's global timezone
- **`SidebarItem` `danger`, `action` and `method` props** - `:danger="true"` colours the whole item in the destructive colour (light and dark variants); `action="..."` renders the item as a `<form>` + `<button type="submit">` (CSRF + method spoofing included) instead of an `<a>`, e.g. for a "Log out" item
- **`Card` icon-header layout** - an `icon` slot (with a `variant` attribute: `primary` / `green` / `amber`, `CardIconVariant`) plus a `subtitle` slot render a settings-style card: 34px coloured icon badge beside the title and subtitle, a divider, the body, and a right-aligned footer for actions
- **`<x-pajak::action-tile>`** - new linked tile for dashboard quick actions: `title`, `href`, `description`, `:color` (`ActionTileColor`: blue/green/sand) and an `icon` slot; hover-lift included; standalone CSS available as `action-tile-standalone.css`
- **`Checkbox` `indeterminate` prop and silent JS update** - `:indeterminate="true"` renders the box in the indeterminate state, and `PajakCheckbox`'s new `setChecked(value, { silent: true })` updates the state without dispatching `change` / `pajak:checkbox`, so select-all handlers can't re-trigger themselves
- **`<x-pajak-form::checkbox-group>` + `PajakCheckboxGroup`** - groups checkboxes with an optional select-all (`select-all="..."`) whose checked/indeterminate state follows the items; JS API `values`, `selectAll()`, `clear()`, `sync()` and a `pajak:checkbox-group` event
- **`<x-pajak-form::color-picker>` + `PajakColorPicker`** - hex colour field with a round swatch that opens a picker panel: large saturation/brightness area, hue slider and optional preset `swatches`, with full keyboard support; `:inline="true"` shows a bigger, always-open picker. Typing a valid `#RRGGBB` updates the picker live and dragging writes the hex back; only the text input is submitted; `pajak:color` event, `value` getter/setter and `open()` / `close()` in JS. No third-party library.
- **`Tabs` panel switching** - a tab with `controls="panel-id"` (`aria-controls`) now shows its `<x-pajak::tab-panel>` and hides the others, so every variant (including `Vertical`) works as a real tabbed screen; new `pajak-tabs:change` event; tabs without `controls` behave as before
- **`PajakSegmented.select(el, value, { silent })` and `value(el)`** - select an option from JS (with or without the change event) and read the current value
- **`PajakTheme`** - light / dark / system helper: persisted to `localStorage`, `prefers-color-scheme` fallback that follows OS changes, `data-theme` applied to `<html>`, and `data-pajak-theme-switch` on a segmented control binds it to the theme; `pajak:theme` event
- **Async mode for table `FormAction` / `ConfirmAction`** - `->async()` sends the row action with `fetch` (JSON) instead of a full-page form submit, reusing the forms' toast handling (success `toast`, error toast from `message` / first validation error on 422 and other failures), re-fetches the current table page on success and emits `pajak:table:action-success` / `pajak:table:action-error`
- **`PajakForm` maps nested error keys to inputs** - a 422 error keyed `a.b` / `a.b.c` now matches `name="a[b]"` / `name="a[b][c]"`, and `a.N` matches the Nth `name="a[]"` input, instead of falling through to the toast

### Changed

- **Every JS component self-initialises on `DOMContentLoaded`** - accordion, async, banner, copy button, dialog, drawer, modal, popover, segmented, sidebar, table and tabs now init themselves like the form and calendar bundles already did; `initAll()` stays safe to call again (already-initialised elements are skipped)
- **`initAll(root)` respects `root`** - those components' `initAll` now take an optional `root` (default: the document) and only scan inside it, so init can be scoped to a dynamically inserted subtree (`PajakCopyButton.initAll(label, root)`)
- **Sidebar `footer` slot is a flex column** with a small gap, so several `sidebar-item`s stack without custom CSS (the `filters` variant keeps its row layout)
- **`AvatarColumn` default initials are two letters** instead of a single character (`Alice Smith` → `AS`)

### Fixed

- **Sidebar rail brand row keeps the standard height** - collapsed/rail mode no longer shrinks the brand row below `60px`
- **Table `SelectFilter` checkboxes now show a check mark when checked** - the filter editor's checkbox partial only rendered the indeterminate-dash SVG, never the check mark, so a checked filter option rendered as an empty solid-blue square; the shared checkbox-box markup (check + indeterminate SVGs) is now rendered from a single partial used by both the form `Checkbox` component and the table filter editor

## [0.6.0] - 2026-10-17

### Added

- **Tooltip `disabled` prop** - `<x-pajak::tooltip :disabled="true">` suppresses the bubble on hover/focus without touching the trigger; can also be toggled at runtime via the `pajak-tooltip-wrap--disabled` class
- **Sidebar-item `disabled` prop** - `<x-pajak::sidebar-item :disabled="true">` dims the item, blocks pointer events, and marks it `aria-disabled` + `tabindex="-1"`
- **Async `data-count` attribute and `pajak:async:empty` event** - after each load (including `refresh()`), `<x-pajak::async>` sets `data-count` to the number of loaded elements and fires `pajak:async:empty` when that count is `0`
- **`--color-purple` token trio** - `--color-purple-light` / `--color-purple` / `--color-purple-dark`, plus a `.pajak-table-badge--purple` variant, matching the existing green/red/yellow/blue/gray pattern (light and dark theme)
- **Scoped `box-sizing: border-box` reset** - applied to `[class^="pajak-"]`/`[class*=" pajak-"]` elements (and their `::before`/`::after`) in `variables.scss`, reaching every bundle without a project-supplied reset
- **`Card` `interactive` prop** - `<x-pajak::card :interactive="false">` removes the hover-lift and widens the title's bottom margin, for stacked settings/profile-style cards that aren't dashboard tiles
- **`Select` `disabled-options` prop** - `<x-pajak-form::select :disabled-options="['locked']">` renders the matching `<option>` entries (including ones nested inside an `<optgroup>`) as `disabled`; the JS dropdown already honoured native `disabled` options

### Fixed

- **422 validation errors with no matching form field no longer fail silently** - `PajakForm`'s submit handler now falls back to an error toast built from the response's top-level `message` when a 422 error key doesn't correspond to any `[name="..."]` input in the form (e.g. an error keyed on a URL segment rather than a form field); previously the error was dropped with no inline message and no toast
- **Form components no longer show a false-positive error state for an empty-string `error` prop** - `Input`, `Textarea`, `Select`, `File`, `Dropzone`, `ImageGrid`, `Avatar`, and `Password` (including its confirmation field) now treat `error=""` the same as no error, both for the red border state and for suppressing the empty `<x-pajak-form::field-message>`; this also fixes every other form component using the same `@isset($error)` field-message guard (`Checkbox`, `Radio`, `RadioCard`, `Toggle`, `Slider`), since `isset('')` is `true` in PHP - a bare `:error="$errors->first('field')"` no longer renders a permanently red field on a fresh GET request
- **Sidebar rail sub-items no longer overflow** - `.pajak-sb__sub` is now hidden in the collapsed rail variant, consistent with how section headers and item labels are already hidden there
- **Button icon + label alignment** - `.pajak-btn__label` is now `display: inline-flex` with the same gap as the button, so an icon and text passed together in the slot line up vertically and space correctly
- **`PajakButton.startLoading()` with `loadingText` no longer discards the button's icon** - the original label content (icon included) is now restored by `stopLoading()` instead of only the text; the injected spinner also now renders before the label instead of after, matching the Blade `loading` prop
- **`PajakForm`'s message-to-toast fallback now applies to any failed response, not just 422** - a 403/404/500 with no matching field errors now also falls back to showing the response's `toast` or top-level `message` as an error toast; the `pajak:form:error` event now also fires on 422 (with `errors` in its detail), not just other statuses
- **A success toast is no longer lost when a form redirects via `data-redirect`** - showing the toast right before a hard navigation never gave it time to render; it's now stashed via the new `PajakToast.stashForRedirect()` and shown automatically once the next page loads

## [0.5.0] - 2026-06-06

### Added

- **Stat card** - new `<x-pajak::stat-card>` component for dashboard metric displays; accepts `label`, `value`, `:color` (`StatCardColor`: primary/success/warning/sand/error), and `:trend-direction` (`StatCardTrend`: up/down/warn) props; optional `$icon`, `$trend`, and `$sub` named slots; icon is displayed in a colour-tinted bubble; trend text colour is driven by the direction enum; standalone CSS available as `stat-card-standalone.css`
- **Sidebar rail toggle** - sidebar can now be collapsed to a narrow icon-only rail mode; add `[data-pajak-sidebar-rail]` to a button in the brand area to enable a toggle; rail state is persisted to `localStorage` per sidebar `id`; nav items in rail mode show a tooltip on hover with the item label; new `PajakSidebar.rail(id)` JS method available for programmatic toggling

### Fixed

- Email inline styles extended to remaining components - `<x-pajak::email-hero>`, `email-cta`, `email-divider`, `email-note>`, `email-step`, and `email-infocard-row` now carry inline `style` attributes for all layout and typography properties; previously these components relied on CSS classes that mobile email clients strip

## [0.4.0] - 2026-06-05

### Added

- **Table icon-only inline actions** - all action types (`LinkAction`, `FormAction`, `ConfirmAction`, `ModalAction`) now accept `->icon(string $heroiconName)->iconOnly()`; renders a 28×28 borderless icon button that fades in on row hover; the `label` is preserved as a native `title` tooltip for accessibility
- **Async content loader** - new `<x-pajak::async>` component fetches a URL on init and injects the response HTML into its content slot; supports an optional `skeleton` slot shown while loading, an arc spinner overlay on refresh, and `size` / `label` props; `PajakAsync` JS API (`initAll`, `init`, `refresh`) exposed on `window.Pajak`
- **`PajakButton` JS API** - `PajakButton.startLoading(btn, loadingText?)` and `PajakButton.stopLoading(btn)` allow manually controlling button loading state from JS; optional `loadingText` swaps the label text during loading and restores it on stop; exported from `main.js` and `form.js`
- **Table async init** - `Table::make()->async()` skips server-rendering rows on first paint and always fires an AJAX fetch on init; renders skeleton placeholder rows while loading; useful when the initial query is expensive or SSR should be avoided entirely
- **Responsive layout** - layout-level components now adapt below 768 px: **Sidebar** hides by default and can be shown as a slide-in dialog overlay (`<dialog data-pajak-sidebar>`) controlled by the new `PajakSidebar` JS API; **Navbar** collapses the links area on mobile; **Table toolbar** wraps search and filter controls to a second row; **Modal** gains horizontal margin so it never bleeds to screen edges; **Drawer** side variants clamp their width on small screens; **Error page** scales the title from 32 px to 24 px; breakpoint SCSS variables (`$bp-mobile`, `$bp-tablet`) added to `variables.scss`

### Fixed

- Email components now include inline `style` attributes for background colours, borders, and typography; previously styles were applied only via CSS class, which mobile email clients (Gmail app, Outlook) would strip, causing unstyled output

## [0.3.1] - 2026-06-01

### Fixed

- External submit buttons (`<x-pajak::button data-pajak-form="...">`) now show the loading spinner on click; previously the button was disabled but the loading state was never applied because the button reference was not passed to the form submission handler

## [0.3.0] - 2026-05-31

### Added

- **Password visibility toggle** - `<x-pajak-form::password>` accepts a new `:with-toggle="true"` prop; renders a show/hide button inside each password field that toggles between `type="password"` and `type="text"`; button uses eye / eye-slash heroicons and updates `aria-label` / `aria-pressed` on each click; `PajakPassword` JS API exposed on `window.Pajak` and included in `initAll()`
- **Password confirmation icon slot** - `<x-pajak-form::password>` now accepts a `confirmation-icon` named slot for the confirmation field; previously the confirmation field always reused the primary field's icon

### Fixed

- Checkbox `label` prop - HTML is now documented as supported; the label is rendered unescaped, allowing embedded links or inline formatting

## [0.2.1] - 2026-05-29

### Added

- **Button link variant** - `<x-pajak::button>` now accepts an `href` prop; when set, the component renders as an `<a>` tag with full button styling; disabled state uses `is-disabled` class and `aria-disabled` instead of the HTML `disabled` attribute

### Fixed

- Keyboard navigation for **Accordion** - Arrow Up/Down, Home, and End move focus between headers (WAI-ARIA accordion pattern)
- Keyboard navigation for **Tabs** - Arrow keys, Home, and End cycle focus through enabled tabs; roving tabindex ensures only the active tab is in the tab stop sequence
- Keyboard navigation for **Segmented control** - Arrow keys, Home, and End move focus and select the next/previous enabled option; roving tabindex applied on init
- Keyboard navigation for **Select** - Arrow keys navigate options in the open dropdown; Escape closes the dropdown and returns focus to the trigger; Backspace on an empty multiselect input removes the last chip with a screen-reader announcement; ArrowDown on the trigger or search input moves focus into the option list
- Keyboard navigation for **Calendar** - Arrow keys, Page Up/Down, Home, and End navigate the day grid; roving tabindex resolves the focusable day on each render; month navigation announcements delivered via an `aria-live` region; panel open/close returns focus correctly to the trigger
- Keyboard navigation for **Popover** - opening moves focus to the first focusable element inside the panel (or the panel itself); closing returns focus to the trigger
- **Button hover colour** - link buttons no longer lose their variant text colour on hover due to `<a>` tag colour inheritance; all button variants now explicitly restore their colour in the `:hover` rule
- **Calendar day hover** - selected, range-start, and range-end days no longer revert to the neutral hover background; they retain the primary-600 background on hover
- Screen-reader announcements for **Repeater** row add/remove via a `role="status"` live region; announcement strings come from the `pajak::ui.form.repeater.row_added` and `row_removed` translation keys (CS and SK translations included)
- Screen-reader announcement for **Copy button** - successful copy is announced via a `role="status"` live region; the bubble is now also dismissed immediately on page scroll
- Decorative SVG icons in **Toast** and **Copy button** marked `aria-hidden="true"`
- **Nav tab** `tabindex` attribute - inactive tabs now receive `tabindex="-1"` so keyboard users skip them; the active tab gets `tabindex="0"`
- **Calendar** ARIA improvements - trigger and dialog panel have `aria-label`; navigation buttons have `aria-label`; weekday header cells have `role="columnheader"` and full day-name `aria-label`; day grid has `role="grid"`; day buttons have `role="gridcell"`, full date `aria-label`, and `aria-pressed` state; decorative elements are `aria-hidden`; screen-reader live region added for month navigation announcements

## [0.2.0] - 2026-05-25

### Added

#### Display components

- **Spinner** - arc and dot-pulse spinners in six sizes and multiple colour variants; `<x-pajak::spinner>` with `type`, `size`, and `color` props
- **Badge** - inline status badge with `color`, `size`, `outline`, and `dot` (indicator dot only) modes; `<x-pajak::badge>`
- **Tooltip** - CSS-driven tooltip wrapper with eight placement options; `<x-pajak::tooltip text="..." placement="...">`
- **Divider** - horizontal/vertical rule with solid/dashed/dotted styles, light/strong weight, and optional text label; `<x-pajak::divider>`
- **Alert** - dismissible alert in info/success/warning/error types and banner/card variants; `<x-pajak::alert>`
- **Avatar** - initials-based avatar with coloured backgrounds, six sizes, online/offline/away status indicator, and ring style; `<x-pajak::avatar>`; pair with `<x-pajak::avatar-group>` for stacked groups
- **Skeleton** - loading placeholder in line, circle, and rectangle shapes; `<x-pajak::skeleton>`
- **Progress** - determinate progress bar with label and percentage display; `<x-pajak::progress value="..." max="...">`
- **Badge** - colour, size, outline, and dot variants; `BadgeColor` enum covers primary, secondary, neutral, success, warning, and error

#### Navigation components

- **Breadcrumbs** - navigation trail accepting `BreadcrumbItem` DTOs, with chevron or slash separators and pill variant; `<x-pajak::breadcrumbs :items="$items">`
- **Tabs** - tab container with underline and boxed variants and interactive JS switching; `<x-pajak::tabs>` + `<x-pajak::tab>`
- **Segmented control** - button-group selector with default and pill variants, full-width mode, and JS activation; `<x-pajak::segmented>` + `<x-pajak::segmented-option>`
- **Navbar** - top navigation bar with standard and transparent variants and slots for logo, links, and actions; `<x-pajak::navbar>` + `<x-pajak::nav-link>`
- **Nav tab bar** - bottom/secondary tab bar for mobile-style navigation; `<x-pajak::nav-tab-bar>` + `<x-pajak::nav-tab>`
- **Sidebar** - collapsible sidebar with standard, compact, and floating variants and multi-level item support; `<x-pajak::sidebar>` + `<x-pajak::sidebar-section>` + `<x-pajak::sidebar-item>` + `<x-pajak::sidebar-sub-item>`

#### Layout & container components

- **Card** - content container with default, bordered, and accent colour variants; `<x-pajak::card>`
- **Accordion** - expandable disclosure panels with single/multi open modes and bordered/flush variants; `<x-pajak::accordion>` + `<x-pajak::accordion-item>`
- **Banner** - full-width informational strip with info/success/warning/error types, optional progress bar, dismissible mode, and sticky-top placement; `<x-pajak::banner>`
- **Empty state** - empty-data placeholder with icon, text, and action slot in default and card variants; `<x-pajak::empty-state>`
- **List** - styled list container with list row items; `<x-pajak::list>` + `<x-pajak::list-row>`

#### Overlay & interactive components

- **Modal** - dialog overlay with xs–xl sizes and sheet (bottom-drawer) mode; JS-controlled via `PajakModal`; `<x-pajak::modal id="...">`
- **Dialog** - confirmation dialog with info/warning/danger/success types, stacked-button layout option, and JS control via `PajakDialog`; `<x-pajak::dialog id="...">`
- **Drawer** - slide-in panel from left, right, top, or bottom; JS-controlled via `PajakDrawer`; `<x-pajak::drawer id="...">`
- **Popover** - anchored floating panel with eight placement options and optional title; JS-controlled via `PajakPopover`; `<x-pajak::popover id="...">`

#### Data display components

- **Stepper** - step progress indicator with horizontal, vertical, and circle variants; tracks current/total step count; `<x-pajak::stepper>` + `<x-pajak::stepper-step>`
- **Detail** - key/value display component with compact, 2-column grid, and flush variants; optional header with action link; supports copyable rows; `<x-pajak::detail>` + `<x-pajak::detail-row>`
- **Copy button** - button that copies a string to the clipboard with icon-only mode; `<x-pajak::copy-button value="...">`
- **Error page** - full-page error display with built-in titles and descriptions for 401/403/404/500/503 codes; custom title/description override; `<x-pajak::error-page code="404">`

#### Table component

- **Table** - full-featured data table built via a fluent `Table::make()` builder, AJAX-powered, with server-side state management via `sessionStorage`
  - **Columns** - `TextColumn`, `BadgeColumn`, `StatusColumn`, `DateColumn`, `AmountColumn`, `AvatarColumn`, `TwoLineColumn`; columns are sortable, hideable, and support colour maps via `HasColorMap`
  - **Filters** - `TextFilter`, `SelectFilter`, `NumberFilter`, `DateFilter`; filter chips shown inline, editors rendered in a popover
  - **Actions** - `LinkAction`, `FormAction`, `ModalAction`, `ConfirmAction`; configurable inline vs overflow position, per-row visibility via `visibleIf()`
  - **Pagination** - `EloquentPaginator` wraps `LengthAwarePaginator`; `ArrayPaginator` wraps in-memory collections; per-page options selectable by users
  - **Bulk actions** - row selection with a bulk-action bar; `selectable()` / `bulkActions()` on the builder
  - **Column visibility** - user-togglable column show/hide; `columnVisibility()` on the builder
  - **Search** - integrated search input; `searchable()` on the builder
  - **Localisation** - translation files for EN, CS, and SK

#### Email components

- **Email template components** - a full suite of HTML-email Blade components for building responsive transactional emails: `<x-pajak::email-wrap>`, `email-header`, `email-hero`, `email-body`, `email-cta`, `email-alert`, `email-note`, `email-infocard>` / `email-infocard-row`, `email-steps` / `email-step`, `email-divider`, `email-footer`; accent colour theming via `EmailAccent` enum

#### Button enhancements

- **Button loading state** - `loading` prop on `<x-pajak::button>` renders an arc spinner and dims the label text; `cursor: progress` and `pointer-events: none` are applied automatically

#### Value objects

- **Money** - `Money` value object converts minor-unit integers to formatted currency strings with configurable currency symbol, multiplier, and symbol placement

[0.2.0]: https://github.com/patrikjak/ui/compare/v0.1.0...v0.2.0
[Unreleased]: https://github.com/patrikjak/ui/compare/v0.2.0...HEAD
