<?php

namespace Apifreaks\Types;

enum DomainAvailabilitySuggestionsV2ResponseAvailabilityAvailability: string
{
    case Available = "AVAILABLE";
    case Unavailable = "UNAVAILABLE";
    case Unknown = "UNKNOWN";
}
