<?php

namespace Apifreaks\Types;

enum BulkDomainAvailabilityCheckV2RequestSource: string
{
    case Dns = "dns";
    case Whois = "whois";
}
