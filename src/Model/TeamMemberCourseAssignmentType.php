<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing TeamMemberCourseAssignmentType
 *
 * Element that connects a course with a relay team member. Courses should be present in the RaceCourseData element and are matched on course name and/or course family. Team members are matched by 1) BibNumber, 2) Leg and LegOrder, 3) EntryId.
 * XSD Type: TeamMemberCourseAssignment
 */
class TeamMemberCourseAssignmentType
{
    /**
     * The id corresponding to this person's entry in an EntryList.
     */
    private ?\Petrocki\IofXmlPhp\Model\IdType $entryId = null;

    /**
     * The bib number of the person or the team that the person belongs to. Omit if the bib number is specified in the TeamCourseAssignment element.
     */
    private ?string $bibNumber = null;

    /**
     * For relay entries, the number of the leg that the person is taking part in.
     */
    private ?int $leg = null;

    /**
     * Defines the person's starting order within a team at a parallel relay leg.
     */
    private ?int $legOrder = null;

    /**
     * The name of the person.
     */
    private ?string $teamMemberName = null;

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

    public function getTeamMemberName(): ?string
    {
        return $this->teamMemberName;
    }

    public function setTeamMemberName(?string $teamMemberName): self
    {
        $this->teamMemberName = $teamMemberName;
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

