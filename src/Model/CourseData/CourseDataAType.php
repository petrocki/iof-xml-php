<?php

namespace Petrocki\IofXmlPhp\Model\CourseData;

use Petrocki\IofXmlPhp\Model\BaseMessageElementType;

/**
 * Class representing CourseDataAType
 */
class CourseDataAType extends BaseMessageElementType
{
    /**
     * The event that the course data belongs to.
     */
    private ?\Petrocki\IofXmlPhp\Model\EventType $event = null;

    /**
     * The course data for each race; one element per race in the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\RaceCourseDataType[]
     */
    private array $raceCourseData = [];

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

    public function addToRaceCourseData(\Petrocki\IofXmlPhp\Model\RaceCourseDataType $raceCourseData): self
    {
        $this->raceCourseData[] = $raceCourseData;
        return $this;
    }

    public function issetRaceCourseData(int|string $index): bool
    {
        return isset($this->raceCourseData[$index]);
    }

    public function unsetRaceCourseData(int|string $index): void
    {
        unset($this->raceCourseData[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\RaceCourseDataType[]
     */
    public function getRaceCourseData(): array
    {
        return $this->raceCourseData;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\RaceCourseDataType[] $raceCourseData
     */
    public function setRaceCourseData(array $raceCourseData): self
    {
        $this->raceCourseData = $raceCourseData;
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

