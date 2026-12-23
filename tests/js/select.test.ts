import { describe, it, expect, beforeEach } from 'vitest';
import { PajakSelect } from '../../resources/assets/js/form/select';

beforeEach(() => {
    document.body.innerHTML = '';
});

function makeSelect(multiple: boolean): HTMLElement {
    const wrap = document.createElement('div');
    wrap.setAttribute('data-pajak-select', '');
    wrap.setAttribute('data-searchable', '');
    wrap.dataset.placeholder = 'Pick';
    wrap.dataset.searchPlaceholder = 'No match';

    if (multiple) {
        wrap.setAttribute('data-multiple', '');
    }

    wrap.innerHTML = `
        <select class="pajak-select__native" name="x" ${multiple ? 'multiple' : ''}>
            ${multiple ? '' : '<option value="" disabled selected>Pick</option>'}
            <option value="tomato" data-keywords="rajčina tomat">Paradajka</option>
            <option value="carrot">Mrkva</option>
            <option value="cheese">Sýr eidam</option>
        </select>
        ${multiple
            ? `<div class="pajak-select__trigger pajak-select__trigger--multi">
                   <div class="pajak-select__chips"></div>
                   <input class="pajak-select__chip-input" type="text">
               </div>`
            : `<div class="pajak-select__trigger"><span class="pajak-select__value"></span></div>`}
        <div class="pajak-select__dropdown" hidden>
            ${multiple ? '' : '<div class="pajak-select__search"><input class="pajak-select__search-input" type="text"></div>'}
        </div>
    `;
    document.body.appendChild(wrap);

    return wrap;
}

function offered(): string[] {
    return Array.from(document.querySelectorAll<HTMLElement>('.pajak-select__option')).map((el) => el.dataset.value ?? '');
}

describe('PajakSelect filtering', () => {
    it('matches a keyword ignoring accents in a single select', () => {
        const wrap = makeSelect(false);
        PajakSelect.init(wrap);
        wrap.querySelector<HTMLElement>('.pajak-select__trigger')!.click();
        const search = document.querySelector<HTMLInputElement>('.pajak-select__search-input')!;

        search.value = 'rajcina';
        search.dispatchEvent(new Event('input'));

        expect(offered()).toEqual(['tomato']);
    });

    it('matches a label ignoring accents and case', () => {
        const wrap = makeSelect(false);
        PajakSelect.init(wrap);
        wrap.querySelector<HTMLElement>('.pajak-select__trigger')!.click();
        const search = document.querySelector<HTMLInputElement>('.pajak-select__search-input')!;

        search.value = 'SYR';
        search.dispatchEvent(new Event('input'));

        expect(offered()).toEqual(['cheese']);
    });

    it('matches a keyword in a multiple select', () => {
        const wrap = makeSelect(true);
        PajakSelect.init(wrap);
        const input = wrap.querySelector<HTMLInputElement>('.pajak-select__chip-input')!;

        input.value = 'tomat';
        input.dispatchEvent(new Event('input'));

        expect(offered()).toEqual(['tomato']);
    });

    it('offers every option for an empty query', () => {
        const wrap = makeSelect(false);
        PajakSelect.init(wrap);
        wrap.querySelector<HTMLElement>('.pajak-select__trigger')!.click();

        expect(offered()).toEqual(['tomato', 'carrot', 'cheese']);
    });
});

describe('PajakSelect accessibility', () => {
    function key(el: HTMLElement, name: string): void {
        el.dispatchEvent(new KeyboardEvent('keydown', { key: name, bubbles: true, cancelable: true }));
    }

    function labelled(multiple: boolean): HTMLElement {
        const wrap = makeSelect(multiple);
        wrap.removeAttribute('data-searchable');
        wrap.querySelector('.pajak-select__search')?.remove();
        wrap.querySelector('select')!.id = 'veg';
        const label = document.createElement('label');
        label.htmlFor = 'veg';
        label.textContent = 'Vegetable';
        document.body.prepend(label);

        return wrap;
    }

    it.each([[false, '.pajak-select__trigger'], [true, '.pajak-select__chip-input']])(
        'names the visible control and leaves one tab stop (multiple: %s)',
        (multiple, selector) => {
            const wrap = labelled(multiple);
            PajakSelect.init(wrap);
            const control = wrap.querySelector<HTMLElement>(selector)!;
            const native = wrap.querySelector('select')!;

            expect(control.getAttribute('role')).toBe('combobox');
            expect(document.getElementById(control.getAttribute('aria-labelledby')!)?.textContent).toBe('Vegetable');
            expect(native.tabIndex).toBe(-1);

            native.focus();
            expect(document.activeElement).toBe(control);
        },
    );

    it('mirrors the description and error state of the native select', async () => {
        const wrap = labelled(false);
        const native = wrap.querySelector('select')!;
        native.setAttribute('aria-describedby', 'veg-hint');
        PajakSelect.init(wrap);
        const trigger = wrap.querySelector<HTMLElement>('.pajak-select__trigger')!;

        expect(trigger.getAttribute('aria-describedby')).toBe('veg-hint');

        native.setAttribute('aria-invalid', 'true');
        await Promise.resolve();
        expect(trigger.getAttribute('aria-invalid')).toBe('true');

        native.removeAttribute('aria-invalid');
        await Promise.resolve();
        expect(trigger.hasAttribute('aria-invalid')).toBe(false);
    });

    it('opens on ArrowDown with the selected option focused', () => {
        const wrap = labelled(false);
        wrap.querySelector('select')!.value = 'carrot';
        PajakSelect.init(wrap);

        key(wrap.querySelector<HTMLElement>('.pajak-select__trigger')!, 'ArrowDown');

        expect(wrap.classList.contains('is-open')).toBe(true);
        expect((document.activeElement as HTMLElement).dataset.value).toBe('carrot');
    });

    it('gives the native select back on destroy', () => {
        const wrap = labelled(false);
        const instance = PajakSelect.init(wrap);
        const native = wrap.querySelector('select')!;

        instance.destroy();
        native.focus();

        expect(native.hasAttribute('tabindex')).toBe(false);
        expect(native.hasAttribute('aria-hidden')).toBe(false);
        expect(document.activeElement).toBe(native);
    });
});
