<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ServiceType
 *
 * Defines a general purpose service request, e.g. for rental card or accomodation.
 * XSD Type: Service
 */
class ServiceType
{
    /**
     * Used to mark special services, e.g. rental cards whose fees that are to be used in entry scenarios.
     */
    private ?string $type = null;

    private ?\DateTime $modifyTime = null;

    private ?\Petrocki\IofXmlPhp\Model\IdType $id = null;

    /**
     * The name of the service.
     *
     * @var \Petrocki\IofXmlPhp\Model\LanguageStringType[]
     */
    private array $name = [];

    /**
     * The fees attached to this service.
     *
     * @var \Petrocki\IofXmlPhp\Model\FeeType[]
     */
    private array $fee = [];

    /**
     * A further description of the service than the Name element gives.
     *
     * @var \Petrocki\IofXmlPhp\Model\LanguageStringType[]
     */
    private array $description = [];

    /**
     * The maximum number of instances of this service that are available. Omit this element if there is no such limit.
     */
    private ?float $maxNumber = null;

    /**
     * The number of instances of this service that has been requested.
     */
    private ?float $requestedNumber = null;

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

    public function addToFee(\Petrocki\IofXmlPhp\Model\FeeType $fee): self
    {
        $this->fee[] = $fee;
        return $this;
    }

    public function issetFee(int|string $index): bool
    {
        return isset($this->fee[$index]);
    }

    public function unsetFee(int|string $index): void
    {
        unset($this->fee[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\FeeType[]
     */
    public function getFee(): array
    {
        return $this->fee;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\FeeType[]|null $fee
     */
    public function setFee(?array $fee = null): self
    {
        $this->fee = $fee ?? [];
        return $this;
    }

    public function addToDescription(\Petrocki\IofXmlPhp\Model\LanguageStringType $description): self
    {
        $this->description[] = $description;
        return $this;
    }

    public function issetDescription(int|string $index): bool
    {
        return isset($this->description[$index]);
    }

    public function unsetDescription(int|string $index): void
    {
        unset($this->description[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\LanguageStringType[]
     */
    public function getDescription(): array
    {
        return $this->description;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\LanguageStringType[]|null $description
     */
    public function setDescription(?array $description = null): self
    {
        $this->description = $description ?? [];
        return $this;
    }

    public function getMaxNumber(): ?float
    {
        return $this->maxNumber;
    }

    public function setMaxNumber(?float $maxNumber): self
    {
        $this->maxNumber = $maxNumber;
        return $this;
    }

    public function getRequestedNumber(): ?float
    {
        return $this->requestedNumber;
    }

    public function setRequestedNumber(?float $requestedNumber): self
    {
        $this->requestedNumber = $requestedNumber;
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

