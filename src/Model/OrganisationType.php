<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing OrganisationType
 *
 * Information about an organisation, i.e. address, contact person(s) etc. An organisation is a general term including federations, clubs, etc.
 * XSD Type: Organisation
 */
class OrganisationType
{
    /**
     * The hierarchical level or type of an organisation.
     */
    private ?string $type = null;

    private ?\DateTime $modifyTime = null;

    private ?\Petrocki\IofXmlPhp\Model\IdType $id = null;

    /**
     * The full name of the organisation.
     */
    private ?string $name = null;

    /**
     * The short (abbreviated) name of the organisation.
     */
    private ?string $shortName = null;

    /**
     * The name of the organisation as appearing in result lists targeted to media.
     */
    private ?string $mediaName = null;

    /**
     * The id of the parent of this organisation, e.g. a regional organisation for a club.
     */
    private ?int $parentOrganisationId = null;

    private ?\Petrocki\IofXmlPhp\Model\CountryType $country = null;

    /**
     * @var \Petrocki\IofXmlPhp\Model\AddressType[]
     */
    private array $address = [];

    /**
     * @var \Petrocki\IofXmlPhp\Model\ContactType[]
     */
    private array $contact = [];

    /**
     * The geographical location of the organisation, e.g. a city center, an office or a club house.
     */
    private ?\Petrocki\IofXmlPhp\Model\GeoPositionType $position = null;

    /**
     * @var \Petrocki\IofXmlPhp\Model\AccountType[]
     */
    private array $account = [];

    /**
     * Persons having certain roles within the organisation, e.g. chairman, secretary, and treasurer.
     *
     * @var \Petrocki\IofXmlPhp\Model\RoleType[]
     */
    private array $role = [];

    /**
     * The logotype for the organisation. Multiple logotypes may be included; in this case, make sure to include width and height attributes.
     *
     * @var \Petrocki\IofXmlPhp\Model\ImageType[]
     */
    private array $logotype = [];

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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getShortName(): ?string
    {
        return $this->shortName;
    }

    public function setShortName(?string $shortName): self
    {
        $this->shortName = $shortName;
        return $this;
    }

    public function getMediaName(): ?string
    {
        return $this->mediaName;
    }

    public function setMediaName(?string $mediaName): self
    {
        $this->mediaName = $mediaName;
        return $this;
    }

    public function getParentOrganisationId(): ?int
    {
        return $this->parentOrganisationId;
    }

    public function setParentOrganisationId(?int $parentOrganisationId): self
    {
        $this->parentOrganisationId = $parentOrganisationId;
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

    public function getPosition(): ?\Petrocki\IofXmlPhp\Model\GeoPositionType
    {
        return $this->position;
    }

    public function setPosition(?\Petrocki\IofXmlPhp\Model\GeoPositionType $position = null): self
    {
        $this->position = $position;
        return $this;
    }

    public function addToAccount(\Petrocki\IofXmlPhp\Model\AccountType $account): self
    {
        $this->account[] = $account;
        return $this;
    }

    public function issetAccount(int|string $index): bool
    {
        return isset($this->account[$index]);
    }

    public function unsetAccount(int|string $index): void
    {
        unset($this->account[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\AccountType[]
     */
    public function getAccount(): array
    {
        return $this->account;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\AccountType[]|null $account
     */
    public function setAccount(?array $account = null): self
    {
        $this->account = $account ?? [];
        return $this;
    }

    public function addToRole(\Petrocki\IofXmlPhp\Model\RoleType $role): self
    {
        $this->role[] = $role;
        return $this;
    }

    public function issetRole(int|string $index): bool
    {
        return isset($this->role[$index]);
    }

    public function unsetRole(int|string $index): void
    {
        unset($this->role[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\RoleType[]
     */
    public function getRole(): array
    {
        return $this->role;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\RoleType[]|null $role
     */
    public function setRole(?array $role = null): self
    {
        $this->role = $role ?? [];
        return $this;
    }

    public function addToLogotype(\Petrocki\IofXmlPhp\Model\ImageType $logotype): self
    {
        $this->logotype[] = $logotype;
        return $this;
    }

    public function issetLogotype(int|string $index): bool
    {
        return isset($this->logotype[$index]);
    }

    public function unsetLogotype(int|string $index): void
    {
        unset($this->logotype[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ImageType[]
     */
    public function getLogotype(): array
    {
        return $this->logotype;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ImageType[]|null $logotype
     */
    public function setLogotype(?array $logotype = null): self
    {
        $this->logotype = $logotype ?? [];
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

