<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing MapType
 *
 * Map information, used in course setting software with regard to the "real" map.
 * XSD Type: Map
 */
class MapType
{
    private ?\Petrocki\IofXmlPhp\Model\IdType $id = null;

    /**
     * The map image.
     */
    private ?\Petrocki\IofXmlPhp\Model\ImageType $image = null;

    /**
     * The denominator of the scale of the map. 1:15000 should be represented as 15000.
     */
    private ?float $scale = null;

    /**
     * The position of the map's top left corner given in the map's coordinate system, usually (0, 0).
     */
    private ?\Petrocki\IofXmlPhp\Model\MapPositionType $mapPositionTopLeft = null;

    /**
     * The position of the map's bottom right corner given in the map's coordinate system.
     */
    private ?\Petrocki\IofXmlPhp\Model\MapPositionType $mapPositionBottomRight = null;

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getId(): ?\Petrocki\IofXmlPhp\Model\IdType
    {
        return $this->id;
    }

    public function setId(?\Petrocki\IofXmlPhp\Model\IdType $id = null): self
    {
        $this->id = $id;
        return $this;
    }

    public function getImage(): ?\Petrocki\IofXmlPhp\Model\ImageType
    {
        return $this->image;
    }

    public function setImage(?\Petrocki\IofXmlPhp\Model\ImageType $image = null): self
    {
        $this->image = $image;
        return $this;
    }

    public function getScale(): ?float
    {
        return $this->scale;
    }

    public function setScale(?float $scale): self
    {
        $this->scale = $scale;
        return $this;
    }

    public function getMapPositionTopLeft(): ?\Petrocki\IofXmlPhp\Model\MapPositionType
    {
        return $this->mapPositionTopLeft;
    }

    public function setMapPositionTopLeft(\Petrocki\IofXmlPhp\Model\MapPositionType $mapPositionTopLeft): self
    {
        $this->mapPositionTopLeft = $mapPositionTopLeft;
        return $this;
    }

    public function getMapPositionBottomRight(): ?\Petrocki\IofXmlPhp\Model\MapPositionType
    {
        return $this->mapPositionBottomRight;
    }

    public function setMapPositionBottomRight(\Petrocki\IofXmlPhp\Model\MapPositionType $mapPositionBottomRight): self
    {
        $this->mapPositionBottomRight = $mapPositionBottomRight;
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

