<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing StartNameType
 *
 *
 * XSD Type: StartName
 */
class StartNameType
{
    private ?string $__value = null;

    /**
     * The ordinal number of the race that the information belongs to for a multi-race event, starting at 1.
     */
    private ?int $raceNumber = null;

    public function __construct(string $value)
    {
        $this->value($value);
    }

    public function value(): ?string
    {
        if ([] !== $args = func_get_args()) {
            $this->__value = $args[0];
        }
        return $this->__value;
    }

    public function __toString(): string
    {
        return strval($this->__value);
    }

    public function getRaceNumber(): ?int
    {
        return $this->raceNumber;
    }

    public function setRaceNumber(?int $raceNumber): self
    {
        $this->raceNumber = $raceNumber;
        return $this;
    }
}

