<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing EntryReceiverType
 *
 *
 * XSD Type: EntryReceiver
 */
class EntryReceiverType
{
    /**
     * @var \Petrocki\IofXmlPhp\Model\AddressType[]
     */
    private array $address = [];

    /**
     * @var \Petrocki\IofXmlPhp\Model\ContactType[]
     */
    private array $contact = [];

    public function addToAddress(\Petrocki\IofXmlPhp\Model\AddressType $address): self
    {
        $this->address[] = $address;
        return $this;
    }

    public function issetAddress(int|string $index): bool
    {
        return isset($this->address[$index]);
    }

    public function unsetAddress(int|string $index): void
    {
        unset($this->address[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\AddressType[]
     */
    public function getAddress(): array
    {
        return $this->address;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\AddressType[]|null $address
     */
    public function setAddress(?array $address = null): self
    {
        $this->address = $address ?? [];
        return $this;
    }

    public function addToContact(\Petrocki\IofXmlPhp\Model\ContactType $contact): self
    {
        $this->contact[] = $contact;
        return $this;
    }

    public function issetContact(int|string $index): bool
    {
        return isset($this->contact[$index]);
    }

    public function unsetContact(int|string $index): void
    {
        unset($this->contact[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ContactType[]
     */
    public function getContact(): array
    {
        return $this->contact;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ContactType[]|null $contact
     */
    public function setContact(?array $contact = null): self
    {
        $this->contact = $contact ?? [];
        return $this;
    }
}

