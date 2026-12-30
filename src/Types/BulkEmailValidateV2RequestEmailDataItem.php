<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;

/**
 * One email entry in the bulk request.
 */
class BulkEmailValidateV2RequestEmailDataItem extends JsonSerializableType
{
    /**
     * @var string $email The email address to check. A malformed address is not an error: it returns a 200 with `validSyntax` set to `false`.
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var ?string $name Optional label for record tracking, returned with the result.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $ip Optional IP address, IPv4 or IPv6, for geolocation and security data. Recommended: without it the risk score has no IP reputation in it.
     */
    #[JsonProperty('ip')]
    public ?string $ip;

    /**
     * @param array{
     *   email: string,
     *   name?: ?string,
     *   ip?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->email = $values['email'];
        $this->name = $values['name'] ?? null;
        $this->ip = $values['ip'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
