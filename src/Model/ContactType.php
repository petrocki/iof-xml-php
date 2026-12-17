<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ContactType
 *
 * Contact information for a person, organisation or other entity.
 * XSD Type: Contact
 */
class ContactType
{
    private ?string $__value = null;

    private ?string $type = null;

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

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;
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

