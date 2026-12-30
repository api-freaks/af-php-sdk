<?php

namespace Apifreaks\Types;

enum DomainAvailabilityCheckV2RequestSource: string
{
    case Dns = "dns";
    case Whois = "whois";
}
