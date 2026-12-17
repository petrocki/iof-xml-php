<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing TeamMemberRaceResultType
 *
 * Result information for a person in a race.
 * XSD Type: TeamMemberRaceResult
 */
class TeamMemberRaceResultType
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
     * The bib number that the team member that the result belongs to is wearing.
     */
    private ?string $bibNumber = null;

    /**
     * The time when the team member that the result belongs to started, expressed in ISO 8601 format.
     */
    private ?\DateTime $startTime = null;

    /**
     * The time when the team member that the result belongs to finished, expressed in ISO 8601 format.
     */
    private ?\DateTime $finishTime = null;

    /**
     * The time, in seconds, that is shown in the result list. Fractions of seconds (e.g. 258.7) may be used if the time resolution is higher than one second.
     */
    private ?float $time = null;

    /**
     * The time, in seconds, that the the team member is behind the winner. Fractions of seconds (e.g. 258.7) may be used if the time resolution is higher than one second.
     *
     * @var \Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType\TimeBehindAType[]
     */
    private array $timeBehind = [];

    /**
     * The position in the result list for the person that the result belongs to. This element should only be present when the Status element is set to OK.
     *
     * @var \Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType\PositionAType[]
     */
    private array $position = [];

    /**
     * The status of the result.
     */
    private ?string $status = null;

    /**
     * Any scores that are attached to the result, e.g. World Ranking points.
     *
     * @var \Petrocki\IofXmlPhp\Model\ScoreType[]
     */
    private array $score = [];

    /**
     * Holds the result after the current leg for the team.
     */
    private ?\Petrocki\IofXmlPhp\Model\OverallResultType $overallResult = null;

    /**
     * Defines the course assigned to the person.
     */
    private ?\Petrocki\IofXmlPhp\Model\SimpleCourseType $course = null;

    /**
     * Contains the times at each control of the course. Each control of the team member's course has to be defined in a SplitTime element, even if the control has not been punched. Start and finish times must not be present as SplitTime elements.
     *
     * @var \Petrocki\IofXmlPhp\Model\SplitTimeType[]
     */
    private array $splitTime = [];

    /**
     * Defines the answer for a trail-O control.
     *
     * @var \Petrocki\IofXmlPhp\Model\ControlAnswerType[]
     */
    private array $controlAnswer = [];

    /**
     * Defines the person's route recorded by a tracking device.
     */
    private ?string $route = null;

    /**
     * Defines the control card assigned to the person. Multiple control cards can be specified, e.g. one for punch checking and another for timing.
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

    public function getFinishTime(): ?\DateTime
    {
        return $this->finishTime;
    }

    public function setFinishTime(?\DateTime $finishTime = null): self
    {
        $this->finishTime = $finishTime;
        return $this;
    }

    public function getTime(): ?float
    {
        return $this->time;
    }

    public function setTime(?float $time): self
    {
        $this->time = $time;
        return $this;
    }

    public function addToTimeBehind(\Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType\TimeBehindAType $timeBehind): self
    {
        $this->timeBehind[] = $timeBehind;
        return $this;
    }

    public function issetTimeBehind(int|string $index): bool
    {
        return isset($this->timeBehind[$index]);
    }

    public function unsetTimeBehind(int|string $index): void
    {
        unset($this->timeBehind[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType\TimeBehindAType[]
     */
    public function getTimeBehind(): array
    {
        return $this->timeBehind;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType\TimeBehindAType[]|null $timeBehind
     */
    public function setTimeBehind(?array $timeBehind = null): self
    {
        $this->timeBehind = $timeBehind ?? [];
        return $this;
    }

    public function addToPosition(\Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType\PositionAType $position): self
    {
        $this->position[] = $position;
        return $this;
    }

    public function issetPosition(int|string $index): bool
    {
        return isset($this->position[$index]);
    }

    public function unsetPosition(int|string $index): void
    {
        unset($this->position[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType\PositionAType[]
     */
    public function getPosition(): array
    {
        return $this->position;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType\PositionAType[]|null $position
     */
    public function setPosition(?array $position = null): self
    {
        $this->position = $position ?? [];
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;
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

    public function getOverallResult(): ?\Petrocki\IofXmlPhp\Model\OverallResultType
    {
        return $this->overallResult;
    }

    public function setOverallResult(?\Petrocki\IofXmlPhp\Model\OverallResultType $overallResult = null): self
    {
        $this->overallResult = $overallResult;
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

    public function addToSplitTime(\Petrocki\IofXmlPhp\Model\SplitTimeType $splitTime): self
    {
        $this->splitTime[] = $splitTime;
        return $this;
    }

    public function issetSplitTime(int|string $index): bool
    {
        return isset($this->splitTime[$index]);
    }

    public function unsetSplitTime(int|string $index): void
    {
        unset($this->splitTime[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\SplitTimeType[]
     */
    public function getSplitTime(): array
    {
        return $this->splitTime;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\SplitTimeType[]|null $splitTime
     */
    public function setSplitTime(?array $splitTime = null): self
    {
        $this->splitTime = $splitTime ?? [];
        return $this;
    }

    public function addToControlAnswer(\Petrocki\IofXmlPhp\Model\ControlAnswerType $controlAnswer): self
    {
        $this->controlAnswer[] = $controlAnswer;
        return $this;
    }

    public function issetControlAnswer(int|string $index): bool
    {
        return isset($this->controlAnswer[$index]);
    }

    public function unsetControlAnswer(int|string $index): void
    {
        unset($this->controlAnswer[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ControlAnswerType[]
     */
    public function getControlAnswer(): array
    {
        return $this->controlAnswer;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ControlAnswerType[]|null $controlAnswer
     */
    public function setControlAnswer(?array $controlAnswer = null): self
    {
        $this->controlAnswer = $controlAnswer ?? [];
        return $this;
    }

    public function getRoute(): ?string
    {
        return $this->route;
    }

    public function setRoute(?string $route): self
    {
        $this->route = $route;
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

