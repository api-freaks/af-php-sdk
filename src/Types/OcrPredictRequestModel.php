<?php

namespace Apifreaks\Types;

enum OcrPredictRequestModel: string
{
    case OcrV1 = "ocr-v1";
    case MiniOcrV1 = "mini-ocr-v1";
}
