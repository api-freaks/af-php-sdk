<?php

namespace Apifreaks\Types;

enum BulkEmailValidateV2ResponseEmailResponseItemReason: string
{
    case AcceptedEmail = "accepted_email";
    case RejectedEmail = "rejected_email";
    case InvalidEmail = "invalid_email";
    case InvalidDomain = "invalid_domain";
    case MailboxFull = "mailbox_full";
    case Greylisted = "greylisted";
    case UnavailableSmtp = "unavailable_smtp";
    case Timeout = "timeout";
    case Unknown = "unknown";
}
