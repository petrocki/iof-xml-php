<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing AddressType
 *
 * The postal address of a person or organisation.
 * XSD Type: Address
 */
class AddressType
{
    /**
     * The address type, e.g. visitor address or invoice address.
     */
    private ?string $type = null;

    private ?\DateTime $modifyTime = null;

    private ?string $careOf = null;

    private ?string $street = null;

    private ?string $zipCode = null;

    private ?string $city = null;

    private ?string $state = null;

    private ?\Petrocki\IofXmlPhp\Model\CountryType $country = null;

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getModifyTime(): ?\DateTime
    {
        return $this->modifyTime;
    }

    public function setModifyTime(\DateTime $modifyTime): self
    {
        $this->modifyTime = $modifyTime;
        return $this;
    }

    public function getCareOf(): ?string
    {
        return $this->careOf;
    }

    public function setCareOf(?string $careOf): self
    {
        $this->careOf = $careOf;
        return $this;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(?string $street): self
    {
        $this->street = $street;
        return $this;
    }

    public function getZipCode(): ?string
    {
        return $this->zipCode;
    }

    public function setZipCode(?string $zipCode): self
    {
        $this->zipCode = $zipCode;
        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): self
    {
        $this->city = $city;
        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): self
    {
        $this->state = $state;
        return $this;
    }

    public function getCountry(): ?\Petrocki\IofXmlPhp\Model\CountryType
    {
        return $this->country;
    }

    public function setCountry(?\Petrocki\IofXmlPhp\Model\CountryType $country = null): self
    {
        $this->country = $country;
        return $this;
    }
}

