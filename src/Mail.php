<?php

declare(strict_types=1);

namespace MailContent;

use UnitEnum;

/**
 * Which mail a Content is: a case of the sending package's own enum, such as Withdrawals\Enums\Alert::failed. Only an
 * enum can implement it, and the enum says who each of its mails is for.
 */
interface Mail extends UnitEnum
{
    /** Who this mail is for. */
    public function audience(): Audience;
}
