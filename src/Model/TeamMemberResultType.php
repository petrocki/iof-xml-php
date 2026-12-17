<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing TeamMemberResultType
 *
 * Result information for a team member, including e.g. result status, place, finish time, and split times.
 * XSD Type: TeamMemberResult
 */
class TeamMemberResultType
{
    private ?\DateTime $modifyTime = null;

    /**
     * The id corresponding to this team member's entry in an EntryList.
     */
    private ?\Petrocki\IofXmlPhp\Model\IdType $entryId = null;

    /**
     * The team member that the result belongs to. If a relay team is missing a team member, omit this element.
     */
    private ?\Petrocki\IofXmlPhp\Model\PersonType $person = null;

    /**
     * The organisation that the team member is representing at the event.
     */
    private ?\Petrocki\IofXmlPhp\Model\OrganisationType $organisation = null;

    /**
     * The core result information for the person; one element per race in the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType[]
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

    public function addToResult(\Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType $result): self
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
     * @return \Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType[]
     */
    public function getResult(): array
    {
        return $this->result;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType[]|null $result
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

