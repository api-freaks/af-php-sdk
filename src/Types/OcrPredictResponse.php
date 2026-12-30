<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;
use Apifreaks\Core\Types\ArrayType;
use Apifreaks\Core\Types\Union;

/**
 * The text read from the files sent.
 */
class OcrPredictResponse extends JsonSerializableType
{
    /**
     * @var array<(
     *    string
     *   |array<string>
     * )> $ocrText One entry for each image, page, file or zone sent, in the order sent. By default each entry is a string, with line breaks as \n and tables as HTML. With new_line=1 each entry is an array of strings, one for each line. For a text CAPTCHA the string is the code.
     */
    #[JsonProperty('OCRText'), ArrayType([new Union('string', ['string'])])]
    public array $ocrText;

    /**
     * @param array{
     *   ocrText: array<(
     *    string
     *   |array<string>
     * )>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->ocrText = $values['ocrText'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
