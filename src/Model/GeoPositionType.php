<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing GeoPositionType
 *
 * Defines a geographical position, e.g. of a control.
 * XSD Type: GeoPosition
 */
class GeoPositionType
{
    /**
     * The longitude.
     */
    private ?float $lng = null;

    /**
     * The latitude.
     */
    private ?float $lat = null;

    /**
     * The altitude (elevation above sea level), in meters.
     */
    private ?float $alt = null;

    public function getLng(): ?float
    {
        return $this->lng;
    }

    public function setLng(?float $lng): self
    {
        $this->lng = $lng;
        return $this;
    }

    public function getLat(): ?float
    {
        return $this->lat;
    }

    public function setLat(?float $lat): self
    {
        $this->lat = $lat;
        return $this;
    }

    public function getAlt(): ?float
    {
        return $this->alt;
    }

    public function setAlt(?float $alt): self
    {
        $this->alt = $alt;
        return $this;
    }
}

