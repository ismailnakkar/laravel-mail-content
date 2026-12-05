<?php

declare(strict_types=1);

namespace MailContent;

/** @internal the package's own text rules, shared by its blocks and templates */
final class Text
{
    /** Bytes, not /u: an invalid UTF-8 sequence stays. */
    public static function oneLine(string $text): string
    {
        return trim((string)preg_replace('/\s+/', ' ', $text));
    }
}
