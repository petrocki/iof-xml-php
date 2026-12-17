<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing DateAndOptionalTimeType
 *
 * Defines a point in time which either is known by date and time, or just by date. May be used for event dates, when the event date is decided before the time of the first start.
 * XSD Type: DateAndOptionalTime
 */
class DateAndOptionalTimeType
{
    /**
     * The date part, expressed in ISO 8601 format.
     */
    private ?\DateTime $date = null;

    /**
     * The time part, expressed in ISO 8601 format.
     */
    private ?\DateTime $time = null;

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): self
    {
        $this->date = $date;
        return $this;
    }

    public function getTime(): ?\DateTime
    {
        return $this->time;
    }

    public function setTime(?\DateTime $time = null): self
    {
        $this->time = $time;
        return $this;
    }
}

