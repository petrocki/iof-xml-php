<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing RaceType
 *
 * An event consists of a number of races. The number is equal to the number of times a competitor should start.
 * XSD Type: Race
 */
class RaceType
{
    private ?\DateTime $modifyTime = null;

    /**
     * The ordinal number of the race in the multi-race event, starting at 1.
     */
    private ?int $raceNumber = null;

    private ?string $name = null;

    /**
     * The start time for the first starting competitor of the race.
     */
    private ?\Petrocki\IofXmlPhp\Model\DateAndOptionalTimeType $startTime = null;

    /**
     * The time when the finish closes.
     */
    private ?\Petrocki\IofXmlPhp\Model\DateAndOptionalTimeType $endTime = null;

    /**
     * The status of the race. This element overrides the Status element of the parent Event element.
     */
    private ?string $status = null;

    /**
     * The classification or level of the race. This element overrides the Classification element of the parent Event element.
     */
    private ?string $classification = null;

    /**
     * The geographical location of the arena.
     */
    private ?\Petrocki\IofXmlPhp\Model\GeoPositionType $position = null;

    /**
     * @var string[]
     */
    private array $discipline = [];

    /**
     * The organisations that organise the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\OrganisationType[]
     */
    private array $organiser = [];

    /**
     * The main officials of the event, e.g. course setter and event president.
     *
     * @var \Petrocki\IofXmlPhp\Model\RoleType[]
     */
    private array $official = [];

    /**
     * The services available for the race, e.g. accomodation and transport.
     *
     * @var \Petrocki\IofXmlPhp\Model\ServiceType[]
     */
    private array $service = [];

    /**
     * URLs to various types of additional information regarding the event, e.g. event website or result list.
     *
     * @var \Petrocki\IofXmlPhp\Model\EventURLType[]
     */
    private array $uRL = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getModifyTime(): ?\DateTime
    {
        return $this->modifyTime;
    }

    public function setModifyTime(\DateTime $modifyTime): self
    {
        $this->modifyTime = $modifyTime;
        return $this;
    }

    public function getRaceNumber(): ?int
    {
        return $this->raceNumber;
    }

    public function setRaceNumber(?int $raceNumber): self
    {
        $this->raceNumber = $raceNumber;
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

    public function getStartTime(): ?\Petrocki\IofXmlPhp\Model\DateAndOptionalTimeType
    {
        return $this->startTime;
    }

    public function setStartTime(?\Petrocki\IofXmlPhp\Model\DateAndOptionalTimeType $startTime = null): self
    {
        $this->startTime = $startTime;
        return $this;
    }

    public function getEndTime(): ?\Petrocki\IofXmlPhp\Model\DateAndOptionalTimeType
    {
        return $this->endTime;
    }

    public function setEndTime(?\Petrocki\IofXmlPhp\Model\DateAndOptionalTimeType $endTime = null): self
    {
        $this->endTime = $endTime;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getClassification(): ?string
    {
        return $this->classification;
    }

    public function setClassification(?string $classification): self
    {
        $this->classification = $classification;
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

    public function addToDiscipline(string $discipline): self
    {
        $this->discipline[] = $discipline;
        return $this;
    }

    public function issetDiscipline(int|string $index): bool
    {
        return isset($this->discipline[$index]);
    }

    public function unsetDiscipline(int|string $index): void
    {
        unset($this->discipline[$index]);
    }

    /**
     * @return string[]
     */
    public function getDiscipline(): array
    {
        return $this->discipline;
    }

    /**
     * @param string[]|null $discipline
     */
    public function setDiscipline(?array $discipline = null): self
    {
        $this->discipline = $discipline ?? [];
        return $this;
    }

    public function addToOrganiser(\Petrocki\IofXmlPhp\Model\OrganisationType $organiser): self
    {
        $this->organiser[] = $organiser;
        return $this;
    }

    public function issetOrganiser(int|string $index): bool
    {
        return isset($this->organiser[$index]);
    }

    public function unsetOrganiser(int|string $index): void
    {
        unset($this->organiser[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\OrganisationType[]
     */
    public function getOrganiser(): array
    {
        return $this->organiser;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\OrganisationType[]|null $organiser
     */
    public function setOrganiser(?array $organiser = null): self
    {
        $this->organiser = $organiser ?? [];
        return $this;
    }

    public function addToOfficial(\Petrocki\IofXmlPhp\Model\RoleType $official): self
    {
        $this->official[] = $official;
        return $this;
    }

    public function issetOfficial(int|string $index): bool
    {
        return isset($this->official[$index]);
    }

    public function unsetOfficial(int|string $index): void
    {
        unset($this->official[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\RoleType[]
     */
    public function getOfficial(): array
    {
        return $this->official;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\RoleType[]|null $official
     */
    public function setOfficial(?array $official = null): self
    {
        $this->official = $official ?? [];
        return $this;
    }

    public function addToService(\Petrocki\IofXmlPhp\Model\ServiceType $service): self
    {
        $this->service[] = $service;
        return $this;
    }

    public function issetService(int|string $index): bool
    {
        return isset($this->service[$index]);
    }

    public function unsetService(int|string $index): void
    {
        unset($this->service[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ServiceType[]
     */
    public function getService(): array
    {
        return $this->service;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ServiceType[]|null $service
     */
    public function setService(?array $service = null): self
    {
        $this->service = $service ?? [];
        return $this;
    }

    public function addToURL(\Petrocki\IofXmlPhp\Model\EventURLType $uRL): self
    {
        $this->uRL[] = $uRL;
        return $this;
    }

    public function issetURL(int|string $index): bool
    {
        return isset($this->uRL[$index]);
    }

    public function unsetURL(int|string $index): void
    {
        unset($this->uRL[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\EventURLType[]
     */
    public function getURL(): array
    {
        return $this->uRL;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\EventURLType[]|null $uRL
     */
    public function setURL(?array $uRL = null): self
    {
        $this->uRL = $uRL ?? [];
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

