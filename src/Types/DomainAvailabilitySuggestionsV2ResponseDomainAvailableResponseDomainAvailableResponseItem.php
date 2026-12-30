<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;
use DateTime;
use Apifreaks\Core\Types\Date;
use Apifreaks\Core\Types\ArrayType;

class DomainAvailabilitySuggestionsV2ResponseDomainAvailableResponseDomainAvailableResponseItem extends JsonSerializableType
{
    /**
     * @var string $domain The domain that was checked. Internationalised names are returned in Punycode.
     */
    #[JsonProperty('domain')]
    public string $domain;

    /**
     * @var value-of<DomainAvailabilitySuggestionsV2ResponseDomainAvailableResponseDomainAvailableResponseItemAvailability> $availability AVAILABLE: the domain can be registered. UNAVAILABLE: it cannot. UNKNOWN: availability could not be determined.
     */
    #[JsonProperty('availability')]
    public string $availability;

    /**
     * @var ?value-of<DomainAvailabilitySuggestionsV2ResponseDomainAvailableResponseDomainAvailableResponseItemLifecycleStage> $lifecycleStage Where an UNAVAILABLE domain is in its lifecycle. Absent when availability is AVAILABLE or UNKNOWN. `expired`, `redemption` and `pending_delete` are reported only with `source=whois`.
     */
    #[JsonProperty('lifecycle_stage')]
    public ?string $lifecycleStage;

    /**
     * @var ?DateTime $expiryDate Expiry date (YYYY-MM-DD) from the live WHOIS record, or the registry date when the registrar gives none. Left out when the record has none. Only with `source=whois`.
     */
    #[JsonProperty('expiry_date'), Date(Date::TYPE_DATE)]
    public ?DateTime $expiryDate;

    /**
     * @var ?array<string> $domainStatus Status codes from the registrar and the registry together, in lowercase, for example clienttransferprohibited, redemptionperiod or pendingdelete. Left out when the record has none. Only with `source=whois`.
     */
    #[JsonProperty('domain_status'), ArrayType(['string'])]
    public ?array $domainStatus;

    /**
     * @var ?string $message `Restricted` is returned when the registry WHOIS reports the name as reserved or blocked.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @param array{
     *   domain: string,
     *   availability: value-of<DomainAvailabilitySuggestionsV2ResponseDomainAvailableResponseDomainAvailableResponseItemAvailability>,
     *   lifecycleStage?: ?value-of<DomainAvailabilitySuggestionsV2ResponseDomainAvailableResponseDomainAvailableResponseItemLifecycleStage>,
     *   expiryDate?: ?DateTime,
     *   domainStatus?: ?array<string>,
     *   message?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->domain = $values['domain'];
        $this->availability = $values['availability'];
        $this->lifecycleStage = $values['lifecycleStage'] ?? null;
        $this->expiryDate = $values['expiryDate'] ?? null;
        $this->domainStatus = $values['domainStatus'] ?? null;
        $this->message = $values['message'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
