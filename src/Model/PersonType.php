<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing PersonType
 *
 * Represents a person. This could either be a competitor (see the Competitor element) or contact persons in an organisation (see the Organisation element).
 * XSD Type: Person
 */
class PersonType
{
    private ?string $sex = null;

    private ?\DateTime $modifyTime = null;

    /**
     * The identifier of the person. Multiple identifiers can be included, e.g. when there is both a World Ranking Event identifier and a national database identifier for the person.
     *
     * @var \Petrocki\IofXmlPhp\Model\IdType[]
     */
    private array $id = [];

    private ?\Petrocki\IofXmlPhp\Model\PersonNameType $name = null;

    /**
     * The date when the person was born, expressed in ISO 8601 format.
     */
    private ?\DateTime $birthDate = null;

    private ?\Petrocki\IofXmlPhp\Model\CountryType $nationality = null;

    /**
     * @var \Petrocki\IofXmlPhp\Model\AddressType[]
     */
    private array $address = [];

    /**
     * @var \Petrocki\IofXmlPhp\Model\ContactType[]
     */
    private array $contact = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getSex(): ?string
    {
        return $this->sex;
    }

    public function setSex(?string $sex): self
    {
        $this->sex = $sex;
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

    public function addToId(\Petrocki\IofXmlPhp\Model\IdType $id): self
    {
        $this->id[] = $id;
        return $this;
    }

    public function issetId(int|string $index): bool
    {
        return isset($this->id[$index]);
    }

    public function unsetId(int|string $index): void
    {
        unset($this->id[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\IdType[]
     */
    public function getId(): array
    {
        return $this->id;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\IdType[]|null $id
     */
    public function setId(?array $id = null): self
    {
        $this->id = $id ?? [];
        return $this;
    }

    public function getName(): ?\Petrocki\IofXmlPhp\Model\PersonNameType
    {
        return $this->name;
    }

    public function setName(\Petrocki\IofXmlPhp\Model\PersonNameType $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getBirthDate(): ?\DateTime
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTime $birthDate = null): self
    {
        $this->birthDate = $birthDate;
        return $this;
    }

    public function getNationality(): ?\Petrocki\IofXmlPhp\Model\CountryType
    {
        return $this->nationality;
    }

    public function setNationality(?\Petrocki\IofXmlPhp\Model\CountryType $nationality = null): self
    {
        $this->nationality = $nationality;
        return $this;
    }

    public function addToAddress(\Petrocki\IofXmlPhp\Model\AddressType $address): self
    {
        $this->address[] = $address;
        return $this;
    }

    public function issetAddress(int|string $index): bool
    {
        return isset($this->address[$index]);
    }

    public function unsetAddress(int|string $index): void
    {
        unset($this->address[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\AddressType[]
     */
    public function getAddress(): array
    {
        return $this->address;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\AddressType[]|null $address
     */
    public function setAddress(?array $address = null): self
    {
        $this->address = $address ?? [];
        return $this;
    }

    public function addToContact(\Petrocki\IofXmlPhp\Model\ContactType $contact): self
    {
        $this->contact[] = $contact;
        return $this;
    }

    public function issetContact(int|string $index): bool
    {
        return isset($this->contact[$index]);
    }

    public function unsetContact(int|string $index): void
    {
        unset($this->contact[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ContactType[]
     */
    public function getContact(): array
    {
        return $this->contact;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ContactType[]|null $contact
     */
    public function setContact(?array $contact = null): self
    {
        $this->contact = $contact ?? [];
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

