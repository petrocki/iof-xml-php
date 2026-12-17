<?php

namespace Petrocki\IofXmlPhp\Model\EntryList;

use Petrocki\IofXmlPhp\Model\BaseMessageElementType;

/**
 * Class representing EntryListAType
 */
class EntryListAType extends BaseMessageElementType
{
    /**
     * The event that the entry list belongs to.
     */
    private ?\Petrocki\IofXmlPhp\Model\EventType $event = null;

    /**
     * The teams registered for the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\TeamEntryType[]
     */
    private array $teamEntry = [];

    /**
     * The individual competitors registered for the event.
     *
     * @var \Petrocki\IofXmlPhp\Model\PersonEntryType[]
     */
    private array $personEntry = [];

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

    public function addToTeamEntry(\Petrocki\IofXmlPhp\Model\TeamEntryType $teamEntry): self
    {
        $this->teamEntry[] = $teamEntry;
        return $this;
    }

    public function issetTeamEntry(int|string $index): bool
    {
        return isset($this->teamEntry[$index]);
    }

    public function unsetTeamEntry(int|string $index): void
    {
        unset($this->teamEntry[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\TeamEntryType[]
     */
    public function getTeamEntry(): array
    {
        return $this->teamEntry;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\TeamEntryType[]|null $teamEntry
     */
    public function setTeamEntry(?array $teamEntry = null): self
    {
        $this->teamEntry = $teamEntry ?? [];
        return $this;
    }

    public function addToPersonEntry(\Petrocki\IofXmlPhp\Model\PersonEntryType $personEntry): self
    {
        $this->personEntry[] = $personEntry;
        return $this;
    }

    public function issetPersonEntry(int|string $index): bool
    {
        return isset($this->personEntry[$index]);
    }

    public function unsetPersonEntry(int|string $index): void
    {
        unset($this->personEntry[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\PersonEntryType[]
     */
    public function getPersonEntry(): array
    {
        return $this->personEntry;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\PersonEntryType[]|null $personEntry
     */
    public function setPersonEntry(?array $personEntry = null): self
    {
        $this->personEntry = $personEntry ?? [];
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

