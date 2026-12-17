<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing FeeType
 *
 * A fee that applies when entering a class at a race or ordering a service.
 * XSD Type: Fee
 */
class FeeType
{
    /**
     * The type of fee.
     */
    private ?string $type = null;

    private ?\DateTime $modifyTime = null;

    private ?\Petrocki\IofXmlPhp\Model\IdType $id = null;

    /**
     * A describing name of the fee, e.g. 'Late entry fee'.
     *
     * @var \Petrocki\IofXmlPhp\Model\LanguageStringType[]
     */
    private array $name = [];

    /**
     * The fee amount, optionally including currency code. This element must not be present if a Percentage element exists.
     */
    private ?\Petrocki\IofXmlPhp\Model\AmountType $amount = null;

    /**
     * The fee amount that is taxable, i.e. considered when calculating taxes for an event. This element must not be present if a Percentage element exists, or if an Amount element does not exist.
     */
    private ?\Petrocki\IofXmlPhp\Model\AmountType $taxableAmount = null;

    /**
     * The percentage to increase or decrease already existing fees in a fee list with. This element must not be present if an Amount element exists.
     */
    private ?float $percentage = null;

    /**
     * The percentage to increase or decrease already existing taxable fees in a fee list with. This element must not be present if an Amount element exists, or if a Percentage element does not exist.
     */
    private ?float $taxablePercentage = null;

    /**
     * The time when the fee takes effect.
     */
    private ?\DateTime $validFromTime = null;

    /**
     * The time when the fee expires.
     */
    private ?\DateTime $validToTime = null;

    /**
     * The start of the birth date interval that the fee should be applied to. Omit if no lower birth date restriction.
     */
    private ?\DateTime $fromDateOfBirth = null;

    /**
     * The end of the birth date interval that the fee should be applied to. Omit if no upper birth date restriction.
     */
    private ?\DateTime $toDateOfBirth = null;

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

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

    public function getId(): ?\Petrocki\IofXmlPhp\Model\IdType
    {
        return $this->id;
    }

    public function setId(?\Petrocki\IofXmlPhp\Model\IdType $id = null): self
    {
        $this->id = $id;
        return $this;
    }

    public function addToName(\Petrocki\IofXmlPhp\Model\LanguageStringType $name): self
    {
        $this->name[] = $name;
        return $this;
    }

    public function issetName(int|string $index): bool
    {
        return isset($this->name[$index]);
    }

    public function unsetName(int|string $index): void
    {
        unset($this->name[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\LanguageStringType[]
     */
    public function getName(): array
    {
        return $this->name;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\LanguageStringType[] $name
     */
    public function setName(array $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getAmount(): ?\Petrocki\IofXmlPhp\Model\AmountType
    {
        return $this->amount;
    }

    public function setAmount(?\Petrocki\IofXmlPhp\Model\AmountType $amount = null): self
    {
        $this->amount = $amount;
        return $this;
    }

    public function getTaxableAmount(): ?\Petrocki\IofXmlPhp\Model\AmountType
    {
        return $this->taxableAmount;
    }

    public function setTaxableAmount(?\Petrocki\IofXmlPhp\Model\AmountType $taxableAmount = null): self
    {
        $this->taxableAmount = $taxableAmount;
        return $this;
    }

    public function getPercentage(): ?float
    {
        return $this->percentage;
    }

    public function setPercentage(?float $percentage): self
    {
        $this->percentage = $percentage;
        return $this;
    }

    public function getTaxablePercentage(): ?float
    {
        return $this->taxablePercentage;
    }

    public function setTaxablePercentage(?float $taxablePercentage): self
    {
        $this->taxablePercentage = $taxablePercentage;
        return $this;
    }

    public function getValidFromTime(): ?\DateTime
    {
        return $this->validFromTime;
    }

    public function setValidFromTime(?\DateTime $validFromTime = null): self
    {
        $this->validFromTime = $validFromTime;
        return $this;
    }

    public function getValidToTime(): ?\DateTime
    {
        return $this->validToTime;
    }

    public function setValidToTime(?\DateTime $validToTime = null): self
    {
        $this->validToTime = $validToTime;
        return $this;
    }

    public function getFromDateOfBirth(): ?\DateTime
    {
        return $this->fromDateOfBirth;
    }

    public function setFromDateOfBirth(?\DateTime $fromDateOfBirth = null): self
    {
        $this->fromDateOfBirth = $fromDateOfBirth;
        return $this;
    }

    public function getToDateOfBirth(): ?\DateTime
    {
        return $this->toDateOfBirth;
    }

    public function setToDateOfBirth(?\DateTime $toDateOfBirth = null): self
    {
        $this->toDateOfBirth = $toDateOfBirth;
        return $this;
    }

    public function getExtensions(): ?\Petrocki\IofXmlPhp\Model\ExtensionsType
    {
        return $this->extensions;
    }

    public function setExtensions(?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null): self
    {
        $this->extensions = $extensions;
        return $this;
    }
}

