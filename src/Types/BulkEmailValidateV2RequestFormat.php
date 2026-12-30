<?php

namespace Apifreaks\Types;

enum BulkEmailValidateV2RequestFormat: string
{
    case Json = "json";
    case Xml = "xml";
}
