<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing TeamStartType
 *
 * Start information for a team, including e.g. team name, start times and bib numbers.
 * XSD Type: TeamStart
 */
class TeamStartType
{
    private ?\DateTime $modifyTime = null;

    /**
     * The id corresponding to this team's entry in an EntryList.
     */
    private ?\Petrocki\IofXmlPhp\Model\IdType $entryId = null;

    /**
     * The name of the team, e.g. organisation name and team number for a relay team. Omit if the team name is not know, e.g. a vacant team.
     */
    private ?string $name = null;

    /**
     * The organisation(s) the team is representing.
     *
     * @var \Petrocki\IofXmlPhp\Model\OrganisationType[]
     */
    private array $organisation = [];

    /**
     * The bib number that the members of the team are wearing. If each team member has a unique bib number, use the BibNumber of the TeamMemberStart element.
     */
    private ?string $bibNumber = null;

    /**
     * Information about the start times for the team members. One element per relay leg must be included, even if the team has not assigned any team member to the leg.
     *
     * @var \Petrocki\IofXmlPhp\Model\TeamMemberStartType[]
     */
    private array $teamMemberStart = [];

    /**
     * Defines the fees that the team has been assigned.
     *
     * @var \Petrocki\IofXmlPhp\Model\AssignedFeeType[]
     */
    private array $assignedFee = [];

    /**
     * Defines the services requested by the team.
     *
     * @var \Petrocki\IofXmlPhp\Model\ServiceRequestType[]
     */
    private array $serviceRequest = [];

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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function addToOrganisation(\Petrocki\IofXmlPhp\Model\OrganisationType $organisation): self
    {
        $this->organisation[] = $organisation;
        return $this;
    }

    public function issetOrganisation(int|string $index): bool
    {
        return isset($this->organisation[$index]);
    }

    public function unsetOrganisation(int|string $index): void
    {
        unset($this->organisation[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\OrganisationType[]
     */
    public function getOrganisation(): array
    {
        return $this->organisation;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\OrganisationType[]|null $organisation
     */
    public function setOrganisation(?array $organisation = null): self
    {
        $this->organisation = $organisation ?? [];
        return $this;
    }

    public function getBibNumber(): ?string
    {
        return $this->bibNumber;
    }

    public function setBibNumber(?string $bibNumber): self
    {
        $this->bibNumber = $bibNumber;
        return $this;
    }

    public function addToTeamMemberStart(\Petrocki\IofXmlPhp\Model\TeamMemberStartType $teamMemberStart): self
    {
        $this->teamMemberStart[] = $teamMemberStart;
        return $this;
    }

    public function issetTeamMemberStart(int|string $index): bool
    {
        return isset($this->teamMemberStart[$index]);
    }

    public function unsetTeamMemberStart(int|string $index): void
    {
        unset($this->teamMemberStart[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\TeamMemberStartType[]
     */
    public function getTeamMemberStart(): array
    {
        return $this->teamMemberStart;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\TeamMemberStartType[]|null $teamMemberStart
     */
    public function setTeamMemberStart(?array $teamMemberStart = null): self
    {
        $this->teamMemberStart = $teamMemberStart ?? [];
        return $this;
    }

    public function addToAssignedFee(\Petrocki\IofXmlPhp\Model\AssignedFeeType $assignedFee): self
    {
        $this->assignedFee[] = $assignedFee;
        return $this;
    }

    public function issetAssignedFee(int|string $index): bool
    {
        return isset($this->assignedFee[$index]);
    }

    public function unsetAssignedFee(int|string $index): void
    {
        unset($this->assignedFee[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\AssignedFeeType[]
     */
    public function getAssignedFee(): array
    {
        return $this->assignedFee;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\AssignedFeeType[]|null $assignedFee
     */
    public function setAssignedFee(?array $assignedFee = null): self
    {
        $this->assignedFee = $assignedFee ?? [];
        return $this;
    }

    public function addToServiceRequest(\Petrocki\IofXmlPhp\Model\ServiceRequestType $serviceRequest): self
    {
        $this->serviceRequest[] = $serviceRequest;
        return $this;
    }

    public function issetServiceRequest(int|string $index): bool
    {
        return isset($this->serviceRequest[$index]);
    }

    public function unsetServiceRequest(int|string $index): void
    {
        unset($this->serviceRequest[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ServiceRequestType[]
     */
    public function getServiceRequest(): array
    {
        return $this->serviceRequest;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ServiceRequestType[]|null $serviceRequest
     */
    public function setServiceRequest(?array $serviceRequest = null): self
    {
        $this->serviceRequest = $serviceRequest ?? [];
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

