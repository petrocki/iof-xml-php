<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing SimpleRaceCourseType
 *
 * Defines a course for a certain race, excluding controls.
 * XSD Type: SimpleRaceCourse
 */
class SimpleRaceCourseType extends SimpleCourseType
{
    /**
     * The ordinal number of the race that the information belongs to for a multi-race event, starting at 1.
     */
    private ?int $raceNumber = null;

    public function getRaceNumber(): ?int
    {
        return $this->raceNumber;
    }

    public function setRaceNumber(?int $raceNumber): self
    {
        $this->raceNumber = $raceNumber;
        return $this;
    }
}

