<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing PersonCourseAssignmentType
 *
 * Element that connects a course with an individual competitor. Courses should be present in the RaceCourseData element and are matched on course name and/or course family. Persons are matched by 1) BibNumber, 2) EntryId.
 * XSD Type: PersonCourseAssignment
 */
class PersonCourseAssignmentType
{
    /**
     * The id corresponding to this person's entry in an EntryList.
     */
    private ?\Petrocki\IofXmlPhp\Model\IdType $entryId = null;

    /**
     * The bib number of the person.
     */
    private ?string $bibNumber = null;

    /**
     * The name of the person.
     */
    private ?string $personName = null;

    /**
     * The name of the class that the person belongs to.
     */
    private ?string $className = null;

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

    public function getEntryId(): ?\Petrocki\IofXmlPhp\Model\IdType
    {
        return $this->entryId;
    }

    public function setEntryId(?\Petrocki\IofXmlPhp\Model\IdType $entryId = null): self
    {
        $this->entryId = $entryId;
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

    public function getPersonName(): ?string
    {
        return $this->personName;
    }

    public function setPersonName(?string $personName): self
    {
        $this->personName = $personName;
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

