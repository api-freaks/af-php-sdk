<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;
use Apifreaks\Core\Types\ArrayType;

/**
 * DNS records of the email domain. Left out when the domain publishes neither an MX nor an A record, and for a malformed address.
 */
class BulkEmailValidateV2ResponseEmailResponseItemDns extends JsonSerializableType
{
    /**
     * @var ?array<string> $mxRecord Every mail host at the domain's lowest MX preference, not just one. Hostnames keep their trailing dot. `["."]` means the domain publishes a null MX and accepts no mail at all. Left out when the domain has no MX record: check `aRecord` in that case.
     */
    #[JsonProperty('mxRecord'), ArrayType(['string'])]
    public ?array $mxRecord;

    /**
     * @var ?array<string> $aRecord IPv4 addresses from the A records of the domain. Returned when the domain has no MX record but does resolve.
     */
    #[JsonProperty('aRecord'), ArrayType(['string'])]
    public ?array $aRecord;

    /**
     * @param array{
     *   mxRecord?: ?array<string>,
     *   aRecord?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->mxRecord = $values['mxRecord'] ?? null;
        $this->aRecord = $values['aRecord'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
