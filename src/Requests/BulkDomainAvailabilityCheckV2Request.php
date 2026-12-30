<?php

namespace Apifreaks\Requests;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Types\BulkDomainAvailabilityCheckV2RequestFormat;
use Apifreaks\Types\BulkDomainAvailabilityCheckV2RequestSource;
use Apifreaks\Core\Json\JsonProperty;
use Apifreaks\Core\Types\ArrayType;

class BulkDomainAvailabilityCheckV2Request extends JsonSerializableType
{
    /**
     * @var string $apiKey Your API key
     */
    public string $apiKey;

    /**
     * @var ?value-of<BulkDomainAvailabilityCheckV2RequestFormat> $format Format of the response: json or xml.
     */
    public ?string $format;

    /**
     * @var ?value-of<BulkDomainAvailabilityCheckV2RequestSource> $source Data source: dns (default) or whois. whois can also return expiry_date and domain_status, and the two sources can disagree on availability itself: a name dns reports as AVAILABLE can be UNAVAILABLE in whois.
     */
    public ?string $source;

    /**
     * @var array<string> $domainNames List of domain names to check. Maximum 100 domains per request.
     */
    #[JsonProperty('domainNames'), ArrayType(['string'])]
    public array $domainNames;

    /**
     * @param array{
     *   apiKey: string,
     *   domainNames: array<string>,
     *   format?: ?value-of<BulkDomainAvailabilityCheckV2RequestFormat>,
     *   source?: ?value-of<BulkDomainAvailabilityCheckV2RequestSource>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->apiKey = $values['apiKey'];
        $this->format = $values['format'] ?? null;
        $this->source = $values['source'] ?? null;
        $this->domainNames = $values['domainNames'];
    }
}
