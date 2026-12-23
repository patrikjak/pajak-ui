import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

const STORAGE_KEY = 'pajak_redirect_toast';

beforeEach(() => {
    document.body.innerHTML = '';
    sessionStorage.clear();
});

async function freshToastModule() {
    vi.resetModules();

    return import('../../resources/assets/js/toast/toast');
}

describe('PajakToast.stashForRedirect', () => {
    it('writes the toast to sessionStorage without rendering it', async () => {
        const { PajakToast } = await freshToastModule();

        PajakToast.stashForRedirect({ type: 'success', title: 'Saved' });

        expect(document.querySelector('.pajak-toast')).toBeNull();
        expect(sessionStorage.getItem(STORAGE_KEY)).toBe(JSON.stringify({ type: 'success', title: 'Saved' }));
    });
});

describe('redirect toast replay', () => {
    it('shows a stashed toast on the next page load and clears it', async () => {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify({ type: 'success', title: 'Saved' }));

        await freshToastModule();

        expect(document.querySelector('.pajak-toast--success')).not.toBeNull();
        expect(document.querySelector('.pajak-toast__title')?.textContent).toBe('Saved');
        expect(sessionStorage.getItem(STORAGE_KEY)).toBeNull();
    });

    it('does nothing when no toast was stashed', async () => {
        await freshToastModule();

        expect(document.querySelector('.pajak-toast')).toBeNull();
    });

    it('ignores malformed stashed data instead of throwing', async () => {
        sessionStorage.setItem(STORAGE_KEY, '{not json');

        await expect(freshToastModule()).resolves.toBeDefined();
        expect(document.querySelector('.pajak-toast')).toBeNull();
    });
});

describe('PajakToast auto-dismiss', () => {
    beforeEach(() => {
        vi.useFakeTimers();
    });

    afterEach(() => {
        vi.useRealTimers();
    });

    async function showToast(): Promise<HTMLElement> {
        const { PajakToast } = await freshToastModule();
        PajakToast.show({ type: 'info', title: 'Saved', duration: 1000 });

        return document.querySelector<HTMLElement>('.pajak-toast')!;
    }

    it('dismisses the toast after its duration and removes it once the animation ends', async () => {
        const toast = await showToast();

        vi.advanceTimersByTime(999);
        expect(toast.classList.contains('is-leaving')).toBe(false);

        vi.advanceTimersByTime(1);
        expect(toast.classList.contains('is-leaving')).toBe(true);

        toast.dispatchEvent(new Event('animationend'));
        expect(toast.isConnected).toBe(false);
    });

    it.each([
        ['hovered', 'pointerenter', 'pointerleave'],
        ['focused', 'focusin', 'focusout'],
    ])('pauses while %s and continues with the time left', async (_state, start, end) => {
        const toast = await showToast();

        vi.advanceTimersByTime(600);
        toast.dispatchEvent(new Event(start));
        vi.advanceTimersByTime(5000);
        expect(toast.classList.contains('is-leaving')).toBe(false);

        toast.dispatchEvent(new Event(end));
        vi.advanceTimersByTime(399);
        expect(toast.classList.contains('is-leaving')).toBe(false);

        vi.advanceTimersByTime(1);
        expect(toast.classList.contains('is-leaving')).toBe(true);
    });

    it('stays paused when the pointer leaves but focus is still inside', async () => {
        const toast = await showToast();

        toast.dispatchEvent(new Event('focusin'));
        toast.dispatchEvent(new Event('pointerenter'));
        toast.dispatchEvent(new Event('pointerleave'));
        vi.advanceTimersByTime(5000);

        expect(toast.classList.contains('is-leaving')).toBe(false);
    });
});
