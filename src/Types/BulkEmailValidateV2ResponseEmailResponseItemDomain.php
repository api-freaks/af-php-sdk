<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;

/**
 * Domain of the email address, with its reputation flags.
 */
class BulkEmailValidateV2ResponseEmailResponseItemDomain extends JsonSerializableType
{
    /**
     * @var string $name Domain part of the email address.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var bool $validDomain Whether the domain resolves and is set up for mail.
     */
    #[JsonProperty('validDomain')]
    public bool $validDomain;

    /**
     * @var ?bool $disposable Whether the domain belongs to a known temporary or disposable email provider. Left out when no domain can be read from the address.
     */
    #[JsonProperty('disposable')]
    public ?bool $disposable;

    /**
     * @var ?bool $spam Whether the domain is listed in spam databases. Left out when no domain can be read from the address.
     */
    #[JsonProperty('spam')]
    public ?bool $spam;

    /**
     * @var ?bool $free Whether the domain is a free or consumer email provider. Left out when no domain can be read from the address.
     */
    #[JsonProperty('free')]
    public ?bool $free;

    /**
     * @var bool $alias Whether the domain is an alias service, for example duck.com, SimpleLogin or addy.io, that forwards mail to a real, lasting inbox under a different address. An alias domain is not reported as `disposable`.
     */
    #[JsonProperty('alias')]
    public bool $alias;

    /**
     * @var ?value-of<BulkEmailValidateV2ResponseEmailResponseItemDomainAliasType> $aliasType Returned only when `alias` is `true`. `free`: anyone can create aliases at this service for free. `premium`: the service needs a paid plan for aliases, or offers both free and paid plans.
     */
    #[JsonProperty('aliasType')]
    public ?string $aliasType;

    /**
     * @param array{
     *   name: string,
     *   validDomain: bool,
     *   alias: bool,
     *   disposable?: ?bool,
     *   spam?: ?bool,
     *   free?: ?bool,
     *   aliasType?: ?value-of<BulkEmailValidateV2ResponseEmailResponseItemDomainAliasType>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->validDomain = $values['validDomain'];
        $this->disposable = $values['disposable'] ?? null;
        $this->spam = $values['spam'] ?? null;
        $this->free = $values['free'] ?? null;
        $this->alias = $values['alias'];
        $this->aliasType = $values['aliasType'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
