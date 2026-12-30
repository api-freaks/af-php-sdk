<?php

namespace Apifreaks\Requests;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Types\DomainAvailabilityCheckV2RequestFormat;
use Apifreaks\Types\DomainAvailabilityCheckV2RequestSource;

class DomainAvailabilityCheckV2Request extends JsonSerializableType
{
    /**
     * @var string $apiKey Your API key
     */
    public string $apiKey;

    /**
     * @var ?value-of<DomainAvailabilityCheckV2RequestFormat> $format Format of the response: json or xml.
     */
    public ?string $format;

    /**
     * @var string $domain Domain name to check. Uppercase letters and surrounding spaces are accepted. A full URL or subdomain is reduced to the registrable domain, and internationalised names are returned in Punycode.
     */
    public string $domain;

    /**
     * @var ?value-of<DomainAvailabilityCheckV2RequestSource> $source Data source: dns (default) or whois. The value must be lowercase. whois can also return expiry_date and domain_status, and the two sources can disagree on availability itself: a name dns reports as AVAILABLE can be UNAVAILABLE in whois.
     */
    public ?string $source;

    /**
     * @param array{
     *   apiKey: string,
     *   domain: string,
     *   format?: ?value-of<DomainAvailabilityCheckV2RequestFormat>,
     *   source?: ?value-of<DomainAvailabilityCheckV2RequestSource>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->apiKey = $values['apiKey'];
        $this->format = $values['format'] ?? null;
        $this->domain = $values['domain'];
        $this->source = $values['source'] ?? null;
    }
}
