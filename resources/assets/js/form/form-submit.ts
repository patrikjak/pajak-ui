import { post, put, patch, destroy, type HttpResult, type HttpMethod } from '../http/connector';
import { PajakToast, type ToastOptions } from '../toast/toast';

type ValidationErrors = Record<string, string[]>;

// ─── Extra data registry ─────────────────────────────────────────────────────

const extraDataRegistry = new WeakMap<HTMLFormElement, Map<string, string>>();

function getExtraData(form: HTMLFormElement): Map<string, string> {
    let map = extraDataRegistry.get(form);

    if (!map) {
        map = new Map();
        extraDataRegistry.set(form, map);
    }

    return map;
}

export const PajakForm = {
    addData(form: HTMLFormElement, key: string, value: string): void {
        getExtraData(form).set(key, value);
    },

    removeData(form: HTMLFormElement, key: string): void {
        getExtraData(form).delete(key);
    },

    clearData(form: HTMLFormElement): void {
        extraDataRegistry.delete(form);
    },
} as const;

// ─── Spinner ────────────────────────────────────────────────────────────────

function spinnerSvg(): SVGSVGElement {
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('class', 'pajak-btn__spinner');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke-width', '2.75');
    svg.setAttribute('stroke-linecap', 'round');

    const track = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
    track.setAttribute('class', 'track');
    track.setAttribute('cx', '12');
    track.setAttribute('cy', '12');
    track.setAttribute('r', '9');

    const head = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
    head.setAttribute('class', 'head');
    head.setAttribute('cx', '12');
    head.setAttribute('cy', '12');
    head.setAttribute('r', '9');
    head.setAttribute('stroke-dasharray', '56.5');
    head.setAttribute('stroke-dashoffset', '38');

    svg.appendChild(track);
    svg.appendChild(head);

    return svg;
}

// Saved label content (text nodes, icons, ...) while loadingText is showing - keyed by the
// label element rather than a data attribute so it survives non-text children like icon SVGs.
const savedLabelContent = new WeakMap<HTMLElement, Node[]>();

function startLoading(btn: HTMLButtonElement, loadingText?: string): void {
    btn.classList.add('is-loading');
    btn.prepend(spinnerSvg());

    if (loadingText !== undefined) {
        const label = btn.querySelector<HTMLElement>('.pajak-btn__label');

        if (label && !savedLabelContent.has(label)) {
            savedLabelContent.set(label, Array.from(label.childNodes));
            label.textContent = loadingText;
        }
    }
}

function stopLoading(btn: HTMLButtonElement): void {
    btn.classList.remove('is-loading');
    btn.querySelector('.pajak-btn__spinner')?.remove();

    const label = btn.querySelector<HTMLElement>('.pajak-btn__label');
    const original = label ? savedLabelContent.get(label) : undefined;

    if (label && original) {
        label.replaceChildren(...original);
        savedLabelContent.delete(label);
    }
}

// ─── Error display ──────────────────────────────────────────────────────────

const errorCleanups = new WeakMap<HTMLFormElement, Set<() => void>>();

function clearErrors(form: HTMLFormElement): void {
    errorCleanups.get(form)?.forEach((clear) => clear());
}

function swapState(el: Element, pattern: RegExp, state: string): void {
    Array.from(el.classList).filter((cls) => pattern.test(cls)).forEach((cls) => {
        el.classList.replace(cls, cls.replace(pattern, state));
    });
}

// The elements a person interacts with. Components that submit through a hidden input show the error elsewhere.
function visibleControls(input: HTMLElement, field: HTMLElement | null): HTMLElement[] {
    if (!(input instanceof HTMLInputElement) || input.type !== 'hidden' || !field) {
        return [input];
    }

    return Array.from(
        field.querySelectorAll<HTMLElement>('.pajak-otp__box, .pajak-datepicker__trigger, .pajak-slider__thumb'),
    );
}

function toggleToken(el: HTMLElement, attribute: string, token: string, present: boolean): void {
    const tokens = (el.getAttribute(attribute) ?? '').split(/\s+/).filter((item) => item !== '' && item !== token);

    if (present) {
        tokens.push(token);
    }

    tokens.length > 0 ? el.setAttribute(attribute, tokens.join(' ')) : el.removeAttribute(attribute);
}

// Maps a Laravel dotted error key to its input: `a` -> a / a[]; `a.b` -> a[b]; `a.N` -> the Nth a[].
function findErrorInput(form: HTMLFormElement, field: string): HTMLElement | null {
    // A hidden input that sits outside any `.pajak-field` (e.g. an empty-list marker before a multi-select)
    // must not shadow the field's own control, so prefer a match inside a field.
    const byName = (name: string): HTMLElement | null => {
        const matches = Array.from(form.querySelectorAll<HTMLElement>(`[name="${name}"]`));

        return matches.find((match) => match.closest('.pajak-field') !== null) ?? matches[0] ?? null;
    };

    const direct = byName(field) ?? byName(`${field}[]`);
    if (direct || !field.includes('.')) {
        return direct;
    }

    const segments = field.split('.');
    const nested = byName(`${segments[0]}${segments.slice(1).map((segment) => `[${segment}]`).join('')}`);
    if (nested) {
        return nested;
    }

    const last = segments[segments.length - 1];
    if (/^\d+$/.test(last)) {
        const base = `${segments[0]}${segments.slice(1, -1).map((segment) => `[${segment}]`).join('')}`;

        return form.querySelectorAll<HTMLElement>(`[name="${base}[]"]`)[Number(last)] ?? null;
    }

    return null;
}

function applyErrors(form: HTMLFormElement, errors: ValidationErrors): boolean {
    clearErrors(form);

    let attached = false;

    for (const [field, messages] of Object.entries(errors)) {
        const message = messages[0];
        if (!message) {
            continue;
        }

        const input = findErrorInput(form, field);

        if (!input) {
            continue;
        }

        const field_ = input.closest<HTMLElement>('.pajak-field');
        const controls = visibleControls(input, field_);
        const styled = [input, input.closest('.pajak-select-wrap')].filter((el) => el !== null);

        input.setAttribute('data-pajak-error-input', '');
        styled.forEach((el) => swapState(el, /--(default|success)$/, '--error'));
        controls.forEach((control) => control.setAttribute('aria-invalid', 'true'));

        const msgEl = document.createElement('span');
        msgEl.className = 'pajak-field__message pajak-field__message--error';
        msgEl.id = `pajak-error-${Math.random().toString(36).slice(2)}`;
        msgEl.setAttribute('data-pajak-error', '');
        msgEl.textContent = message;

        const cleanups = errorCleanups.get(form) ?? new Set<() => void>();
        errorCleanups.set(form, cleanups);

        const clear = (): void => {
            cleanups.delete(clear);
            msgEl.remove();
            input.removeAttribute('data-pajak-error-input');
            styled.forEach((el) => swapState(el, /--error$/, '--default'));
            controls.forEach((control) => {
                control.removeAttribute('aria-invalid');
                toggleToken(control, 'aria-describedby', msgEl.id, false);
            });
            (field_ ?? input).removeEventListener('input', clear);
            (field_ ?? input).removeEventListener('change', clear);
        };

        cleanups.add(clear);
        (field_ ?? input).addEventListener('input', clear);
        (field_ ?? input).addEventListener('change', clear);

        if (!field_) {
            continue;
        }

        attached = true;
        field_.appendChild(msgEl);
        controls.forEach((control) => toggleToken(control, 'aria-describedby', msgEl.id, true));
    }

    return attached;
}

// ─── HTTP method resolution ─────────────────────────────────────────────────

function resolveMethod(form: HTMLFormElement): HttpMethod {
    const spoofInput = form.querySelector<HTMLInputElement>('input[name="_method"]');
    const spoofed = spoofInput?.value?.toUpperCase();

    if (spoofed === 'PUT' || spoofed === 'PATCH' || spoofed === 'DELETE') {
        return spoofed;
    }

    const method = form.method.toUpperCase();

    return (method === 'POST' ? 'POST' : 'GET') as HttpMethod;
}

function buildFormData(form: HTMLFormElement): FormData | null {
    const data = new FormData(form);

    getExtraData(form).forEach((value, key) => {
        data.set(key, value);
    });

    const cancelled = !form.dispatchEvent(new CustomEvent('pajak:form:before-submit', {
        bubbles: true,
        cancelable: true,
        detail: { data },
    }));

    return cancelled ? null : data;
}

async function sendForm(form: HTMLFormElement): Promise<HttpResult | null> {
    const action = form.action;
    const method = resolveMethod(form);
    const data = buildFormData(form);

    if (data === null) {
        return null;
    }

    if (method === 'GET') {
        const params: Record<string, string> = {};
        data.forEach((value, key) => { params[key] = String(value); });
        const qs = new URLSearchParams(params).toString();
        const url = qs ? `${action}?${qs}` : action;

        const { get } = await import('../http/connector');
        return get(url);
    }

    if (method === 'PUT') {
        return put(action, data);
    }

    if (method === 'PATCH') {
        return patch(action, data);
    }

    if (method === 'DELETE') {
        return destroy(action, data);
    }

    return post(action, data);
}

// ─── Toast integration ───────────────────────────────────────────────────────

function resolveToast(form: HTMLFormElement, data: unknown): ToastOptions | null {
    if (form.hasAttribute('data-no-toast')) {
        return null;
    }

    return (data as { toast?: ToastOptions })?.toast ?? null;
}

function maybeShowToast(form: HTMLFormElement, data: unknown): boolean {
    const toast = resolveToast(form, data);

    if (toast) {
        PajakToast.show(toast);

        return true;
    }

    return false;
}

// Toast for a non-form request (e.g. a table row action): the response's `toast`, or for a failed
// response its top-level `message`, or the first validation error message.
export function toastFromResponse(result: HttpResult): ToastOptions | null {
    const data = result.data as { toast?: ToastOptions; message?: string; errors?: ValidationErrors } | null;

    if (data?.toast) {
        return data.toast;
    }

    if (result.ok) {
        return null;
    }

    const message = data?.message ?? Object.values(data?.errors ?? {})[0]?.[0];

    return message ? { type: 'error', title: message } : null;
}

// ─── Submit handler ─────────────────────────────────────────────────────────

async function submitForm(form: HTMLFormElement, btn: HTMLButtonElement | null): Promise<void> {
    if (btn?.classList.contains('is-loading')) {
        return;
    }

    if (btn) {
        startLoading(btn);
    }

    clearErrors(form);

    const result = await sendForm(form);

    if (btn) {
        stopLoading(btn);
    }

    if (result === null) {
        return;
    }

    if (result.ok) {
        const redirect = form.dataset.redirect;

        if (redirect) {
            const toast = resolveToast(form, result.data);

            if (toast) {
                PajakToast.stashForRedirect(toast);
            }

            window.location.href = redirect;
            return;
        }

        maybeShowToast(form, result.data);

        form.dispatchEvent(new CustomEvent('pajak:form:success', {
            bubbles: true,
            detail: { response: result.data },
        }));

        return;
    }

    const errors = (result.data as { errors?: ValidationErrors })?.errors;
    const attached = result.status === 422 && errors ? applyErrors(form, errors) : false;
    const shownToast = maybeShowToast(form, result.data);

    if (!attached && !shownToast) {
        const message = (result.data as { message?: string })?.message;

        if (message) {
            maybeShowToast(form, { toast: { type: 'error', title: message } });
        }
    }

    form.dispatchEvent(new CustomEvent('pajak:form:error', {
        bubbles: true,
        detail: { status: result.status, response: result.data, errors },
    }));
}

function resolveSubmitButton(form: HTMLFormElement): HTMLButtonElement | null {
    return (
        form.querySelector<HTMLButtonElement>('[type="submit"]') ??
        (form.id
            ? document.querySelector<HTMLButtonElement>(`[type="submit"][form="${form.id}"]`)
            : null)
    );
}

async function handleSubmit(e: Event): Promise<void> {
    e.preventDefault();

    const form = e.currentTarget as HTMLFormElement;
    const btn = resolveSubmitButton(form);

    await submitForm(form, btn);
}

async function handleExternalButtonClick(e: Event): Promise<void> {
    const btn = e.currentTarget as HTMLButtonElement;
    const selector = btn.dataset.pajakForm;

    if (!selector) {
        return;
    }

    const form = document.querySelector<HTMLFormElement>(selector);

    if (!form) {
        return;
    }

    if (btn.disabled) {
        return;
    }

    await submitForm(form, btn);
}

// ─── Public API ─────────────────────────────────────────────────────────────

export const PajakButton = {
    startLoading(btn: HTMLButtonElement, loadingText?: string): void {
        startLoading(btn, loadingText);
    },

    stopLoading(btn: HTMLButtonElement): void {
        stopLoading(btn);
    },
} as const;

const initializedForms = new WeakSet<HTMLFormElement>();
const initializedExternalButtons = new WeakSet<HTMLButtonElement>();

export function initFormSubmitLoaders(root: ParentNode = document): void {
    root.querySelectorAll<HTMLFormElement>('form[data-pajak-form]').forEach((form) => {
        if (initializedForms.has(form)) {
            return;
        }
        initializedForms.add(form);
        form.addEventListener('submit', (e) => { void handleSubmit(e); });
    });

    root.querySelectorAll<HTMLButtonElement>('button[data-pajak-form]').forEach((btn) => {
        if (initializedExternalButtons.has(btn)) {
            return;
        }
        initializedExternalButtons.add(btn);
        btn.addEventListener('click', (e) => { void handleExternalButtonClick(e); });
    });
}
