<?php

namespace Petrocki\IofXmlPhp\Model\TeamMemberRaceResultType;

/**
 * Class representing PositionAType
 */
class PositionAType
{
    private ?int $__value = null;

    private ?string $type = null;

    public function __construct(int $value)
    {
        $this->value($value);
    }

    public function value(): ?int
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

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;
        return $this;
    }
}

