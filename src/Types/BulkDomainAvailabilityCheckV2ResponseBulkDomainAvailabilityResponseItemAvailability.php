<?php

namespace Apifreaks\Types;

enum BulkDomainAvailabilityCheckV2ResponseBulkDomainAvailabilityResponseItemAvailability: string
{
    case Available = "AVAILABLE";
    case Unavailable = "UNAVAILABLE";
    case Unknown = "UNKNOWN";
}
