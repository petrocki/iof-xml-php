<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing TeamEntryType
 *
 * Defines an event entry for a team.
 * XSD Type: TeamEntry
 */
class TeamEntryType
{
    private ?\DateTime $modifyTime = null;

    private ?\Petrocki\IofXmlPhp\Model\IdType $id = null;

    /**
     * The name of the team. If a relay, this is probably the name of the club optionally followed by a sequence number to distinguish teams from the same club in a class.
     */
    private ?string $name = null;

    /**
     * The organisation(s) that the team represents.
     *
     * @var \Petrocki\IofXmlPhp\Model\OrganisationType[]
     */
    private array $organisation = [];

    /**
     * The persons that make up the team.
     *
     * @var \Petrocki\IofXmlPhp\Model\TeamEntryPersonType[]
     */
    private array $teamEntryPerson = [];

    /**
     * The class(es) the team wants to take part in. Multiple classes may be provided in order of preference in scenarios where the number of competitors are limited in some classes.
     *
     * @var \Petrocki\IofXmlPhp\Model\ClassType[]
     */
    private array $class = [];

    /**
     * The numbers of the races that the team is taking part in. If not specified, team person takes part in all races.
     *
     * @var int[]
     */
    private array $race = [];

    /**
     * The fees that the team as a whole has to pay when entering the event. In a multi-race event, there is usually one element for each race. If there are differentated fees for the team members, specify them in the TeamEntryPerson elements.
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
     * Any special preferences regarding start time that has to be taken into consideration when making the start list draw.
     */
    private ?\Petrocki\IofXmlPhp\Model\StartTimeAllocationRequestType $startTimeAllocationRequest = null;

    /**
     * Contact information (name and e.g. mobile phone number) to a team leader or coach, expressed as plain text.
     */
    private ?string $contactInformation = null;

    /**
     * The time when the entry was first submitted.
     */
    private ?\DateTime $entryTime = null;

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

    public function addToTeamEntryPerson(\Petrocki\IofXmlPhp\Model\TeamEntryPersonType $teamEntryPerson): self
    {
        $this->teamEntryPerson[] = $teamEntryPerson;
        return $this;
    }

    public function issetTeamEntryPerson(int|string $index): bool
    {
        return isset($this->teamEntryPerson[$index]);
    }

    public function unsetTeamEntryPerson(int|string $index): void
    {
        unset($this->teamEntryPerson[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\TeamEntryPersonType[]
     */
    public function getTeamEntryPerson(): array
    {
        return $this->teamEntryPerson;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\TeamEntryPersonType[]|null $teamEntryPerson
     */
    public function setTeamEntryPerson(?array $teamEntryPerson = null): self
    {
        $this->teamEntryPerson = $teamEntryPerson ?? [];
        return $this;
    }

    public function addToClass(\Petrocki\IofXmlPhp\Model\ClassType $class): self
    {
        $this->class[] = $class;
        return $this;
    }

    public function issetClass(int|string $index): bool
    {
        return isset($this->class[$index]);
    }

    public function unsetClass(int|string $index): void
    {
        unset($this->class[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ClassType[]
     */
    public function getClass(): array
    {
        return $this->class;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ClassType[]|null $class
     */
    public function setClass(?array $class = null): self
    {
        $this->class = $class ?? [];
        return $this;
    }

    public function addToRace(int $race): self
    {
        $this->race[] = $race;
        return $this;
    }

    public function issetRace(int|string $index): bool
    {
        return isset($this->race[$index]);
    }

    public function unsetRace(int|string $index): void
    {
        unset($this->race[$index]);
    }

    /**
     * @return int[]
     */
    public function getRace(): array
    {
        return $this->race;
    }

    /**
     * @param int[]|null $race
     */
    public function setRace(?array $race = null): self
    {
        $this->race = $race ?? [];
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

    public function getStartTimeAllocationRequest(): ?\Petrocki\IofXmlPhp\Model\StartTimeAllocationRequestType
    {
        return $this->startTimeAllocationRequest;
    }

    public function setStartTimeAllocationRequest(?\Petrocki\IofXmlPhp\Model\StartTimeAllocationRequestType $startTimeAllocationRequest = null): self
    {
        $this->startTimeAllocationRequest = $startTimeAllocationRequest;
        return $this;
    }

    public function getContactInformation(): ?string
    {
        return $this->contactInformation;
    }

    public function setContactInformation(?string $contactInformation): self
    {
        $this->contactInformation = $contactInformation;
        return $this;
    }

    public function getEntryTime(): ?\DateTime
    {
        return $this->entryTime;
    }

    public function setEntryTime(?\DateTime $entryTime = null): self
    {
        $this->entryTime = $entryTime;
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

