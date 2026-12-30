<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;
use Apifreaks\Core\Types\ArrayType;

/**
 * Returned when `sug` is omitted or `true`: the suggested domains.
 */
class DomainAvailabilitySuggestionsV2ResponseDomainAvailableResponse extends JsonSerializableType
{
    /**
     * @var array<DomainAvailabilitySuggestionsV2ResponseDomainAvailableResponseDomainAvailableResponseItem> $domainAvailableResponse
     */
    #[JsonProperty('domain_available_response'), ArrayType([DomainAvailabilitySuggestionsV2ResponseDomainAvailableResponseDomainAvailableResponseItem::class])]
    public array $domainAvailableResponse;

    /**
     * @param array{
     *   domainAvailableResponse: array<DomainAvailabilitySuggestionsV2ResponseDomainAvailableResponseDomainAvailableResponseItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->domainAvailableResponse = $values['domainAvailableResponse'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
