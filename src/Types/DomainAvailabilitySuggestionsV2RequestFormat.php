<?php

namespace Apifreaks\Types;

enum DomainAvailabilitySuggestionsV2RequestFormat: string
{
    case Json = "json";
    case Xml = "xml";
}
