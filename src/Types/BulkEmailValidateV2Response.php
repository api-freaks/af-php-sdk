<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;
use Apifreaks\Core\Types\ArrayType;

/**
 * Wrapper with one result per entry.
 */
class BulkEmailValidateV2Response extends JsonSerializableType
{
    /**
     * @var array<BulkEmailValidateV2ResponseEmailResponseItem> $emailResponse Array of results, one per entry, in the same order as the request. Each has the same fields as the Email Checker API response.
     */
    #[JsonProperty('emailResponse'), ArrayType([BulkEmailValidateV2ResponseEmailResponseItem::class])]
    public array $emailResponse;

    /**
     * @param array{
     *   emailResponse: array<BulkEmailValidateV2ResponseEmailResponseItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->emailResponse = $values['emailResponse'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
