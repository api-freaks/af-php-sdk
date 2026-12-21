<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;
use Apifreaks\Core\Types\ArrayType;

class AsnWhoisLookupResponseParsedWhoisResponse extends JsonSerializableType
{
    /**
     * @var bool $status
     */
    #[JsonProperty('status')]
    public bool $status;

    /**
     * @var string $whoisServer
     */
    #[JsonProperty('whois_server')]
    public string $whoisServer;

    /**
     * @var array<AsnWhoisLookupResponseParsedWhoisResponseAutNumsItem> $autNums
     */
    #[JsonProperty('aut_nums'), ArrayType([AsnWhoisLookupResponseParsedWhoisResponseAutNumsItem::class])]
    public array $autNums;

    /**
     * @var ?AsnWhoisLookupResponseParsedWhoisResponseOrganization $organization
     */
    #[JsonProperty('organization')]
    public ?AsnWhoisLookupResponseParsedWhoisResponseOrganization $organization;

    /**
     * @var array<AsnWhoisLookupResponseParsedWhoisResponseTechnicalContactsItem> $technicalContacts
     */
    #[JsonProperty('technical_contacts'), ArrayType([AsnWhoisLookupResponseParsedWhoisResponseTechnicalContactsItem::class])]
    public array $technicalContacts;

    /**
     * @var ?array<AsnWhoisLookupResponseParsedWhoisResponseAbuseContactsItem> $abuseContacts
     */
    #[JsonProperty('abuse_contacts'), ArrayType([AsnWhoisLookupResponseParsedWhoisResponseAbuseContactsItem::class])]
    public ?array $abuseContacts;

    /**
     * @var ?string $queryTime Timestamp when the WHOIS query was executed, in `YYYY-MM-DD HH:mm:ss` format — not ISO 8601 (no `T` separator, no milliseconds, no `Z`).
     */
    #[JsonProperty('query_time')]
    public ?string $queryTime;

    /**
     * @var ?string $rWhoisRawResponse Raw referral WHOIS (rwhois) text, when the registry delegates to a referral server.
     */
    #[JsonProperty('r_whois_raw_response')]
    public ?string $rWhoisRawResponse;

    /**
     * @var ?string $whoisRawResponse Unparsed raw WHOIS text, when returned separately from whoisResponse.
     */
    #[JsonProperty('whois_raw_response')]
    public ?string $whoisRawResponse;

    /**
     * @param array{
     *   status: bool,
     *   whoisServer: string,
     *   autNums: array<AsnWhoisLookupResponseParsedWhoisResponseAutNumsItem>,
     *   technicalContacts: array<AsnWhoisLookupResponseParsedWhoisResponseTechnicalContactsItem>,
     *   organization?: ?AsnWhoisLookupResponseParsedWhoisResponseOrganization,
     *   abuseContacts?: ?array<AsnWhoisLookupResponseParsedWhoisResponseAbuseContactsItem>,
     *   queryTime?: ?string,
     *   rWhoisRawResponse?: ?string,
     *   whoisRawResponse?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->status = $values['status'];
        $this->whoisServer = $values['whoisServer'];
        $this->autNums = $values['autNums'];
        $this->organization = $values['organization'] ?? null;
        $this->technicalContacts = $values['technicalContacts'];
        $this->abuseContacts = $values['abuseContacts'] ?? null;
        $this->queryTime = $values['queryTime'] ?? null;
        $this->rWhoisRawResponse = $values['rWhoisRawResponse'] ?? null;
        $this->whoisRawResponse = $values['whoisRawResponse'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
