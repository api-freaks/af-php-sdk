<?php

namespace Apifreaks\Types;

enum DomainAvailabilityCheckV2RequestFormat: string
{
    case Json = "json";
    case Xml = "xml";
}
