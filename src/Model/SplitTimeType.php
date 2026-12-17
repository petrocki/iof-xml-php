<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing SplitTimeType
 *
 * Defines a split time at a control.
 * XSD Type: SplitTime
 */
class SplitTimeType
{
    /**
     * The status of the split time.
     */
    private ?string $status = null;

    /**
     * The code of the control.
     */
    private ?string $controlCode = null;

    /**
     * The time, in seconds, elapsed from start to punching the control. Fractions of seconds (e.g. 258.7) may be used if the time resolution is higher than one second.
     */
    private ?float $time = null;

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getControlCode(): ?string
    {
        return $this->controlCode;
    }

    public function setControlCode(?string $controlCode): self
    {
        $this->controlCode = $controlCode;
        return $this;
    }

    public function getTime(): ?float
    {
        return $this->time;
    }

    public function setTime(?float $time): self
    {
        $this->time = $time;
        return $this;
    }

    public function getExtensions(): ?\Petrocki\IofXmlPhp\Model\ExtensionsType
    {
        return $this->extensions;
    }

    public function setExtensions(?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null): self
    {
        $this->extensions = $extensions;
        return $this;
    }
}

