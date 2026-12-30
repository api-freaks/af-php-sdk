<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;

/**
 * Geolocation and security data for the IP address. Returned only when an `ip` was sent. An invalid or reserved IP returns only `validIpAddress`, set to `false`.
 */
class BulkEmailValidateV2ResponseEmailResponseItemAddress extends JsonSerializableType
{
    /**
     * @var ?bool $validIpAddress Whether the IP address was recognized by the geolocation provider. `false` for an invalid or reserved IP, which is still a 200 response.
     */
    #[JsonProperty('validIpAddress')]
    public ?bool $validIpAddress;

    /**
     * @var ?BulkEmailValidateV2ResponseEmailResponseItemAddressLocation $location Geolocation data for the IP address.
     */
    #[JsonProperty('location')]
    public ?BulkEmailValidateV2ResponseEmailResponseItemAddressLocation $location;

    /**
     * @var ?BulkEmailValidateV2ResponseEmailResponseItemAddressSecurity $security Threat and anonymity profile of the IP address.
     */
    #[JsonProperty('security')]
    public ?BulkEmailValidateV2ResponseEmailResponseItemAddressSecurity $security;

    /**
     * @param array{
     *   validIpAddress?: ?bool,
     *   location?: ?BulkEmailValidateV2ResponseEmailResponseItemAddressLocation,
     *   security?: ?BulkEmailValidateV2ResponseEmailResponseItemAddressSecurity,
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
