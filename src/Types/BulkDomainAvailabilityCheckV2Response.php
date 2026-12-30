<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;
use Apifreaks\Core\Types\ArrayType;

class BulkDomainAvailabilityCheckV2Response extends JsonSerializableType
{
    /**
     * @var array<BulkDomainAvailabilityCheckV2ResponseBulkDomainAvailabilityResponseItem> $bulkDomainAvailabilityResponse One result per distinct entry, in no guaranteed order.
     */
    #[JsonProperty('bulk_domain_availability_response'), ArrayType([BulkDomainAvailabilityCheckV2ResponseBulkDomainAvailabilityResponseItem::class])]
    public array $bulkDomainAvailabilityResponse;

    /**
     * @param array{
     *   bulkDomainAvailabilityResponse: array<BulkDomainAvailabilityCheckV2ResponseBulkDomainAvailabilityResponseItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->bulkDomainAvailabilityResponse = $values['bulkDomainAvailabilityResponse'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
