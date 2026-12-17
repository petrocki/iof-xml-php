<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing IdType
 *
 * Identifier element, used extensively. The id should be known and common for both systems taking part in the data exchange.
 * XSD Type: Id
 */
class IdType
{
    private ?string $__value = null;

    /**
     * The issuer of the identity, e.g. World Ranking List.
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

