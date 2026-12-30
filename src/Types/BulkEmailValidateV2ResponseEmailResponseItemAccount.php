<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;

/**
 * Mailbox-level signals. Left out for a malformed address.
 */
class BulkEmailValidateV2ResponseEmailResponseItemAccount extends JsonSerializableType
{
    /**
     * @var bool $role Whether the address is role-based, for example `admin@`, `support@`, `sales@`, `info@` or `contact@`.
     */
    #[JsonProperty('role')]
    public bool $role;

    /**
     * @var ?bool $fullMailBox Whether the mailbox is full. Returned only when the mail server response makes it clear.
     */
    #[JsonProperty('fullMailBox')]
    public ?bool $fullMailBox;

    /**
     * @param array{
     *   role: bool,
     *   fullMailBox?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->role = $values['role'];
        $this->fullMailBox = $values['fullMailBox'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
