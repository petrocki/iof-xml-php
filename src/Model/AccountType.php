<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing AccountType
 *
 * The bank account of an organisation or an event.
 * XSD Type: Account
 */
class AccountType
{
    private ?string $__value = null;

    /**
     * The account type.
     */
    private ?string $type = null;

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
}

