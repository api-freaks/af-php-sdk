<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;

/**
 * Threat and anonymity profile of the IP address.
 */
class BulkEmailValidateV2ResponseEmailResponseItemAddressSecurity extends JsonSerializableType
{
    /**
     * @var ?int $threatScore Risk score of the IP address. Higher values mean higher security risk.
     */
    #[JsonProperty('threat_score')]
    public ?int $threatScore;

    /**
     * @var ?bool $isTor Whether the IP address is routed through the Tor network.
     */
    #[JsonProperty('is_tor')]
    public ?bool $isTor;

    /**
     * @var ?bool $isProxy Whether the IP address operates as a proxy server.
     */
    #[JsonProperty('is_proxy')]
    public ?bool $isProxy;

    /**
     * @var ?string $proxyType Type of proxy, for example `VPN`, `HTTP` or `SOCKS`. Included only when `is_proxy` is `true`, and not for every proxy.
     */
    #[JsonProperty('proxy_type')]
    public ?string $proxyType;

    /**
     * @var ?string $proxyProvider Service operating the proxy. Included only when `is_proxy` is `true`.
     */
    #[JsonProperty('proxy_provider')]
    public ?string $proxyProvider;

    /**
     * @var ?bool $isAnonymous Whether the IP address hides the identity of its user.
     */
    #[JsonProperty('is_anonymous')]
    public ?bool $isAnonymous;

    /**
     * @var ?bool $isKnownAttacker Whether the IP address is a confirmed malicious source.
     */
    #[JsonProperty('is_known_attacker')]
    public ?bool $isKnownAttacker;

    /**
     * @var ?bool $isSpam Whether the IP address is associated with sending spam.
     */
    #[JsonProperty('is_spam')]
    public ?bool $isSpam;

    /**
     * @var ?bool $isBot Whether the IP address belongs to a bot network.
     */
    #[JsonProperty('is_bot')]
    public ?bool $isBot;

    /**
     * @var ?bool $isCloudProvider Whether the IP address belongs to a cloud provider.
     */
    #[JsonProperty('is_cloud_provider')]
    public ?bool $isCloudProvider;

    /**
     * @var ?string $cloudProvider Name of the cloud or hosting provider. An empty string when there is none.
     */
    #[JsonProperty('cloud_provider')]
    public ?string $cloudProvider;

    /**
     * @param array{
     *   threatScore?: ?int,
     *   isTor?: ?bool,
     *   isProxy?: ?bool,
     *   proxyType?: ?string,
     *   proxyProvider?: ?string,
     *   isAnonymous?: ?bool,
     *   isKnownAttacker?: ?bool,
     *   isSpam?: ?bool,
     *   isBot?: ?bool,
     *   isCloudProvider?: ?bool,
     *   cloudProvider?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->threatScore = $values['threatScore'] ?? null;
        $this->isTor = $values['isTor'] ?? null;
        $this->isProxy = $values['isProxy'] ?? null;
        $this->proxyType = $values['proxyType'] ?? null;
        $this->proxyProvider = $values['proxyProvider'] ?? null;
        $this->isAnonymous = $values['isAnonymous'] ?? null;
        $this->isKnownAttacker = $values['isKnownAttacker'] ?? null;
        $this->isSpam = $values['isSpam'] ?? null;
        $this->isBot = $values['isBot'] ?? null;
        $this->isCloudProvider = $values['isCloudProvider'] ?? null;
        $this->cloudProvider = $values['cloudProvider'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
