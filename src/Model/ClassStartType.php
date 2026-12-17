<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ClassStartType
 *
 * The start list of a single class containing either individual start times or team start times.
 * XSD Type: ClassStart
 */
class ClassStartType
{
    /**
     * The time resolution of the start times, normally 1. For tenths of a second, use 0.1.
     */
    private ?float $timeResolution = null;

    private ?\DateTime $modifyTime = null;

    /**
     * The class that the start list belongs to.
     */
    private ?\Petrocki\IofXmlPhp\Model\ClassType $class = null;

    /**
     * Defines the course assigned to the class. If courses are unique per competitor, use PersonStart/Course or TeamStart/TeamMemberStart/Course instead. One element per race.
     *
     * @var \Petrocki\IofXmlPhp\Model\SimpleRaceCourseType[]
     */
    private array $course = [];

    /**
     * Defines the name of the start place (e.g. Start 1), if the race has multiple start places. One element per race.
     *
     * @var \Petrocki\IofXmlPhp\Model\StartNameType[]
     */
    private array $startName = [];

    /**
     * Start times for individual competitors in the class.
     *
     * @var \Petrocki\IofXmlPhp\Model\PersonStartType[]
     */
    private array $personStart = [];

    /**
     * Start times for teams in the class.
     *
     * @var \Petrocki\IofXmlPhp\Model\TeamStartType[]
     */
    private array $teamStart = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getTimeResolution(): ?float
    {
        return $this->timeResolution;
    }

    public function setTimeResolution(?float $timeResolution): self
    {
        $this->timeResolution = $timeResolution;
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

    public function getClass(): ?\Petrocki\IofXmlPhp\Model\ClassType
    {
        return $this->class;
    }

    public function setClass(\Petrocki\IofXmlPhp\Model\ClassType $class): self
    {
        $this->class = $class;
        return $this;
    }

    public function addToCourse(\Petrocki\IofXmlPhp\Model\SimpleRaceCourseType $course): self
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
     * @return \Petrocki\IofXmlPhp\Model\SimpleRaceCourseType[]
     */
    public function getCourse(): array
    {
        return $this->course;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\SimpleRaceCourseType[]|null $course
     */
    public function setCourse(?array $course = null): self
    {
        $this->course = $course ?? [];
        return $this;
    }

    public function addToStartName(\Petrocki\IofXmlPhp\Model\StartNameType $startName): self
    {
        $this->startName[] = $startName;
        return $this;
    }

    public function issetStartName(int|string $index): bool
    {
        return isset($this->startName[$index]);
    }

    public function unsetStartName(int|string $index): void
    {
        unset($this->startName[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\StartNameType[]
     */
    public function getStartName(): array
    {
        return $this->startName;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\StartNameType[]|null $startName
     */
    public function setStartName(?array $startName = null): self
    {
        $this->startName = $startName ?? [];
        return $this;
    }

    public function addToPersonStart(\Petrocki\IofXmlPhp\Model\PersonStartType $personStart): self
    {
        $this->personStart[] = $personStart;
        return $this;
    }

    public function issetPersonStart(int|string $index): bool
    {
        return isset($this->personStart[$index]);
    }

    public function unsetPersonStart(int|string $index): void
    {
        unset($this->personStart[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\PersonStartType[]
     */
    public function getPersonStart(): array
    {
        return $this->personStart;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\PersonStartType[]|null $personStart
     */
    public function setPersonStart(?array $personStart = null): self
    {
        $this->personStart = $personStart ?? [];
        return $this;
    }

    public function addToTeamStart(\Petrocki\IofXmlPhp\Model\TeamStartType $teamStart): self
    {
        $this->teamStart[] = $teamStart;
        return $this;
    }

    public function issetTeamStart(int|string $index): bool
    {
        return isset($this->teamStart[$index]);
    }

    public function unsetTeamStart(int|string $index): void
    {
        unset($this->teamStart[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\TeamStartType[]
     */
    public function getTeamStart(): array
    {
        return $this->teamStart;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\TeamStartType[]|null $teamStart
     */
    public function setTeamStart(?array $teamStart = null): self
    {
        $this->teamStart = $teamStart ?? [];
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

