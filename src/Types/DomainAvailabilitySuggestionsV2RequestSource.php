<?php

namespace Apifreaks\Types;

enum DomainAvailabilitySuggestionsV2RequestSource: string
{
    case Dns = "dns";
    case Whois = "whois";
}
