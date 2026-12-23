<?php

declare(strict_types=1);

namespace Pajak\Ui\Form\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Pajak\Ui\Common\Enums\State;
use Pajak\Ui\Form\Concerns\DescribesField;

final class Textarea extends Component
{
    use DescribesField;

    public function __construct(
        public readonly string $name,
        public readonly ?string $placeholder = null,
        public readonly mixed $value = null,
        public readonly State $state = State::Default,
        public readonly bool $disabled = false,
        public readonly int $rows = 4,
        public readonly ?string $id = null,
        public readonly ?string $error = null,
        public readonly ?string $label = null,
        public readonly ?string $hint = null,
        public readonly bool $optional = false,
    ) {
    }

    public function labelText(): ?string
    {
        return $this->label;
    }

    public function inputId(): string
    {
        return $this->id ?? $this->name;
    }

    public function resolvedState(): State
    {
        return $this->error !== null && $this->error !== '' ? State::Error : $this->state;
    }

    public function render(): View
    {
        return view('pajak::form.textarea');
    }
}
