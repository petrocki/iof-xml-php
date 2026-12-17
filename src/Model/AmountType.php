<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing AmountType
 *
 * Defines a monetary amount.
 * XSD Type: Amount
 */
class AmountType
{
    private ?float $__value = null;

    private ?string $currency = null;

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

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(?string $currency): self
    {
        $this->currency = $currency;
        return $this;
    }
}

