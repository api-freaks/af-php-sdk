<?php

namespace Apifreaks\Requests;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Types\EmailValidateV2RequestFormat;
use Apifreaks\Core\Json\JsonProperty;

class EmailValidateV2Request extends JsonSerializableType
{
    /**
     * @var string $apiKey Your API key
     */
    public string $apiKey;

    /**
     * @var ?value-of<EmailValidateV2RequestFormat> $format Response format: json or xml. Any other value returns a 406.
     */
    public ?string $format;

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
     *   apiKey: string,
     *   email: string,
     *   format?: ?value-of<EmailValidateV2RequestFormat>,
     *   name?: ?string,
     *   ip?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->apiKey = $values['apiKey'];
        $this->format = $values['format'] ?? null;
        $this->email = $values['email'];
        $this->name = $values['name'] ?? null;
        $this->ip = $values['ip'] ?? null;
    }
}
