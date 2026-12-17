<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing PersonNameType
 *
 *
 * XSD Type: PersonName
 */
class PersonNameType
{
    private ?string $family = null;

    private ?string $given = null;

    public function getFamily(): ?string
    {
        return $this->family;
    }

    public function setFamily(?string $family): self
    {
        $this->family = $family;
        return $this;
    }

    public function getGiven(): ?string
    {
        return $this->given;
    }

    public function setGiven(?string $given): self
    {
        $this->given = $given;
        return $this;
    }
}

