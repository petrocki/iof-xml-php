<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing PersonStartType
 *
 * Start information for an individual competitor, including e.g. start time and bib number.
 * XSD Type: PersonStart
 */
class PersonStartType
{
    private ?\DateTime $modifyTime = null;

    /**
     * The id corresponding to this person's entry in an EntryList.
     */
    private ?\Petrocki\IofXmlPhp\Model\IdType $entryId = null;

    /**
     * The person that the start time belongs to. Omit if there is no person assigned to the start time, e.g. a vacant person.
     */
    private ?\Petrocki\IofXmlPhp\Model\PersonType $person = null;

    /**
     * The organisation that the person is representing at the event.
     */
    private ?\Petrocki\IofXmlPhp\Model\OrganisationType $organisation = null;

    /**
     * The core start information for the person; one element per race in the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\PersonRaceStartType[]
     */
    private array $start = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getModifyTime(): ?\DateTime
    {
        return $this->modifyTime;
    }

    public function setModifyTime(\DateTime $modifyTime): self
    {
        $this->modifyTime = $modifyTime;
        return $this;
    }

    public function getEntryId(): ?\Petrocki\IofXmlPhp\Model\IdType
    {
        return $this->entryId;
    }

    public function setEntryId(?\Petrocki\IofXmlPhp\Model\IdType $entryId = null): self
    {
        $this->entryId = $entryId;
        return $this;
    }

    public function getPerson(): ?\Petrocki\IofXmlPhp\Model\PersonType
    {
        return $this->person;
    }

    public function setPerson(?\Petrocki\IofXmlPhp\Model\PersonType $person = null): self
    {
        $this->person = $person;
        return $this;
    }

    public function getOrganisation(): ?\Petrocki\IofXmlPhp\Model\OrganisationType
    {
        return $this->organisation;
    }

    public function setOrganisation(?\Petrocki\IofXmlPhp\Model\OrganisationType $organisation = null): self
    {
        $this->organisation = $organisation;
        return $this;
    }

    public function addToStart(\Petrocki\IofXmlPhp\Model\PersonRaceStartType $start): self
    {
        $this->start[] = $start;
        return $this;
    }

    public function issetStart(int|string $index): bool
    {
        return isset($this->start[$index]);
    }

    public function unsetStart(int|string $index): void
    {
        unset($this->start[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\PersonRaceStartType[]
     */
    public function getStart(): array
    {
        return $this->start;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\PersonRaceStartType[] $start
     */
    public function setStart(array $start): self
    {
        $this->start = $start;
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

