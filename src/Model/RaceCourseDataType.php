<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing RaceCourseDataType
 *
 * This element defines all the control and course information for a race.
 * XSD Type: RaceCourseData
 */
class RaceCourseDataType
{
    /**
     * The ordinal number of the race that the information belongs to for a multi-race event, starting at 1.
     */
    private ?int $raceNumber = null;

    /**
     * The map(s) used in this race. Usually just one map, but different courses may use different scales and/or areas.
     *
     * @var \Petrocki\IofXmlPhp\Model\MapType[]
     */
    private array $map = [];

    /**
     * All controls of the race.
     *
     * @var \Petrocki\IofXmlPhp\Model\ControlType[]
     */
    private array $control = [];

    /**
     * All courses of the race.
     *
     * @var \Petrocki\IofXmlPhp\Model\CourseType[]
     */
    private array $course = [];

    /**
     * The assignment of courses to classes.
     *
     * @var \Petrocki\IofXmlPhp\Model\ClassCourseAssignmentType[]
     */
    private array $classCourseAssignment = [];

    /**
     * The assignment of courses to individual competitors.
     *
     * @var \Petrocki\IofXmlPhp\Model\PersonCourseAssignmentType[]
     */
    private array $personCourseAssignment = [];

    /**
     * The assignment of courses to relay team members teams.
     *
     * @var \Petrocki\IofXmlPhp\Model\TeamCourseAssignmentType[]
     */
    private array $teamCourseAssignment = [];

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

    public function addToMap(\Petrocki\IofXmlPhp\Model\MapType $map): self
    {
        $this->map[] = $map;
        return $this;
    }

    public function issetMap(int|string $index): bool
    {
        return isset($this->map[$index]);
    }

    public function unsetMap(int|string $index): void
    {
        unset($this->map[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\MapType[]
     */
    public function getMap(): array
    {
        return $this->map;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\MapType[]|null $map
     */
    public function setMap(?array $map = null): self
    {
        $this->map = $map ?? [];
        return $this;
    }

    public function addToControl(\Petrocki\IofXmlPhp\Model\ControlType $control): self
    {
        $this->control[] = $control;
        return $this;
    }

    public function issetControl(int|string $index): bool
    {
        return isset($this->control[$index]);
    }

    public function unsetControl(int|string $index): void
    {
        unset($this->control[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ControlType[]
     */
    public function getControl(): array
    {
        return $this->control;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ControlType[]|null $control
     */
    public function setControl(?array $control = null): self
    {
        $this->control = $control ?? [];
        return $this;
    }

    public function addToCourse(\Petrocki\IofXmlPhp\Model\CourseType $course): self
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
     * @return \Petrocki\IofXmlPhp\Model\CourseType[]
     */
    public function getCourse(): array
    {
        return $this->course;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\CourseType[]|null $course
     */
    public function setCourse(?array $course = null): self
    {
        $this->course = $course ?? [];
        return $this;
    }

    public function addToClassCourseAssignment(\Petrocki\IofXmlPhp\Model\ClassCourseAssignmentType $classCourseAssignment): self
    {
        $this->classCourseAssignment[] = $classCourseAssignment;
        return $this;
    }

    public function issetClassCourseAssignment(int|string $index): bool
    {
        return isset($this->classCourseAssignment[$index]);
    }

    public function unsetClassCourseAssignment(int|string $index): void
    {
        unset($this->classCourseAssignment[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ClassCourseAssignmentType[]
     */
    public function getClassCourseAssignment(): array
    {
        return $this->classCourseAssignment;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ClassCourseAssignmentType[]|null $classCourseAssignment
     */
    public function setClassCourseAssignment(?array $classCourseAssignment = null): self
    {
        $this->classCourseAssignment = $classCourseAssignment ?? [];
        return $this;
    }

    public function addToPersonCourseAssignment(\Petrocki\IofXmlPhp\Model\PersonCourseAssignmentType $personCourseAssignment): self
    {
        $this->personCourseAssignment[] = $personCourseAssignment;
        return $this;
    }

    public function issetPersonCourseAssignment(int|string $index): bool
    {
        return isset($this->personCourseAssignment[$index]);
    }

    public function unsetPersonCourseAssignment(int|string $index): void
    {
        unset($this->personCourseAssignment[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\PersonCourseAssignmentType[]
     */
    public function getPersonCourseAssignment(): array
    {
        return $this->personCourseAssignment;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\PersonCourseAssignmentType[]|null $personCourseAssignment
     */
    public function setPersonCourseAssignment(?array $personCourseAssignment = null): self
    {
        $this->personCourseAssignment = $personCourseAssignment ?? [];
        return $this;
    }

    public function addToTeamCourseAssignment(\Petrocki\IofXmlPhp\Model\TeamCourseAssignmentType $teamCourseAssignment): self
    {
        $this->teamCourseAssignment[] = $teamCourseAssignment;
        return $this;
    }

    public function issetTeamCourseAssignment(int|string $index): bool
    {
        return isset($this->teamCourseAssignment[$index]);
    }

    public function unsetTeamCourseAssignment(int|string $index): void
    {
        unset($this->teamCourseAssignment[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\TeamCourseAssignmentType[]
     */
    public function getTeamCourseAssignment(): array
    {
        return $this->teamCourseAssignment;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\TeamCourseAssignmentType[]|null $teamCourseAssignment
     */
    public function setTeamCourseAssignment(?array $teamCourseAssignment = null): self
    {
        $this->teamCourseAssignment = $teamCourseAssignment ?? [];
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

