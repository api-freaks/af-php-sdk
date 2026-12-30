<?php

namespace Apifreaks\Types;

enum DomainAvailabilitySuggestionsV2ResponseDomainAvailableResponseDomainAvailableResponseItemAvailability: string
{
    case Available = "AVAILABLE";
    case Unavailable = "UNAVAILABLE";
    case Unknown = "UNKNOWN";
}
