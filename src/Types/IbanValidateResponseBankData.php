<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;

/**
 * Object contains Bank and BIC details.
 */
class IbanValidateResponseBankData extends JsonSerializableType
{
    /**
     * @var ?string $bic SWIFT/BIC code extracted from IBAN for some countries.
     */
    #[JsonProperty('bic')]
    public ?string $bic;

    /**
     * @var ?string $bank Bank name extracted from IBAN for some countries.
     */
    #[JsonProperty('bank')]
    public ?string $bank;

    /**
     * @var ?string $bankCode Bank code extracted from IBAN for some countries.
     */
    #[JsonProperty('bank_code')]
    public ?string $bankCode;

    /**
     * @var ?string $branchCode Branch code extracted from IBAN for some countries.
     */
    #[JsonProperty('branch_code')]
    public ?string $branchCode;

    /**
     * @var ?string $country Country name extracted from IBAN.
     */
    #[JsonProperty('country')]
    public ?string $country;

    /**
     * @var string $countryIso2 Alpha-2 standard country code extracted from IBAN.
     */
    #[JsonProperty('country_iso2')]
    public string $countryIso2;

    /**
     * @var ?string $city City / branch name for respective bank extracted from IBAN for some countries.
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $address Bank branch address extracted from IBAN
     */
    #[JsonProperty('address')]
    public ?string $address;

    /**
     * @var ?string $account Account number extracted from IBAN
     */
    #[JsonProperty('account')]
    public ?string $account;

    /**
     * @var ?bool $sepa Indicates whether given IBAN country supports Single Euro Payments Area (SEPA)
     */
    #[JsonProperty('sepa')]
    public ?bool $sepa;

    /**
     * @var ?string $branchName Name of the branch or office. Null when not resolvable.
     */
    #[JsonProperty('branch_name')]
    public ?string $branchName;

    /**
     * @var ?string $institType Type of institution: "FIIN" (financial institution) or "NFIN" (non-financial institution). Null when not resolvable.
     */
    #[JsonProperty('instit_type')]
    public ?string $institType;

    /**
     * @var ?string $postalCode Postal/ZIP code of the bank branch. Null when not resolvable.
     */
    #[JsonProperty('postal_code')]
    public ?string $postalCode;

    /**
     * @param array{
     *   countryIso2: string,
     *   bic?: ?string,
     *   bank?: ?string,
     *   bankCode?: ?string,
     *   branchCode?: ?string,
     *   country?: ?string,
     *   city?: ?string,
     *   address?: ?string,
     *   account?: ?string,
     *   sepa?: ?bool,
     *   branchName?: ?string,
     *   institType?: ?string,
     *   postalCode?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->bic = $values['bic'] ?? null;
        $this->bank = $values['bank'] ?? null;
        $this->bankCode = $values['bankCode'] ?? null;
        $this->branchCode = $values['branchCode'] ?? null;
        $this->country = $values['country'] ?? null;
        $this->countryIso2 = $values['countryIso2'];
        $this->city = $values['city'] ?? null;
        $this->address = $values['address'] ?? null;
        $this->account = $values['account'] ?? null;
        $this->sepa = $values['sepa'] ?? null;
        $this->branchName = $values['branchName'] ?? null;
        $this->institType = $values['institType'] ?? null;
        $this->postalCode = $values['postalCode'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
