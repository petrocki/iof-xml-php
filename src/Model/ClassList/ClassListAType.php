<?php

namespace Petrocki\IofXmlPhp\Model\ClassList;

use Petrocki\IofXmlPhp\Model\BaseMessageElementType;

/**
 * Class representing ClassListAType
 */
class ClassListAType extends BaseMessageElementType
{
    /**
     * @var \Petrocki\IofXmlPhp\Model\ClassType[]
     */
    private array $class = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function addToClass(\Petrocki\IofXmlPhp\Model\ClassType $class): self
    {
        $this->class[] = $class;
        return $this;
    }

    public function issetClass(int|string $index): bool
    {
        return isset($this->class[$index]);
    }

    public function unsetClass(int|string $index): void
    {
        unset($this->class[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ClassType[]
     */
    public function getClass(): array
    {
        return $this->class;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ClassType[]|null $class
     */
    public function setClass(?array $class = null): self
    {
        $this->class = $class ?? [];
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

