<?php

namespace Petrocki\IofXmlPhp\Model\StartList;

use Petrocki\IofXmlPhp\Model\BaseMessageElementType;

/**
 * Class representing StartListAType
 */
class StartListAType extends BaseMessageElementType
{
    /**
     * The event that the start lists belong to.
     */
    private ?\Petrocki\IofXmlPhp\Model\EventType $event = null;

    /**
     * Start lists for the classes in the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\ClassStartType[]
     */
    private array $classStart = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getEvent(): ?\Petrocki\IofXmlPhp\Model\EventType
    {
        return $this->event;
    }

    public function setEvent(\Petrocki\IofXmlPhp\Model\EventType $event): self
    {
        $this->event = $event;
        return $this;
    }

    public function addToClassStart(\Petrocki\IofXmlPhp\Model\ClassStartType $classStart): self
    {
        $this->classStart[] = $classStart;
        return $this;
    }

    public function issetClassStart(int|string $index): bool
    {
        return isset($this->classStart[$index]);
    }

    public function unsetClassStart(int|string $index): void
    {
        unset($this->classStart[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ClassStartType[]
     */
    public function getClassStart(): array
    {
        return $this->classStart;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ClassStartType[]|null $classStart
     */
    public function setClassStart(?array $classStart = null): self
    {
        $this->classStart = $classStart ?? [];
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

