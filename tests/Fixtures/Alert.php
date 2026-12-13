<?php

declare(strict_types=1);

namespace MailContent\Tests\Fixtures;

use MailContent\Audience;
use MailContent\Mail;

/** A sending package's enum of its staff alerts. */
enum Alert implements Mail
{
    case failed;

    public function audience(): Audience
    {
        return match ($this) {
            self::failed => Audience::staff,
        };
    }
}
