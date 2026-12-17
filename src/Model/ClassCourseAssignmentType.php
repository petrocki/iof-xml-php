<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ClassCourseAssignmentType
 *
 * Element that connects a course with a class. Courses should be present in the RaceCourseData element and are matched on course name and/or course family. Classes are matched by 1) Id, 2) Name.
 * XSD Type: ClassCourseAssignment
 */
class ClassCourseAssignmentType
{
    /**
     * The number of competitors in the class. A competitor corresponds to a person (if an individual event) or a team (if a team or relay event).
     */
    private ?int $numberOfCompetitors = null;

    /**
     * The id of the class.
     */
    private ?\Petrocki\IofXmlPhp\Model\IdType $classId = null;

    /**
     * The name of the class.
     */
    private ?string $className = null;

    /**
     * The legs that the course can be assigned to in a relay class. This element can be omitted for individual classes.
     *
     * @var int[]
     */
    private array $allowedOnLeg = [];

    /**
     * The name of the course.
     */
    private ?string $courseName = null;

    /**
     * The family or group of forked courses that the course is part of.
     */
    private ?string $courseFamily = null;

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getNumberOfCompetitors(): ?int
    {
        return $this->numberOfCompetitors;
    }

    public function setNumberOfCompetitors(?int $numberOfCompetitors): self
    {
        $this->numberOfCompetitors = $numberOfCompetitors;
        return $this;
    }

    public function getClassId(): ?\Petrocki\IofXmlPhp\Model\IdType
    {
        return $this->classId;
    }

    public function setClassId(?\Petrocki\IofXmlPhp\Model\IdType $classId = null): self
    {
        $this->classId = $classId;
        return $this;
    }

    public function getClassName(): ?string
    {
        return $this->className;
    }

    public function setClassName(?string $className): self
    {
        $this->className = $className;
        return $this;
    }

    public function addToAllowedOnLeg(int $allowedOnLeg): self
    {
        $this->allowedOnLeg[] = $allowedOnLeg;
        return $this;
    }

    public function issetAllowedOnLeg(int|string $index): bool
    {
        return isset($this->allowedOnLeg[$index]);
    }

    public function unsetAllowedOnLeg(int|string $index): void
    {
        unset($this->allowedOnLeg[$index]);
    }

    /**
     * @return int[]
     */
    public function getAllowedOnLeg(): array
    {
        return $this->allowedOnLeg;
    }

    /**
     * @param int[]|null $allowedOnLeg
     */
    public function setAllowedOnLeg(?array $allowedOnLeg = null): self
    {
        $this->allowedOnLeg = $allowedOnLeg ?? [];
        return $this;
    }

    public function getCourseName(): ?string
    {
        return $this->courseName;
    }

    public function setCourseName(?string $courseName): self
    {
        $this->courseName = $courseName;
        return $this;
    }

    public function getCourseFamily(): ?string
    {
        return $this->courseFamily;
    }

    public function setCourseFamily(?string $courseFamily): self
    {
        $this->courseFamily = $courseFamily;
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

