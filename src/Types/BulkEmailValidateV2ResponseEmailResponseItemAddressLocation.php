<?php

namespace Apifreaks\Types;

use Apifreaks\Core\Json\JsonSerializableType;
use Apifreaks\Core\Json\JsonProperty;

/**
 * Geolocation data for the IP address.
 */
class BulkEmailValidateV2ResponseEmailResponseItemAddressLocation extends JsonSerializableType
{
    /**
     * @var ?string $city City or municipality of the IP address.
     */
    #[JsonProperty('city')]
    public ?string $city;

    /**
     * @var ?string $district District, neighborhood or sub-municipal division. Not included for every IP.
     */
    #[JsonProperty('district')]
    public ?string $district;

    /**
     * @var ?string $zipcode Postal or ZIP code of the location.
     */
    #[JsonProperty('zipcode')]
    public ?string $zipcode;

    /**
     * @var ?string $stateProv State, province or first-level administrative division.
     */
    #[JsonProperty('state_prov')]
    public ?string $stateProv;

    /**
     * @var ?string $countryName Common country name in English.
     */
    #[JsonProperty('country_name')]
    public ?string $countryName;

    /**
     * @var ?string $countryNameOfficial Official country name.
     */
    #[JsonProperty('country_name_official')]
    public ?string $countryNameOfficial;

    /**
     * @var ?string $countryCode2 Two-letter country code (ISO 3166-1 alpha-2).
     */
    #[JsonProperty('country_code2')]
    public ?string $countryCode2;

    /**
     * @var ?string $countryCode3 Three-letter country code (ISO 3166-1 alpha-3).
     */
    #[JsonProperty('country_code3')]
    public ?string $countryCode3;

    /**
     * @var ?string $continentName Continent name.
     */
    #[JsonProperty('continent_name')]
    public ?string $continentName;

    /**
     * @var ?string $continentCode Two-letter continent code.
     */
    #[JsonProperty('continent_code')]
    public ?string $continentCode;

    /**
     * @var ?string $accuracyRadius Precision radius of the geolocation. Not included for every IP.
     */
    #[JsonProperty('accuracy_radius')]
    public ?string $accuracyRadius;

    /**
     * @var ?string $confidence Confidence in the geolocation accuracy. Not included for every IP.
     */
    #[JsonProperty('confidence')]
    public ?string $confidence;

    /**
     * @var ?bool $isEu Whether the country is a member of the European Union.
     */
    #[JsonProperty('is_eu')]
    public ?bool $isEu;

    /**
     * @param array{
     *   city?: ?string,
     *   district?: ?string,
     *   zipcode?: ?string,
     *   stateProv?: ?string,
     *   countryName?: ?string,
     *   countryNameOfficial?: ?string,
     *   countryCode2?: ?string,
     *   countryCode3?: ?string,
     *   continentName?: ?string,
     *   continentCode?: ?string,
     *   accuracyRadius?: ?string,
     *   confidence?: ?string,
     *   isEu?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->city = $values['city'] ?? null;
        $this->district = $values['district'] ?? null;
        $this->zipcode = $values['zipcode'] ?? null;
        $this->stateProv = $values['stateProv'] ?? null;
        $this->countryName = $values['countryName'] ?? null;
        $this->countryNameOfficial = $values['countryNameOfficial'] ?? null;
        $this->countryCode2 = $values['countryCode2'] ?? null;
        $this->countryCode3 = $values['countryCode3'] ?? null;
        $this->continentName = $values['continentName'] ?? null;
        $this->continentCode = $values['continentCode'] ?? null;
        $this->accuracyRadius = $values['accuracyRadius'] ?? null;
        $this->confidence = $values['confidence'] ?? null;
        $this->isEu = $values['isEu'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
