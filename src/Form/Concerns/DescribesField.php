<?php

declare(strict_types=1);

namespace Pajak\Ui\Form\Concerns;

use Illuminate\View\Component;

/**
 * @phpstan-require-extends Component
 */
trait DescribesField
{
    use LinksError;

    public function hintId(): ?string
    {
        return filled($this->hint) ? sprintf('%s-hint', $this->inputId()) : null;
    }

    public function describedBy(): ?string
    {
        $ids = implode(' ', array_filter([$this->hintId(), $this->errorId()]));

        return $ids === '' ? null : $ids;
    }
}
