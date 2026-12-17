<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ControlCardType
 *
 * The unique identifier of the control card, i.e. card number.
 * XSD Type: ControlCard
 */
class ControlCardType
{
    private ?string $__value = null;

    /**
     * The manufacturer of the punching system, e.g. 'SI' or 'Emit'.
     */
    private ?string $punchingSystem = null;

    private ?\DateTime $modifyTime = null;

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

    public function getPunchingSystem(): ?string
    {
        return $this->punchingSystem;
    }

    public function setPunchingSystem(?string $punchingSystem): self
    {
        $this->punchingSystem = $punchingSystem;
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
}

