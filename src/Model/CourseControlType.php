<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing CourseControlType
 *
 * A control included in a particular course.
 * XSD Type: CourseControl
 */
class CourseControlType
{
    /**
     * The type of the control: (ordinary) control, start, finish, crossing point or end of marked route. If this attribute is specified, it overrides the corresponding Control's type.
     */
    private ?string $type = null;

    /**
     * Non-broken sequences of course controls having randomOrder set to true can be visited in an arbitrary order.
     */
    private ?bool $randomOrder = null;

    /**
     * Any special instruction applied at the control, see the column G as defined in International Specification for Control Descriptions.
     */
    private ?string $specialInstruction = null;

    /**
     * The length of the taped route in meters. Only to be specified if specialInstruction is TapedRoute or FunnelTapedRoute and if different from the value specified in LegLength element, i.e. when Special Instruction 13.1 is used.
     */
    private ?float $tapedRouteLength = null;

    private ?\DateTime $modifyTime = null;

    /**
     * The code(s) of the control(s), without course-specific information. Specifying multiple control codes means that the competitor is required to punch one of the controls, but not all of them.
     *
     * @var string[]
     */
    private array $control = [];

    /**
     * Indicates the text shown next to the control circle, i.e. the control number.
     */
    private ?string $mapText = null;

    /**
     * Indicates the position of the center of the text relative to the center of the control circle.
     */
    private ?\Petrocki\IofXmlPhp\Model\MapPositionType $mapTextPosition = null;

    /**
     * The length in meters from the previous control on the course. For starts, this length may refer to the distance from the time start to the start flag.
     */
    private ?float $legLength = null;

    /**
     * The score of the control in score-O events.
     */
    private ?float $score = null;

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

    public function getRandomOrder(): ?bool
    {
        return $this->randomOrder;
    }

    public function setRandomOrder(?bool $randomOrder): self
    {
        $this->randomOrder = $randomOrder;
        return $this;
    }

    public function getSpecialInstruction(): ?string
    {
        return $this->specialInstruction;
    }

    public function setSpecialInstruction(?string $specialInstruction): self
    {
        $this->specialInstruction = $specialInstruction;
        return $this;
    }

    public function getTapedRouteLength(): ?float
    {
        return $this->tapedRouteLength;
    }

    public function setTapedRouteLength(?float $tapedRouteLength): self
    {
        $this->tapedRouteLength = $tapedRouteLength;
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

    public function addToControl(string $control): self
    {
        $this->control[] = $control;
        return $this;
    }

    public function issetControl(int|string $index): bool
    {
        return isset($this->control[$index]);
    }

    public function unsetControl(int|string $index): void
    {
        unset($this->control[$index]);
    }

    /**
     * @return string[]
     */
    public function getControl(): array
    {
        return $this->control;
    }

    /**
     * @param string[] $control
     */
    public function setControl(array $control): self
    {
        $this->control = $control;
        return $this;
    }

    public function getMapText(): ?string
    {
        return $this->mapText;
    }

    public function setMapText(?string $mapText): self
    {
        $this->mapText = $mapText;
        return $this;
    }

    public function getMapTextPosition(): ?\Petrocki\IofXmlPhp\Model\MapPositionType
    {
        return $this->mapTextPosition;
    }

    public function setMapTextPosition(?\Petrocki\IofXmlPhp\Model\MapPositionType $mapTextPosition = null): self
    {
        $this->mapTextPosition = $mapTextPosition;
        return $this;
    }

    public function getLegLength(): ?float
    {
        return $this->legLength;
    }

    public function setLegLength(?float $legLength): self
    {
        $this->legLength = $legLength;
        return $this;
    }

    public function getScore(): ?float
    {
        return $this->score;
    }

    public function setScore(?float $score): self
    {
        $this->score = $score;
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

