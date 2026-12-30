<?php

namespace Apifreaks\Requests;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Types\OcrPredictRequestModel;
use Apifreaks\Utils\File;

class OcrPredictRequest extends JsonSerializableType
{
    /**
     * @var string $apiKey Your API key
     */
    public string $apiKey;

    /**
     * @var value-of<OcrPredictRequestModel> $model `ocr-v1` is the general model for documents and photos (250 credits per request). `mini-ocr-v1` reads text CAPTCHAs (150 credits per request) and does not take PDFs, `page_range` or `zone`.
     */
    public string $model;

    /**
     * @var ?string $url URL of the image or PDF to read. Required when no `file` is sent.
     */
    public ?string $url;

    /**
     * @var ?string $pageRange The pages of a PDF to read, as single pages, ranges or both separated by commas, such as `1,3,5-10`, or `allpages`. Only for PDFs sent to `ocr-v1`.
     */
    public ?string $pageRange;

    /**
     * @var ?string $zone The areas of a single image to read, in pixels, as `top:left:height:width` from the top-left corner. Separate several zones with commas. Only for single images sent to `ocr-v1`.
     */
    public ?string $zone;

    /**
     * @var ?int $newLine Set to 1 to split the text of each file into one string per line.
     */
    public ?int $newLine;

    /**
     * @var ?File $file
     */
    public ?File $file;

    /**
     * @param array{
     *   apiKey: string,
     *   model: value-of<OcrPredictRequestModel>,
     *   url?: ?string,
     *   pageRange?: ?string,
     *   zone?: ?string,
     *   newLine?: ?int,
     *   file?: ?File,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->apiKey = $values['apiKey'];
        $this->model = $values['model'];
        $this->url = $values['url'] ?? null;
        $this->pageRange = $values['pageRange'] ?? null;
        $this->zone = $values['zone'] ?? null;
        $this->newLine = $values['newLine'] ?? null;
        $this->file = $values['file'] ?? null;
    }
}
