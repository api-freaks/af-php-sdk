<?php

namespace Apifreaks\Types;

enum BulkDomainAvailabilityCheckV2RequestFormat: string
{
    case Json = "json";
    case Xml = "xml";
}
