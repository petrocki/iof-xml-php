<?php

namespace Petrocki\IofXmlPhp\Model\ControlCardList;

use Petrocki\IofXmlPhp\Model\BaseMessageElementType;

/**
 * Class representing ControlCardListAType
 */
class ControlCardListAType extends BaseMessageElementType
{
    /**
     * The owner of the control cards.
     */
    private ?string $owner = null;

    /**
     * The control cards.
     *
     * @var \Petrocki\IofXmlPhp\Model\ControlCardType[]
     */
    private array $controlCard = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getOwner(): ?string
    {
        return $this->owner;
    }

    public function setOwner(?string $owner): self
    {
        $this->owner = $owner;
        return $this;
    }

    public function addToControlCard(\Petrocki\IofXmlPhp\Model\ControlCardType $controlCard): self
    {
        $this->controlCard[] = $controlCard;
        return $this;
    }

    public function issetControlCard(int|string $index): bool
    {
        return isset($this->controlCard[$index]);
    }

    public function unsetControlCard(int|string $index): void
    {
        unset($this->controlCard[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ControlCardType[]
     */
    public function getControlCard(): array
    {
        return $this->controlCard;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ControlCardType[] $controlCard
     */
    public function setControlCard(array $controlCard): self
    {
        $this->controlCard = $controlCard;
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

