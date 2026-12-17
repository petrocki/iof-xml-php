<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing TeamResultType
 *
 * Result information for a team, including e.g. result status, place, finish time and individual times for the team members.
 * XSD Type: TeamResult
 */
class TeamResultType
{
    /**
     * The id corresponding to this team's entry in an EntryList.
     */
    private ?\Petrocki\IofXmlPhp\Model\IdType $entryId = null;

    /**
     * The name of the team, e.g. organisation name and team number for a relay team.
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
     * Defines the result information for each team member. One element per relay leg must be included, even if the team has not assigned any team member to the leg.
     *
     * @var \Petrocki\IofXmlPhp\Model\TeamMemberResultType[]
     */
    private array $teamMemberResult = [];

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

    public function addToTeamMemberResult(\Petrocki\IofXmlPhp\Model\TeamMemberResultType $teamMemberResult): self
    {
        $this->teamMemberResult[] = $teamMemberResult;
        return $this;
    }

    public function issetTeamMemberResult(int|string $index): bool
    {
        return isset($this->teamMemberResult[$index]);
    }

    public function unsetTeamMemberResult(int|string $index): void
    {
        unset($this->teamMemberResult[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\TeamMemberResultType[]
     */
    public function getTeamMemberResult(): array
    {
        return $this->teamMemberResult;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\TeamMemberResultType[]|null $teamMemberResult
     */
    public function setTeamMemberResult(?array $teamMemberResult = null): self
    {
        $this->teamMemberResult = $teamMemberResult ?? [];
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

