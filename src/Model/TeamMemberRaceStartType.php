<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing TeamMemberRaceStartType
 *
 * Start information for a team member in a race.
 * XSD Type: TeamMemberRaceStart
 */
class TeamMemberRaceStartType
{
    /**
     * The ordinal number of the race that the information belongs to for a multi-race event, starting at 1.
     */
    private ?int $raceNumber = null;

    /**
     * In case of a relay, this is the number of the leg that the team member takes part in.
     */
    private ?int $leg = null;

    /**
     * In case of a relay with parallel legs, this defines the team member's starting order of the leg within the team.
     */
    private ?int $legOrder = null;

    /**
     * The bib number that the team member is wearing.
     */
    private ?string $bibNumber = null;

    /**
     * The time when the team member starts.
     */
    private ?\DateTime $startTime = null;

    /**
     * Defines the course assigned to the team member.
     */
    private ?\Petrocki\IofXmlPhp\Model\SimpleCourseType $course = null;

    /**
     * Defines the control card assigned to the team member. Multiple control cards can be specified, e.g. one for punch checking and another for timing.
     *
     * @var \Petrocki\IofXmlPhp\Model\ControlCardType[]
     */
    private array $controlCard = [];

    /**
     * Defines the fees that the team member has been assigned.
     *
     * @var \Petrocki\IofXmlPhp\Model\AssignedFeeType[]
     */
    private array $assignedFee = [];

    /**
     * Defines the services requested by the team member.
     *
     * @var \Petrocki\IofXmlPhp\Model\ServiceRequestType[]
     */
    private array $serviceRequest = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getRaceNumber(): ?int
    {
        return $this->raceNumber;
    }

    public function setRaceNumber(?int $raceNumber): self
    {
        $this->raceNumber = $raceNumber;
        return $this;
    }

    public function getLeg(): ?int
    {
        return $this->leg;
    }

    public function setLeg(?int $leg): self
    {
        $this->leg = $leg;
        return $this;
    }

    public function getLegOrder(): ?int
    {
        return $this->legOrder;
    }

    public function setLegOrder(?int $legOrder): self
    {
        $this->legOrder = $legOrder;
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

    public function getStartTime(): ?\DateTime
    {
        return $this->startTime;
    }

    public function setStartTime(?\DateTime $startTime = null): self
    {
        $this->startTime = $startTime;
        return $this;
    }

    public function getCourse(): ?\Petrocki\IofXmlPhp\Model\SimpleCourseType
    {
        return $this->course;
    }

    public function setCourse(?\Petrocki\IofXmlPhp\Model\SimpleCourseType $course = null): self
    {
        $this->course = $course;
        return $this;
    }

    public function addToControlCard(\Petrocki\IofXmlPhp\Model\ControlCardType $controlCard): self
    {
        $this->controlCard[] = $controlCard;
        return $this;
    }

    public function issetControlCard(int|string $index): bool
    {
        return isset($this->controlCard[$index]);
    }

    public function unsetControlCard(int|string $index): void
    {
        unset($this->controlCard[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ControlCardType[]
     */
    public function getControlCard(): array
    {
        return $this->controlCard;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ControlCardType[]|null $controlCard
     */
    public function setControlCard(?array $controlCard = null): self
    {
        $this->controlCard = $controlCard ?? [];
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

