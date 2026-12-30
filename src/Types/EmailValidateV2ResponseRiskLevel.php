<?php

namespace Apifreaks\Types;

enum EmailValidateV2ResponseRiskLevel: string
{
    case Low = "low";
    case Medium = "medium";
    case High = "high";
}
