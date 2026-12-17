<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing EventType
 *
 *
 * XSD Type: Event
 */
class EventType
{
    private ?\DateTime $modifyTime = null;

    private ?\Petrocki\IofXmlPhp\Model\IdType $id = null;

    private ?string $name = null;

    /**
     * The start time for the first starting competitor of the event. If the event contains multiple races, this is the start time for the first starting competitor of the first race.
     */
    private ?\Petrocki\IofXmlPhp\Model\DateAndOptionalTimeType $startTime = null;

    /**
     * The expected finish time for the last finishing competitor of the event. If the event contains multiple races, this is the expected finish time for the last finishing competitor of the last race.
     */
    private ?\Petrocki\IofXmlPhp\Model\DateAndOptionalTimeType $endTime = null;

    /**
     * The status of the event. If the event is a multi-race event, and status is set per race, use the Status element of the Race element.
     */
    private ?string $status = null;

    /**
     * The classification or level of the event. If the event is a multi-race event, and classification is set per race, use the Classification element of the Race element.
     */
    private ?string $classification = null;

    /**
     * @var string[]
     */
    private array $form = [];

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
     * The classes that are available at the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\ClassType[]
     */
    private array $class = [];

    /**
     * An event consists of a number of races. The number is equal to the number of times a competitor should start. Most events contain a single race, and this elemend could then be omitted.
     *
     * @var \Petrocki\IofXmlPhp\Model\RaceType[]
     */
    private array $race = [];

    /**
     * Address and contact information to the person or organisation which registers the entries for the event.
     */
    private ?\Petrocki\IofXmlPhp\Model\EntryReceiverType $entryReceiver = null;

    /**
     * The services available for the event, e.g. accomodation and transport.
     *
     * @var \Petrocki\IofXmlPhp\Model\ServiceType[]
     */
    private array $service = [];

    /**
     * The bank account for the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\AccountType[]
     */
    private array $account = [];

    /**
     * URLs to various types of additional information regarding the event, e.g. event website or result list.
     *
     * @var \Petrocki\IofXmlPhp\Model\EventURLType[]
     */
    private array $uRL = [];

    /**
     * Presents arbitrary data about the event, e.g. "Accommodation", "Local Attractions", and so on. Information present here should be defined well in advance of the event, in contrast to the 'News' element.
     *
     * @var \Petrocki\IofXmlPhp\Model\InformationItemType[]
     */
    private array $information = [];

    /**
     * Defines the schedule of events that comprise the entire orienteering event, e.g. entry deadlines, banquet and social events, and awards ceremonies.
     *
     * @var \Petrocki\IofXmlPhp\Model\ScheduleType[]
     */
    private array $schedule = [];

    /**
     * Presents "last minute information" about the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\InformationItemType[]
     */
    private array $news = [];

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

    public function getId(): ?\Petrocki\IofXmlPhp\Model\IdType
    {
        return $this->id;
    }

    public function setId(?\Petrocki\IofXmlPhp\Model\IdType $id = null): self
    {
        $this->id = $id;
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

    public function addToForm(string $form): self
    {
        $this->form[] = $form;
        return $this;
    }

    public function issetForm(int|string $index): bool
    {
        return isset($this->form[$index]);
    }

    public function unsetForm(int|string $index): void
    {
        unset($this->form[$index]);
    }

    /**
     * @return string[]
     */
    public function getForm(): array
    {
        return $this->form;
    }

    /**
     * @param string[]|null $form
     */
    public function setForm(?array $form = null): self
    {
        $this->form = $form ?? [];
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

    public function addToRace(\Petrocki\IofXmlPhp\Model\RaceType $race): self
    {
        $this->race[] = $race;
        return $this;
    }

    public function issetRace(int|string $index): bool
    {
        return isset($this->race[$index]);
    }

    public function unsetRace(int|string $index): void
    {
        unset($this->race[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\RaceType[]
     */
    public function getRace(): array
    {
        return $this->race;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\RaceType[]|null $race
     */
    public function setRace(?array $race = null): self
    {
        $this->race = $race ?? [];
        return $this;
    }

    public function getEntryReceiver(): ?\Petrocki\IofXmlPhp\Model\EntryReceiverType
    {
        return $this->entryReceiver;
    }

    public function setEntryReceiver(?\Petrocki\IofXmlPhp\Model\EntryReceiverType $entryReceiver = null): self
    {
        $this->entryReceiver = $entryReceiver;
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

    public function addToAccount(\Petrocki\IofXmlPhp\Model\AccountType $account): self
    {
        $this->account[] = $account;
        return $this;
    }

    public function issetAccount(int|string $index): bool
    {
        return isset($this->account[$index]);
    }

    public function unsetAccount(int|string $index): void
    {
        unset($this->account[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\AccountType[]
     */
    public function getAccount(): array
    {
        return $this->account;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\AccountType[]|null $account
     */
    public function setAccount(?array $account = null): self
    {
        $this->account = $account ?? [];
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

    public function addToInformation(\Petrocki\IofXmlPhp\Model\InformationItemType $information): self
    {
        $this->information[] = $information;
        return $this;
    }

    public function issetInformation(int|string $index): bool
    {
        return isset($this->information[$index]);
    }

    public function unsetInformation(int|string $index): void
    {
        unset($this->information[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\InformationItemType[]
     */
    public function getInformation(): array
    {
        return $this->information;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\InformationItemType[]|null $information
     */
    public function setInformation(?array $information = null): self
    {
        $this->information = $information ?? [];
        return $this;
    }

    public function addToSchedule(\Petrocki\IofXmlPhp\Model\ScheduleType $schedule): self
    {
        $this->schedule[] = $schedule;
        return $this;
    }

    public function issetSchedule(int|string $index): bool
    {
        return isset($this->schedule[$index]);
    }

    public function unsetSchedule(int|string $index): void
    {
        unset($this->schedule[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ScheduleType[]
     */
    public function getSchedule(): array
    {
        return $this->schedule;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ScheduleType[]|null $schedule
     */
    public function setSchedule(?array $schedule = null): self
    {
        $this->schedule = $schedule ?? [];
        return $this;
    }

    public function addToNews(\Petrocki\IofXmlPhp\Model\InformationItemType $news): self
    {
        $this->news[] = $news;
        return $this;
    }

    public function issetNews(int|string $index): bool
    {
        return isset($this->news[$index]);
    }

    public function unsetNews(int|string $index): void
    {
        unset($this->news[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\InformationItemType[]
     */
    public function getNews(): array
    {
        return $this->news;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\InformationItemType[]|null $news
     */
    public function setNews(?array $news = null): self
    {
        $this->news = $news ?? [];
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

