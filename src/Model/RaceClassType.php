<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing RaceClassType
 *
 * Information about a class with respect to a race.
 * XSD Type: RaceClass
 */
class RaceClassType
{
    /**
     * The ordinal number of the race that the information belongs to for a multi-race event, starting at 1.
     */
    private ?int $raceNumber = null;

    /**
     * The maximum number of competitors that are allowed to take part in the race class. A competitor corresponds to a person (if an individual event) or a team (if a team or relay event). This attribute overrides the maxNumberOfCompetitors attribute in the Class element.
     */
    private ?int $maxNumberOfCompetitors = null;

    private ?\DateTime $modifyTime = null;

    /**
     * The punching system used for the class at the race. Multiple punching systems can be specified, e.g. one for punch checking and another for timing.
     *
     * @var string[]
     */
    private array $punchingSystem = [];

    /**
     * The entry fees for a team as a whole taking part in this class. Use the Fee element to specify a fee for an individual competitor in the team. Use the TeamFee subelement of the Class element to specify a fee on event level.
     *
     * @var \Petrocki\IofXmlPhp\Model\FeeType[]
     */
    private array $teamFee = [];

    /**
     * The entry fees for an individual competitor taking part in the race class. Use the TeamFee element to specify a fee for the team as a whole. Use the Fee subelement of the Class element to specify a fee on event level.
     *
     * @var \Petrocki\IofXmlPhp\Model\FeeType[]
     */
    private array $fee = [];

    private ?\DateTime $firstStart = null;

    /**
     * The status of the race, e.g. if results should be considered invalid due to misplaced constrols.
     */
    private ?string $status = null;

    /**
     * The courses assigned to this class. For a mass-start event or a relay event, there are usually multiple courses per class due to the usage of spreading methods.
     *
     * @var \Petrocki\IofXmlPhp\Model\SimpleCourseType[]
     */
    private array $course = [];

    /**
     * The controls that are online controls for this class.
     *
     * @var \Petrocki\IofXmlPhp\Model\ControlType[]
     */
    private array $onlineControl = [];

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

    public function getMaxNumberOfCompetitors(): ?int
    {
        return $this->maxNumberOfCompetitors;
    }

    public function setMaxNumberOfCompetitors(?int $maxNumberOfCompetitors): self
    {
        $this->maxNumberOfCompetitors = $maxNumberOfCompetitors;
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

    public function addToPunchingSystem(string $punchingSystem): self
    {
        $this->punchingSystem[] = $punchingSystem;
        return $this;
    }

    public function issetPunchingSystem(int|string $index): bool
    {
        return isset($this->punchingSystem[$index]);
    }

    public function unsetPunchingSystem(int|string $index): void
    {
        unset($this->punchingSystem[$index]);
    }

    /**
     * @return string[]
     */
    public function getPunchingSystem(): array
    {
        return $this->punchingSystem;
    }

    /**
     * @param string[]|null $punchingSystem
     */
    public function setPunchingSystem(?array $punchingSystem = null): self
    {
        $this->punchingSystem = $punchingSystem ?? [];
        return $this;
    }

    public function addToTeamFee(\Petrocki\IofXmlPhp\Model\FeeType $teamFee): self
    {
        $this->teamFee[] = $teamFee;
        return $this;
    }

    public function issetTeamFee(int|string $index): bool
    {
        return isset($this->teamFee[$index]);
    }

    public function unsetTeamFee(int|string $index): void
    {
        unset($this->teamFee[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\FeeType[]
     */
    public function getTeamFee(): array
    {
        return $this->teamFee;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\FeeType[]|null $teamFee
     */
    public function setTeamFee(?array $teamFee = null): self
    {
        $this->teamFee = $teamFee ?? [];
        return $this;
    }

    public function addToFee(\Petrocki\IofXmlPhp\Model\FeeType $fee): self
    {
        $this->fee[] = $fee;
        return $this;
    }

    public function issetFee(int|string $index): bool
    {
        return isset($this->fee[$index]);
    }

    public function unsetFee(int|string $index): void
    {
        unset($this->fee[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\FeeType[]
     */
    public function getFee(): array
    {
        return $this->fee;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\FeeType[]|null $fee
     */
    public function setFee(?array $fee = null): self
    {
        $this->fee = $fee ?? [];
        return $this;
    }

    public function getFirstStart(): ?\DateTime
    {
        return $this->firstStart;
    }

    public function setFirstStart(?\DateTime $firstStart = null): self
    {
        $this->firstStart = $firstStart;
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

    public function addToCourse(\Petrocki\IofXmlPhp\Model\SimpleCourseType $course): self
    {
        $this->course[] = $course;
        return $this;
    }

    public function issetCourse(int|string $index): bool
    {
        return isset($this->course[$index]);
    }

    public function unsetCourse(int|string $index): void
    {
        unset($this->course[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\SimpleCourseType[]
     */
    public function getCourse(): array
    {
        return $this->course;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\SimpleCourseType[]|null $course
     */
    public function setCourse(?array $course = null): self
    {
        $this->course = $course ?? [];
        return $this;
    }

    public function addToOnlineControl(\Petrocki\IofXmlPhp\Model\ControlType $onlineControl): self
    {
        $this->onlineControl[] = $onlineControl;
        return $this;
    }

    public function issetOnlineControl(int|string $index): bool
    {
        return isset($this->onlineControl[$index]);
    }

    public function unsetOnlineControl(int|string $index): void
    {
        unset($this->onlineControl[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ControlType[]
     */
    public function getOnlineControl(): array
    {
        return $this->onlineControl;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ControlType[]|null $onlineControl
     */
    public function setOnlineControl(?array $onlineControl = null): self
    {
        $this->onlineControl = $onlineControl ?? [];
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

