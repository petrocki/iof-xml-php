<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing PersonResultType
 *
 * Result information for an individual competitor, including e.g. result status, place, finish time, and split times.
 * XSD Type: PersonResult
 */
class PersonResultType
{
    private ?\DateTime $modifyTime = null;

    /**
     * The id corresponding to this person's entry in an EntryList.
     */
    private ?\Petrocki\IofXmlPhp\Model\IdType $entryId = null;

    /**
     * The person that the result belongs to.
     */
    private ?\Petrocki\IofXmlPhp\Model\PersonType $person = null;

    /**
     * The organisation that the person is representing at the event.
     */
    private ?\Petrocki\IofXmlPhp\Model\OrganisationType $organisation = null;

    /**
     * The core result information for the person; one element per race in the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\PersonRaceResultType[]
     */
    private array $result = [];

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

    public function setPerson(\Petrocki\IofXmlPhp\Model\PersonType $person): self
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

    public function addToResult(\Petrocki\IofXmlPhp\Model\PersonRaceResultType $result): self
    {
        $this->result[] = $result;
        return $this;
    }

    public function issetResult(int|string $index): bool
    {
        return isset($this->result[$index]);
    }

    public function unsetResult(int|string $index): void
    {
        unset($this->result[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\PersonRaceResultType[]
     */
    public function getResult(): array
    {
        return $this->result;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\PersonRaceResultType[]|null $result
     */
    public function setResult(?array $result = null): self
    {
        $this->result = $result ?? [];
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

