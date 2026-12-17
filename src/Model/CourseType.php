<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing CourseType
 *
 * Defines a course, i.e. a number of controls including start and finish.
 * XSD Type: Course
 */
class CourseType
{
    /**
     * The number of competitors that this course has been assigned to.
     */
    private ?int $numberOfCompetitors = null;

    private ?\DateTime $modifyTime = null;

    private ?\Petrocki\IofXmlPhp\Model\IdType $id = null;

    /**
     * The name of the course.
     */
    private ?string $name = null;

    /**
     * The family or group of forked courses that the course is part of.
     */
    private ?string $courseFamily = null;

    /**
     * The length of the course, in meters.
     */
    private ?float $length = null;

    /**
     * The climb of the course, in meters, along the expected best route choice.
     */
    private ?float $climb = null;

    /**
     * The controls, including start and finish, that the course is made up of.
     *
     * @var \Petrocki\IofXmlPhp\Model\CourseControlType[]
     */
    private array $courseControl = [];

    /**
     * The id of the map used for this course.
     */
    private ?int $mapId = null;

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

    public function getCourseFamily(): ?string
    {
        return $this->courseFamily;
    }

    public function setCourseFamily(?string $courseFamily): self
    {
        $this->courseFamily = $courseFamily;
        return $this;
    }

    public function getLength(): ?float
    {
        return $this->length;
    }

    public function setLength(?float $length): self
    {
        $this->length = $length;
        return $this;
    }

    public function getClimb(): ?float
    {
        return $this->climb;
    }

    public function setClimb(?float $climb): self
    {
        $this->climb = $climb;
        return $this;
    }

    public function addToCourseControl(\Petrocki\IofXmlPhp\Model\CourseControlType $courseControl): self
    {
        $this->courseControl[] = $courseControl;
        return $this;
    }

    public function issetCourseControl(int|string $index): bool
    {
        return isset($this->courseControl[$index]);
    }

    public function unsetCourseControl(int|string $index): void
    {
        unset($this->courseControl[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\CourseControlType[]
     */
    public function getCourseControl(): array
    {
        return $this->courseControl;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\CourseControlType[] $courseControl
     */
    public function setCourseControl(array $courseControl): self
    {
        $this->courseControl = $courseControl;
        return $this;
    }

    public function getMapId(): ?int
    {
        return $this->mapId;
    }

    public function setMapId(?int $mapId): self
    {
        $this->mapId = $mapId;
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

