<?php

namespace Apifreaks\Types;

enum EmailValidateV2ResponseStatus: string
{
    case Valid = "valid";
    case AcceptAll = "accept_all";
    case Invalid = "invalid";
    case Risky = "risky";
    case Unknown = "unknown";
}
