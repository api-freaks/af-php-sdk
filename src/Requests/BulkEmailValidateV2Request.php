<?php

namespace Apifreaks\Requests;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Types\BulkEmailValidateV2RequestFormat;
use Apifreaks\Types\BulkEmailValidateV2RequestEmailDataItem;
use Apifreaks\Core\Json\JsonProperty;
use Apifreaks\Core\Types\ArrayType;

class BulkEmailValidateV2Request extends JsonSerializableType
{
    /**
     * @var string $apiKey Your API key
     */
    public string $apiKey;

    /**
     * @var ?value-of<BulkEmailValidateV2RequestFormat> $format Response format: json or xml. Any other value returns a 406.
     */
    public ?string $format;

    /**
     * @var array<BulkEmailValidateV2RequestEmailDataItem> $emailData Entries to check, from 1 to 100 per request. A null entry, or an entry with a missing or blank `email`, rejects the whole request with a 400.
     */
    #[JsonProperty('emailData'), ArrayType([BulkEmailValidateV2RequestEmailDataItem::class])]
    public array $emailData;

    /**
     * @param array{
     *   apiKey: string,
     *   emailData: array<BulkEmailValidateV2RequestEmailDataItem>,
     *   format?: ?value-of<BulkEmailValidateV2RequestFormat>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->apiKey = $values['apiKey'];
        $this->format = $values['format'] ?? null;
        $this->emailData = $values['emailData'];
    }
}
