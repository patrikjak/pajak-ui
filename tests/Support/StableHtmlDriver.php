<?php

declare(strict_types=1);

namespace Pajak\Ui\Tests\Support;

use Spatie\Snapshots\Drivers\HtmlDriver;

/**
 * libxml versions disagree on how non-ASCII text is read and written, so both sides are normalized.
 */
final class StableHtmlDriver extends HtmlDriver
{
    public function serialize(mixed $data): string
    {
        if (is_string($data)) {
            $data = mb_encode_numericentity($data, [0x80, 0x10FFFF, 0, 0x1FFFFF], 'UTF-8');
        }

        return preg_replace_callback(
            '/&(?!(?:amp|lt|gt|quot);)(?:#\d+|#x[\da-f]+|[a-z][a-z\d]*);/i',
            static fn (array $matches): string => html_entity_decode($matches[0], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            parent::serialize($data),
        );
    }
}
