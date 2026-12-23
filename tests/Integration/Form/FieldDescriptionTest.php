<?php

declare(strict_types=1);

namespace Pajak\Ui\Tests\Integration\Form;

use Pajak\Ui\Tests\Integration\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

final class FieldDescriptionTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function describedComponents(): array
    {
        return [
            'input' => ['pajak-form::input'],
            'email' => ['pajak-form::email'],
            'number' => ['pajak-form::number'],
            'tel' => ['pajak-form::tel'],
            'url' => ['pajak-form::url'],
            'password' => ['pajak-form::password'],
            'select' => ['pajak-form::select'],
            'textarea' => ['pajak-form::textarea'],
            'otp' => ['pajak-form::otp'],
            'file' => ['pajak-form::file'],
            'color picker' => ['pajak-form::color-picker'],
            'date picker' => ['pajak-calendar::date-picker'],
        ];
    }

    #[DataProvider('describedComponents')]
    public function testHintAndErrorAreLinkedToTheControl(string $component): void
    {
        $html = (string) $this->blade(
            sprintf('<x-%s name="field" label="Field" hint="Help" error="Wrong" :optional="true" />', $component),
        );

        $this->assertStringContainsString('<span class="pajak-field__hint" id="field-hint">Help</span>', $html);
        $this->assertStringContainsString('<span class="pajak-field__optional">optional</span>', $html);
        $this->assertStringContainsString('id="field-error"', $html);
        $this->assertStringContainsString('aria-describedby="field-hint field-error"', $html);
        $this->assertStringContainsString('aria-invalid="true"', $html);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function componentsWithError(): array
    {
        return [
            'checkbox' => ['<x-pajak-form::checkbox name="field" value="1" label="Field" error="Wrong" />'],
            'radio' => ['<x-pajak-form::radio name="field" value="1" label="Field" error="Wrong" />'],
            'radio card' => ['<x-pajak-form::radio-card name="field" value="1" label="Field" error="Wrong" />'],
            'toggle' => ['<x-pajak-form::toggle name="field" label="Field" error="Wrong" />'],
            'slider' => ['<x-pajak-form::slider name="field" label="Field" error="Wrong" />'],
        ];
    }

    #[DataProvider('componentsWithError')]
    public function testErrorIsLinkedToTheControl(string $template): void
    {
        $html = (string) $this->blade($template);

        $this->assertSame(1, preg_match('/aria-describedby="(field[^"]*-error)"/', $html, $matches));
        $this->assertStringContainsString(sprintf('id="%s"', $matches[1]), $html);
        $this->assertStringContainsString('aria-invalid="true"', $html);
    }

    public function testCallerDescriptionIsKept(): void
    {
        $html = (string) $this->blade('<x-pajak-form::input name="field" hint="Help" aria-describedby="note" />');

        $this->assertSame(1, substr_count($html, 'aria-describedby'));
        $this->assertStringContainsString('aria-describedby="note field-hint"', $html);
    }

    public function testInputWithPrefixAndSuffix(): void
    {
        $this->assertMatchesHtmlSnapshot((string) $this->blade(
            '<x-pajak-form::number name="rate" label="Rate" prefix="€" suffix="per hour" />',
        ));
    }

    public function testToggleRowWithDescription(): void
    {
        $this->assertMatchesHtmlSnapshot((string) $this->blade(
            '<x-pajak-form::toggle name="remind" label="Remind" description="After 3 days" :row="true" />',
        ));
    }

    public function testJoinedGroup(): void
    {
        $this->assertMatchesHtmlSnapshot((string) $this->blade(
            '<x-pajak-form::group :joined="true"><x-pajak-form::input name="city" /></x-pajak-form::group>',
        ));
    }
}
