<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;

/**
 * Geolocation and security data for the IP address. Returned only when an `ip` was sent. An invalid or reserved IP returns only `validIpAddress`, set to `false`.
 */
class EmailValidateV2ResponseAddress extends JsonSerializableType
{
    /**
     * @var ?bool $validIpAddress Whether the IP address was recognized by the geolocation provider. `false` for an invalid or reserved IP, which is still a 200 response.
     */
    #[JsonProperty('validIpAddress')]
    public ?bool $validIpAddress;

    /**
     * @var ?EmailValidateV2ResponseAddressLocation $location Geolocation data for the IP address.
     */
    #[JsonProperty('location')]
    public ?EmailValidateV2ResponseAddressLocation $location;

    /**
     * @var ?EmailValidateV2ResponseAddressSecurity $security Threat and anonymity profile of the IP address.
     */
    #[JsonProperty('security')]
    public ?EmailValidateV2ResponseAddressSecurity $security;

    /**
     * @param array{
     *   validIpAddress?: ?bool,
     *   location?: ?EmailValidateV2ResponseAddressLocation,
     *   security?: ?EmailValidateV2ResponseAddressSecurity,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->validIpAddress = $values['validIpAddress'] ?? null;
        $this->location = $values['location'] ?? null;
        $this->security = $values['security'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
