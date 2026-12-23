export interface ToastOptions {
    type: 'success' | 'error' | 'warning' | 'info';
    title: string;
    message?: string;
    duration?: number;
}

const DEFAULT_DURATION = 4000;

// ─── Icons ────────────────────────────────────────────────────────────────────

const ICONS: Record<ToastOptions['type'], string> = {
    info: '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="10" r="9" fill="currentColor" stroke="none"/><path d="M10 9.25v4.5M10 6.25h.01"/></svg>',
    success: '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="10" r="9" fill="currentColor" stroke="none"/><path d="m6.25 10.25 2.5 2.5 5-5.25"/></svg>',
    warning: '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M8.27 2.5a2 2 0 0 1 3.46 0l7 12.1a2 2 0 0 1-1.73 3H3a2 2 0 0 1-1.73-3z" fill="currentColor" stroke="none"/><path d="M10 7v4M10 14.25h.01"/></svg>',
    error: '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="10" r="9" fill="currentColor" stroke="none"/><path d="m7.25 7.25 5.5 5.5M12.75 7.25l-5.5 5.5"/></svg>',
};

const CLOSE_ICON = '<svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';

// ─── Container singleton ──────────────────────────────────────────────────────

let container: HTMLDivElement | null = null;

function getContainer(): HTMLDivElement {
    if (!container || !document.body.contains(container)) {
        container = document.createElement('div');
        container.className = 'pajak-toast-container';
        container.setAttribute('aria-live', 'polite');
        container.setAttribute('aria-atomic', 'false');
        document.body.appendChild(container);
    }

    return container;
}

// ─── Build toast element ──────────────────────────────────────────────────────

function buildToast(id: string, options: ToastOptions): HTMLDivElement {
    const el = document.createElement('div');
    el.className = `pajak-toast pajak-toast--${options.type}`;
    el.setAttribute('role', 'alert');
    el.dataset.toastId = id;

    const iconWrap = document.createElement('div');
    iconWrap.className = 'pajak-toast__icon-wrap';
    iconWrap.innerHTML = ICONS[options.type];

    const body = document.createElement('div');
    body.className = 'pajak-toast__body';

    const title = document.createElement('div');
    title.className = 'pajak-toast__title';
    title.textContent = options.title;
    body.appendChild(title);

    if (options.message) {
        const msg = document.createElement('div');
        msg.className = 'pajak-toast__message';
        msg.textContent = options.message;
        body.appendChild(msg);
    }

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'pajak-toast__close';
    closeBtn.setAttribute('aria-label', 'Dismiss');
    closeBtn.innerHTML = CLOSE_ICON;
    closeBtn.addEventListener('click', () => dismissEl(el));

    el.appendChild(iconWrap);
    el.appendChild(body);
    el.appendChild(closeBtn);

    return el;
}

// ─── Dismiss ──────────────────────────────────────────────────────────────────

function dismissEl(el: HTMLElement): void {
    if (el.classList.contains('is-leaving')) {
        return;
    }

    el.style.setProperty('--pajak-toast-height', `${el.offsetHeight}px`);
    el.classList.add('is-leaving');
    el.addEventListener('animationend', () => el.remove(), { once: true });
}

// ─── Auto-dismiss ─────────────────────────────────────────────────────────────

// The countdown stops while the toast is hovered or holds focus, then continues with the time left.
function startCountdown(el: HTMLElement, duration: number): void {
    let remaining = duration;
    let startedAt = 0;
    let timer: ReturnType<typeof setTimeout> | null = null;
    let isHovered = false;
    let isFocused = false;

    const update = (): void => {
        const isPaused = isHovered || isFocused;

        if (isPaused && timer !== null) {
            clearTimeout(timer);
            timer = null;
            remaining -= Date.now() - startedAt;
        } else if (!isPaused && timer === null) {
            startedAt = Date.now();
            timer = setTimeout(() => dismissEl(el), Math.max(remaining, 0));
        }
    };

    el.addEventListener('pointerenter', () => { isHovered = true; update(); });
    el.addEventListener('pointerleave', () => { isHovered = false; update(); });
    el.addEventListener('focusin', () => { isFocused = true; update(); });
    el.addEventListener('focusout', () => { isFocused = false; update(); });

    update();
}

// ─── Redirect persistence ───────────────────────────────────────────────────

// A toast shown right before a hard navigation (e.g. a form's data-redirect) never gets
// time to render, so it's stashed here instead and replayed once the next page loads.
const REDIRECT_TOAST_KEY = 'pajak_redirect_toast';

// ─── Public API ───────────────────────────────────────────────────────────────

let counter = 0;

export const PajakToast = {
    show(options: ToastOptions): string {
        const id = `pajak-toast-${++counter}`;
        const el = buildToast(id, options);
        getContainer().appendChild(el);
        startCountdown(el, options.duration ?? DEFAULT_DURATION);

        return id;
    },

    dismiss(id: string): void {
        const el = document.querySelector<HTMLElement>(`[data-toast-id="${id}"]`);

        if (el) {
            dismissEl(el);
        }
    },

    dismissAll(): void {
        document.querySelectorAll<HTMLElement>('[data-toast-id]').forEach((el) => dismissEl(el));
    },

    stashForRedirect(options: ToastOptions): void {
        sessionStorage.setItem(REDIRECT_TOAST_KEY, JSON.stringify(options));
    },
} as const;

function replayRedirectToast(): void {
    const raw = sessionStorage.getItem(REDIRECT_TOAST_KEY);

    if (!raw) {
        return;
    }

    sessionStorage.removeItem(REDIRECT_TOAST_KEY);

    try {
        PajakToast.show(JSON.parse(raw) as ToastOptions);
    } catch {
        // Malformed stashed toast - nothing to show.
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', replayRedirectToast);
} else {
    replayRedirectToast();
}
