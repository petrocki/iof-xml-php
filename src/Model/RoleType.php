<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing RoleType
 *
 * A role defines a connection between a person and some kind of task, responsibility or engagement, e.g. being a course setter at an event.
 * XSD Type: Role
 */
class RoleType
{
    /**
     * The type of role that the person has.
     */
    private ?string $type = null;

    private ?\Petrocki\IofXmlPhp\Model\PersonType $person = null;

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getPerson(): ?\Petrocki\IofXmlPhp\Model\PersonType
    {
        return $this->person;
    }

    public function setPerson(\Petrocki\IofXmlPhp\Model\PersonType $person): self
    {
        $this->person = $person;
        return $this;
    }
}

