<?php

namespace Apifreaks\Types;

enum EmailValidateV2RequestFormat: string
{
    case Json = "json";
    case Xml = "xml";
}
