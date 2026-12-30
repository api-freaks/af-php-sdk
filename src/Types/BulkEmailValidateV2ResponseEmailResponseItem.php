<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;

/**
 * Validation result for one email address.
 */
class BulkEmailValidateV2ResponseEmailResponseItem extends JsonSerializableType
{
    /**
     * @var bool $success Whether the validation finished. `false` when it could not be completed, for example on a timeout. The response is then still a 200, without `riskScore` and `riskLevel`.
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @var string $email The email address submitted for validation, as sent.
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var ?string $name The label sent in the request. Returned only when a `name` was sent.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var value-of<BulkEmailValidateV2ResponseEmailResponseItemStatus> $status Deliverability assessment, always one of five values. `valid`: the mail server accepted the mailbox. `accept_all`: the server accepted the address, but the domain accepts every address, so the mailbox itself is unconfirmed. `invalid`: the address cannot receive mail. `risky`: the mailbox exists but delivery is likely to fail. `unknown`: no definite answer could be obtained, for example when the server asked to try again later or would not talk to the verifier.
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var bool $validSyntax Whether the address is well-formed (RFC 5322). When `false`, `status` is always `invalid` and `reason` is `invalid_email` or `invalid_domain`.
     */
    #[JsonProperty('validSyntax')]
    public bool $validSyntax;

    /**
     * @var value-of<BulkEmailValidateV2ResponseEmailResponseItemReason> $reason A fixed code for the outcome, always present. Branch on it rather than showing it to people. `accepted_email`: the mailbox was accepted, with status `valid`, or `accept_all` when the domain is catch-all. `rejected_email`: the mail server rejected the mailbox, status `invalid`. `invalid_email`: the address is malformed, for example a doubled @ sign, a space or a trailing dot, status `invalid`. `invalid_domain`: the domain is not a real domain name, has no MX record or accepts no mail, status `invalid`. `mailbox_full`: the mailbox is full, status `risky`. `greylisted`: the server asked the verifier to try again later, status `unknown`, and a later check often succeeds. `unavailable_smtp`: the mail server would not talk to the verifier, status `unknown`. `timeout`: the check could not finish in time. With status `unknown`, try the address again. With status `accept_all`, the domain accepts mail but the mailbox could not be confirmed in time, for example at a catch-all free provider such as Yahoo, and checking again shortly after usually gives `valid` or `invalid`. `unknown`: the outcome could not be determined, status `unknown`.
     */
    #[JsonProperty('reason')]
    public string $reason;

    /**
     * @var ?string $message A sentence for the outcome, meant for display. Left out when `status` is `valid`. The wording may change, so base logic on `status` and `reason`, not on this text.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?int $riskScore How risky it is to accept this address, from 0 (lowest risk) to 100 (highest). It combines the verification result, the domain's reputation (disposable, spam, alias service, free provider), whether it is a role account and, if `ip` is sent, the reputation of that IP address. Left out when `success` is `false`: treat a missing score as unknown, not as low risk.
     */
    #[JsonProperty('riskScore')]
    public ?int $riskScore;

    /**
     * @var ?value-of<BulkEmailValidateV2ResponseEmailResponseItemRiskLevel> $riskLevel Band for `riskScore`, sent exactly when `riskScore` is. Branch on this rather than on fixed score numbers, since the cut-offs may be tuned. `low`: 0 to 29. `medium`: 30 to 69. `high`: 70 to 100.
     */
    #[JsonProperty('riskLevel')]
    public ?string $riskLevel;

    /**
     * @var ?BulkEmailValidateV2ResponseEmailResponseItemDomain $domain Domain of the email address, with its reputation flags.
     */
    #[JsonProperty('domain')]
    public ?BulkEmailValidateV2ResponseEmailResponseItemDomain $domain;

    /**
     * @var ?BulkEmailValidateV2ResponseEmailResponseItemAccount $account Mailbox-level signals. Left out for a malformed address.
     */
    #[JsonProperty('account')]
    public ?BulkEmailValidateV2ResponseEmailResponseItemAccount $account;

    /**
     * @var ?BulkEmailValidateV2ResponseEmailResponseItemDns $dns DNS records of the email domain. Left out when the domain publishes neither an MX nor an A record, and for a malformed address.
     */
    #[JsonProperty('dns')]
    public ?BulkEmailValidateV2ResponseEmailResponseItemDns $dns;

    /**
     * @var ?string $ip The IP address sent in the request. Returned only when an `ip` was sent.
     */
    #[JsonProperty('ip')]
    public ?string $ip;

    /**
     * @var ?BulkEmailValidateV2ResponseEmailResponseItemAddress $address Geolocation and security data for the IP address. Returned only when an `ip` was sent. An invalid or reserved IP returns only `validIpAddress`, set to `false`.
     */
    #[JsonProperty('address')]
    public ?BulkEmailValidateV2ResponseEmailResponseItemAddress $address;

    /**
     * @param array{
     *   success: bool,
     *   email: string,
     *   status: value-of<BulkEmailValidateV2ResponseEmailResponseItemStatus>,
     *   validSyntax: bool,
     *   reason: value-of<BulkEmailValidateV2ResponseEmailResponseItemReason>,
     *   name?: ?string,
     *   message?: ?string,
     *   riskScore?: ?int,
     *   riskLevel?: ?value-of<BulkEmailValidateV2ResponseEmailResponseItemRiskLevel>,
     *   domain?: ?BulkEmailValidateV2ResponseEmailResponseItemDomain,
     *   account?: ?BulkEmailValidateV2ResponseEmailResponseItemAccount,
     *   dns?: ?BulkEmailValidateV2ResponseEmailResponseItemDns,
     *   ip?: ?string,
     *   address?: ?BulkEmailValidateV2ResponseEmailResponseItemAddress,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->success = $values['success'];
        $this->email = $values['email'];
        $this->name = $values['name'] ?? null;
        $this->status = $values['status'];
        $this->validSyntax = $values['validSyntax'];
        $this->reason = $values['reason'];
        $this->message = $values['message'] ?? null;
        $this->riskScore = $values['riskScore'] ?? null;
        $this->riskLevel = $values['riskLevel'] ?? null;
        $this->domain = $values['domain'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->dns = $values['dns'] ?? null;
        $this->ip = $values['ip'] ?? null;
        $this->address = $values['address'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
