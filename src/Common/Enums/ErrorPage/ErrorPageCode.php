<?php

declare(strict_types=1);

namespace Pajak\Ui\Common\Enums\ErrorPage;

enum ErrorPageCode: int
{
    case NotFound = 404;
    case ServerError = 500;
    case Forbidden = 403;
    case Unauthorized = 401;
    case ServiceUnavailable = 503;

    public function colorKey(): string
    {
        return match ($this) {
            self::NotFound, self::ServiceUnavailable => 'blue',
            self::ServerError => 'red',
            self::Forbidden => 'amber',
            self::Unauthorized => 'neutral',
        };
    }

    public function ring(): string
    {
        return match ($this) {
            self::NotFound => 'hanging',
            self::ServerError => 'broken',
            self::Forbidden => 'closed',
            self::Unauthorized => 'spent',
            self::ServiceUnavailable => 'redrawn',
        };
    }
}
