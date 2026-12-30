<?php

namespace Apifreaks\Types;

enum BulkEmailValidateV2ResponseEmailResponseItemStatus: string
{
    case Valid = "valid";
    case AcceptAll = "accept_all";
    case Invalid = "invalid";
    case Risky = "risky";
    case Unknown = "unknown";
}
