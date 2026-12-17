<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ControlType
 *
 * Defines a control, without any relationship to a particular course.
 * XSD Type: Control
 */
class ControlType
{
    /**
     * The type of the control: (ordinary) control, start, finish, crossing point or end of marked route. This attribute can be overridden on the CourseControl level.
     */
    private ?string $type = null;

    private ?\DateTime $modifyTime = null;

    /**
     * The code of the control.
     */
    private ?\Petrocki\IofXmlPhp\Model\IdType $id = null;

    /**
     * If the control has multiple punching units with separate codes, specify all these codes using elements of this kind. Omit this element if there is a single punching unit whose code is the same as the control code.
     *
     * @var \Petrocki\IofXmlPhp\Model\IdType[]
     */
    private array $punchingUnitId = [];

    /**
     * The name of the control, used for e.g. online controls ('spectator control', 'prewarning').
     *
     * @var \Petrocki\IofXmlPhp\Model\LanguageStringType[]
     */
    private array $name = [];

    /**
     * The geographical position of the control.
     */
    private ?\Petrocki\IofXmlPhp\Model\GeoPositionType $position = null;

    /**
     * The position of the control according to tha map's coordinate system.
     */
    private ?\Petrocki\IofXmlPhp\Model\MapPositionType $mapPosition = null;

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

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

    public function getId(): ?\Petrocki\IofXmlPhp\Model\IdType
    {
        return $this->id;
    }

    public function setId(?\Petrocki\IofXmlPhp\Model\IdType $id = null): self
    {
        $this->id = $id;
        return $this;
    }

    public function addToPunchingUnitId(\Petrocki\IofXmlPhp\Model\IdType $punchingUnitId): self
    {
        $this->punchingUnitId[] = $punchingUnitId;
        return $this;
    }

    public function issetPunchingUnitId(int|string $index): bool
    {
        return isset($this->punchingUnitId[$index]);
    }

    public function unsetPunchingUnitId(int|string $index): void
    {
        unset($this->punchingUnitId[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\IdType[]
     */
    public function getPunchingUnitId(): array
    {
        return $this->punchingUnitId;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\IdType[]|null $punchingUnitId
     */
    public function setPunchingUnitId(?array $punchingUnitId = null): self
    {
        $this->punchingUnitId = $punchingUnitId ?? [];
        return $this;
    }

    public function addToName(\Petrocki\IofXmlPhp\Model\LanguageStringType $name): self
    {
        $this->name[] = $name;
        return $this;
    }

    public function issetName(int|string $index): bool
    {
        return isset($this->name[$index]);
    }

    public function unsetName(int|string $index): void
    {
        unset($this->name[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\LanguageStringType[]
     */
    public function getName(): array
    {
        return $this->name;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\LanguageStringType[]|null $name
     */
    public function setName(?array $name = null): self
    {
        $this->name = $name ?? [];
        return $this;
    }

    public function getPosition(): ?\Petrocki\IofXmlPhp\Model\GeoPositionType
    {
        return $this->position;
    }

    public function setPosition(?\Petrocki\IofXmlPhp\Model\GeoPositionType $position = null): self
    {
        $this->position = $position;
        return $this;
    }

    public function getMapPosition(): ?\Petrocki\IofXmlPhp\Model\MapPositionType
    {
        return $this->mapPosition;
    }

    public function setMapPosition(?\Petrocki\IofXmlPhp\Model\MapPositionType $mapPosition = null): self
    {
        $this->mapPosition = $mapPosition;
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

