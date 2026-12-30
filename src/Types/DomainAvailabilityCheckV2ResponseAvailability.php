<?php

namespace Apifreaks\Types;

enum DomainAvailabilityCheckV2ResponseAvailability: string
{
    case Available = "AVAILABLE";
    case Unavailable = "UNAVAILABLE";
    case Unknown = "UNKNOWN";
}
