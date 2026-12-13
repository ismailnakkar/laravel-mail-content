<?php

declare(strict_types=1);

namespace MailContent\Blocks;

final readonly class Link
{
    public function __construct(public string $text, public string $url) {}
}
