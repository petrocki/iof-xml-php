<?php

namespace Petrocki\IofXmlPhp\Model\EventList;

use Petrocki\IofXmlPhp\Model\BaseMessageElementType;

/**
 * Class representing EventListAType
 */
class EventListAType extends BaseMessageElementType
{
    /**
     * @var \Petrocki\IofXmlPhp\Model\EventType[]
     */
    private array $event = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function addToEvent(\Petrocki\IofXmlPhp\Model\EventType $event): self
    {
        $this->event[] = $event;
        return $this;
    }

    public function issetEvent(int|string $index): bool
    {
        return isset($this->event[$index]);
    }

    public function unsetEvent(int|string $index): void
    {
        unset($this->event[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\EventType[]
     */
    public function getEvent(): array
    {
        return $this->event;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\EventType[]|null $event
     */
    public function setEvent(?array $event = null): self
    {
        $this->event = $event ?? [];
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

