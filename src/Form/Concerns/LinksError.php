<?php

declare(strict_types=1);

namespace Pajak\Ui\Form\Concerns;

use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;

/**
 * @phpstan-require-extends Component
 */
trait LinksError
{
    abstract public function inputId(): string;

    public function errorId(): ?string
    {
        return filled($this->error) ? sprintf('%s-error', $this->inputId()) : null;
    }

    public function describedBy(): ?string
    {
        return $this->errorId();
    }

    public function ariaAttributes(): ComponentAttributeBag
    {
        $describedBy = implode(' ', array_filter([$this->attributes->get('aria-describedby'), $this->describedBy()]));

        return new ComponentAttributeBag([
            'aria-describedby' => $describedBy === '' ? null : $describedBy,
            'aria-invalid' => $this->errorId() !== null ? 'true' : $this->attributes->get('aria-invalid'),
        ]);
    }
}
