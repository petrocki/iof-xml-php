<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing PersonEntryType
 *
 * Defines an event entry for a person.
 * XSD Type: PersonEntry
 */
class PersonEntryType
{
    private ?\DateTime $modifyTime = null;

    private ?\Petrocki\IofXmlPhp\Model\IdType $id = null;

    /**
     * The person that is entered.
     */
    private ?\Petrocki\IofXmlPhp\Model\PersonType $person = null;

    /**
     * The organisation that the person represents at the event.
     */
    private ?\Petrocki\IofXmlPhp\Model\OrganisationType $organisation = null;

    /**
     * Information about the control cards (punching cards) that the person uses at the event. Multiple control cards can be specified, e.g. one for punch checking and another for timing.
     *
     * @var \Petrocki\IofXmlPhp\Model\ControlCardType[]
     */
    private array $controlCard = [];

    /**
     * Any score that is submitted together with the entry, e.g. World Ranking points.
     *
     * @var \Petrocki\IofXmlPhp\Model\ScoreType[]
     */
    private array $score = [];

    /**
     * The class(es) the person wants to take part in. Multiple classes may be provided in order of preference in scenarios where the number of competitors are limited in some classes.
     *
     * @var \Petrocki\IofXmlPhp\Model\ClassType[]
     */
    private array $class = [];

    /**
     * The ordinal numbers of the races that the person is taking part in, starting at 1. If not specified, the person takes part in all races.
     *
     * @var int[]
     */
    private array $raceNumber = [];

    /**
     * The fees that the person has to pay when entering the event. In a multi-race event, there is usually one element for each race.
     *
     * @var \Petrocki\IofXmlPhp\Model\AssignedFeeType[]
     */
    private array $assignedFee = [];

    /**
     * Defines the services requested by the person.
     *
     * @var \Petrocki\IofXmlPhp\Model\ServiceRequestType[]
     */
    private array $serviceRequest = [];

    /**
     * Any special preferences regarding start time that has to be taken into consideration when making the start list draw.
     */
    private ?\Petrocki\IofXmlPhp\Model\StartTimeAllocationRequestType $startTimeAllocationRequest = null;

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

    public function addToScore(\Petrocki\IofXmlPhp\Model\ScoreType $score): self
    {
        $this->score[] = $score;
        return $this;
    }

    public function issetScore(int|string $index): bool
    {
        return isset($this->score[$index]);
    }

    public function unsetScore(int|string $index): void
    {
        unset($this->score[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ScoreType[]
     */
    public function getScore(): array
    {
        return $this->score;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ScoreType[]|null $score
     */
    public function setScore(?array $score = null): self
    {
        $this->score = $score ?? [];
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

    public function addToRaceNumber(int $raceNumber): self
    {
        $this->raceNumber[] = $raceNumber;
        return $this;
    }

    public function issetRaceNumber(int|string $index): bool
    {
        return isset($this->raceNumber[$index]);
    }

    public function unsetRaceNumber(int|string $index): void
    {
        unset($this->raceNumber[$index]);
    }

    /**
     * @return int[]
     */
    public function getRaceNumber(): array
    {
        return $this->raceNumber;
    }

    /**
     * @param int[]|null $raceNumber
     */
    public function setRaceNumber(?array $raceNumber = null): self
    {
        $this->raceNumber = $raceNumber ?? [];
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

