<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing SimpleCourseType
 *
 * Defines a course, excluding controls.
 * XSD Type: SimpleCourse
 */
class SimpleCourseType
{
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
     * The number of controls in the course, excluding start and finish.
     */
    private ?int $numberOfControls = null;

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

    public function getNumberOfControls(): ?int
    {
        return $this->numberOfControls;
    }

    public function setNumberOfControls(?int $numberOfControls): self
    {
        $this->numberOfControls = $numberOfControls;
        return $this;
    }
}

