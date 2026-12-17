<?php

namespace Petrocki\IofXmlPhp\Model\ResultList;

use Petrocki\IofXmlPhp\Model\BaseMessageElementType;

/**
 * Class representing ResultListAType
 */
class ResultListAType extends BaseMessageElementType
{
    /**
     * The status of the result list.
     */
    private ?string $status = null;

    /**
     * The event that the result lists belong to.
     */
    private ?\Petrocki\IofXmlPhp\Model\EventType $event = null;

    /**
     * Result lists for the classes in the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\ClassResultType[]
     */
    private array $classResult = [];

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

    public function getEvent(): ?\Petrocki\IofXmlPhp\Model\EventType
    {
        return $this->event;
    }

    public function setEvent(\Petrocki\IofXmlPhp\Model\EventType $event): self
    {
        $this->event = $event;
        return $this;
    }

    public function addToClassResult(\Petrocki\IofXmlPhp\Model\ClassResultType $classResult): self
    {
        $this->classResult[] = $classResult;
        return $this;
    }

    public function issetClassResult(int|string $index): bool
    {
        return isset($this->classResult[$index]);
    }

    public function unsetClassResult(int|string $index): void
    {
        unset($this->classResult[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ClassResultType[]
     */
    public function getClassResult(): array
    {
        return $this->classResult;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ClassResultType[]|null $classResult
     */
    public function setClassResult(?array $classResult = null): self
    {
        $this->classResult = $classResult ?? [];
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

