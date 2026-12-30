<?php

namespace Apifreaks\Types;

enum BulkEmailValidateV2ResponseEmailResponseItemRiskLevel: string
{
    case Low = "low";
    case Medium = "medium";
    case High = "high";
}
