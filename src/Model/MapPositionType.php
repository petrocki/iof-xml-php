<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing MapPositionType
 *
 * Defines a position in a map's coordinate system.
 * XSD Type: MapPosition
 */
class MapPositionType
{
    /**
     * The number of units right of the center of the coordinate system.
     */
    private ?float $x = null;

    /**
     * The number of units below the center of the coordinate system.
     */
    private ?float $y = null;

    /**
     * The type of unit used.
     */
    private ?string $unit = null;

    public function getX(): ?float
    {
        return $this->x;
    }

    public function setX(?float $x): self
    {
        $this->x = $x;
        return $this;
    }

    public function getY(): ?float
    {
        return $this->y;
    }

    public function setY(?float $y): self
    {
        $this->y = $y;
        return $this;
    }

    public function getUnit(): ?string
    {
        return $this->unit;
    }

    public function setUnit(?string $unit): self
    {
        $this->unit = $unit;
        return $this;
    }
}

