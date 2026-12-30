<?php

namespace Apifreaks\Requests;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Types\DomainAvailabilitySuggestionsV2RequestFormat;
use Apifreaks\Types\DomainAvailabilitySuggestionsV2RequestSource;

class DomainAvailabilitySuggestionsV2Request extends JsonSerializableType
{
    /**
     * @var string $apiKey Your API key
     */
    public string $apiKey;

    /**
     * @var ?value-of<DomainAvailabilitySuggestionsV2RequestFormat> $format Format of the response: json or xml.
     */
    public ?string $format;

    /**
     * @var string $domain Domain name to check and build suggestions from. Uppercase letters and surrounding spaces are accepted. A full URL or subdomain is reduced to the registrable domain, and internationalised names are returned in Punycode.
     */
    public string $domain;

    /**
     * @var ?value-of<DomainAvailabilitySuggestionsV2RequestSource> $source Data source: dns (default) or whois. The value must be lowercase. whois can also return expiry_date and domain_status, and the two sources can disagree on availability itself: a name dns reports as AVAILABLE can be UNAVAILABLE in whois.
     */
    public ?string $source;

    /**
     * @var ?bool $sug Omit it, or send true, to get an array of suggested domains. Any other value (false, 0, an empty string) returns a single result for exactly the given domain.
     */
    public ?bool $sug;

    /**
     * @var ?int $count Number of suggestions, a whole number from 1 to 100. At least 5 are returned for lower values. 0, negative, decimal or non-numeric values and values over 100 return 400.
     */
    public ?int $count;

    /**
     * @param array{
     *   apiKey: string,
     *   domain: string,
     *   format?: ?value-of<DomainAvailabilitySuggestionsV2RequestFormat>,
     *   source?: ?value-of<DomainAvailabilitySuggestionsV2RequestSource>,
     *   sug?: ?bool,
     *   count?: ?int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->apiKey = $values['apiKey'];
        $this->format = $values['format'] ?? null;
        $this->domain = $values['domain'];
        $this->source = $values['source'] ?? null;
        $this->sug = $values['sug'] ?? null;
        $this->count = $values['count'] ?? null;
    }
}
