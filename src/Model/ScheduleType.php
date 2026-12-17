<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ScheduleType
 *
 * Defines the schedule of sub-events that comprise the entire orienteering event, e.g. banquets, social events and awards ceremonies.
 * XSD Type: Schedule
 */
class ScheduleType
{
    private ?\DateTime $modifyTime = null;

    /**
     * The start time of the sub-event.
     */
    private ?\DateTime $startTime = null;

    /**
     * The end time of the sub-event.
     */
    private ?\DateTime $endTime = null;

    /**
     * The name or title of the sub-event.
     */
    private ?string $name = null;

    /**
     * The name of the place where the sub-event occurs.
     */
    private ?string $venue = null;

    /**
     * The geographical position of the sub-event.
     */
    private ?\Petrocki\IofXmlPhp\Model\GeoPositionType $position = null;

    /**
     * Any extra information about the sub-event.
     */
    private ?string $details = null;

    public function getModifyTime(): ?\DateTime
    {
        return $this->modifyTime;
    }

    public function setModifyTime(\DateTime $modifyTime): self
    {
        $this->modifyTime = $modifyTime;
        return $this;
    }

    public function getStartTime(): ?\DateTime
    {
        return $this->startTime;
    }

    public function setStartTime(\DateTime $startTime): self
    {
        $this->startTime = $startTime;
        return $this;
    }

    public function getEndTime(): ?\DateTime
    {
        return $this->endTime;
    }

    public function setEndTime(?\DateTime $endTime = null): self
    {
        $this->endTime = $endTime;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getVenue(): ?string
    {
        return $this->venue;
    }

    public function setVenue(?string $venue): self
    {
        $this->venue = $venue;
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

    public function getDetails(): ?string
    {
        return $this->details;
    }

    public function setDetails(?string $details): self
    {
        $this->details = $details;
        return $this;
    }
}

