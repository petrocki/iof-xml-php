<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ScoreType
 *
 * The score earned in an event for some purpose, e.g. a ranking list. The 'type' attribute is used to specify which purpose.
 * XSD Type: Score
 */
class ScoreType
{
    private ?float $__value = null;

    private ?string $type = null;

    public function __construct(float $value)
    {
        $this->value($value);
    }

    public function value(): ?float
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

