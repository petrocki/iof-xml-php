<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing TeamCourseAssignmentType
 *
 * Element that connects a number of team members in a relay team to a number of courses. Teams are matched by 1) BibNumber, 2) TeamName+ClassName.
 * XSD Type: TeamCourseAssignment
 */
class TeamCourseAssignmentType
{
    /**
     * The bib number of the team.
     */
    private ?string $bibNumber = null;

    /**
     * The name of the team.
     */
    private ?string $teamName = null;

    /**
     * The name of the class that the team belongs to.
     */
    private ?string $className = null;

    /**
     * The assignment of courses to team members.
     *
     * @var \Petrocki\IofXmlPhp\Model\TeamMemberCourseAssignmentType[]
     */
    private array $teamMemberCourseAssignment = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getBibNumber(): ?string
    {
        return $this->bibNumber;
    }

    public function setBibNumber(?string $bibNumber): self
    {
        $this->bibNumber = $bibNumber;
        return $this;
    }

    public function getTeamName(): ?string
    {
        return $this->teamName;
    }

    public function setTeamName(?string $teamName): self
    {
        $this->teamName = $teamName;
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

    public function addToTeamMemberCourseAssignment(\Petrocki\IofXmlPhp\Model\TeamMemberCourseAssignmentType $teamMemberCourseAssignment): self
    {
        $this->teamMemberCourseAssignment[] = $teamMemberCourseAssignment;
        return $this;
    }

    public function issetTeamMemberCourseAssignment(int|string $index): bool
    {
        return isset($this->teamMemberCourseAssignment[$index]);
    }

    public function unsetTeamMemberCourseAssignment(int|string $index): void
    {
        unset($this->teamMemberCourseAssignment[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\TeamMemberCourseAssignmentType[]
     */
    public function getTeamMemberCourseAssignment(): array
    {
        return $this->teamMemberCourseAssignment;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\TeamMemberCourseAssignmentType[]|null $teamMemberCourseAssignment
     */
    public function setTeamMemberCourseAssignment(?array $teamMemberCourseAssignment = null): self
    {
        $this->teamMemberCourseAssignment = $teamMemberCourseAssignment ?? [];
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

