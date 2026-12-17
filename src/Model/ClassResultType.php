<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ClassResultType
 *
 * The result list for a single class containing either individual results or team results.
 * XSD Type: ClassResult
 */
class ClassResultType
{
    /**
     * The time resolution of the results, normally 1. For tenths of a second, use 0.1.
     */
    private ?float $timeResolution = null;

    private ?\DateTime $modifyTime = null;

    /**
     * The class that the result list belongs to.
     */
    private ?\Petrocki\IofXmlPhp\Model\ClassType $class = null;

    /**
     * Defines the course assigned to the class. If courses are unique per competitor, use PersonResult/Course or TeamResult/TeamMemberResult/Course instead. One element per race.
     *
     * @var \Petrocki\IofXmlPhp\Model\SimpleRaceCourseType[]
     */
    private array $course = [];

    /**
     * Results for individual competitors in the class.
     *
     * @var \Petrocki\IofXmlPhp\Model\PersonResultType[]
     */
    private array $personResult = [];

    /**
     * Results for teams in the class.
     *
     * @var \Petrocki\IofXmlPhp\Model\TeamResultType[]
     */
    private array $teamResult = [];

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

    public function addToPersonResult(\Petrocki\IofXmlPhp\Model\PersonResultType $personResult): self
    {
        $this->personResult[] = $personResult;
        return $this;
    }

    public function issetPersonResult(int|string $index): bool
    {
        return isset($this->personResult[$index]);
    }

    public function unsetPersonResult(int|string $index): void
    {
        unset($this->personResult[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\PersonResultType[]
     */
    public function getPersonResult(): array
    {
        return $this->personResult;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\PersonResultType[]|null $personResult
     */
    public function setPersonResult(?array $personResult = null): self
    {
        $this->personResult = $personResult ?? [];
        return $this;
    }

    public function addToTeamResult(\Petrocki\IofXmlPhp\Model\TeamResultType $teamResult): self
    {
        $this->teamResult[] = $teamResult;
        return $this;
    }

    public function issetTeamResult(int|string $index): bool
    {
        return isset($this->teamResult[$index]);
    }

    public function unsetTeamResult(int|string $index): void
    {
        unset($this->teamResult[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\TeamResultType[]
     */
    public function getTeamResult(): array
    {
        return $this->teamResult;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\TeamResultType[]|null $teamResult
     */
    public function setTeamResult(?array $teamResult = null): self
    {
        $this->teamResult = $teamResult ?? [];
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

