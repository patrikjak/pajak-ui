<?php

declare(strict_types=1);

namespace Pajak\Ui\Tests\Unit\Form;

use Pajak\Ui\Form\View\Components\Input;
use Pajak\Ui\Form\View\Components\Password;
use Pajak\Ui\Form\View\Components\Toggle;
use Pajak\Ui\Tests\Unit\TestCase;

final class FieldDescriptionTest extends TestCase
{
    public function testFieldWithoutHintAndErrorHasNoDescription(): void
    {
        $input = new Input('vat');

        $this->assertNull($input->hintId());
        $this->assertNull($input->errorId());
        $this->assertNull($input->describedBy());
    }

    public function testDescriptionListsHintBeforeError(): void
    {
        $input = new Input('vat', id: 'vat-field', error: 'Too short', hint: 'Two letters, then 10 digits');

        $this->assertSame('vat-field-hint vat-field-error', $input->describedBy());
    }

    public function testEmptyHintAndErrorAreIgnored(): void
    {
        $input = new Input('vat', error: '', hint: '');

        $this->assertNull($input->describedBy());
    }

    public function testComponentWithoutHintIsDescribedByItsError(): void
    {
        $toggle = new Toggle('terms', error: 'Required');

        $this->assertSame('terms-error', $toggle->describedBy());
    }

    public function testPasswordConfirmationHasItsOwnErrorId(): void
    {
        $password = new Password('password', confirmation: true, confirmationError: 'Does not match');

        $this->assertNull($password->errorId());
        $this->assertSame('password_confirmation-error', $password->confirmationErrorId());
    }
}
