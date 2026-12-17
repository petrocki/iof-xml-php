<?php

namespace Petrocki\IofXmlPhp\Model\ServiceRequestList;

use Petrocki\IofXmlPhp\Model\BaseMessageElementType;

/**
 * Class representing ServiceRequestListAType
 */
class ServiceRequestListAType extends BaseMessageElementType
{
    /**
     * The event that the service requests are valid for.
     */
    private ?\Petrocki\IofXmlPhp\Model\EventType $event = null;

    /**
     * Service requests made by organisations.
     *
     * @var \Petrocki\IofXmlPhp\Model\OrganisationServiceRequestType[]
     */
    private array $organisationServiceRequest = [];

    /**
     * Service requests made by persons.
     *
     * @var \Petrocki\IofXmlPhp\Model\PersonServiceRequestType[]
     */
    private array $personServiceRequest = [];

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

    public function addToOrganisationServiceRequest(\Petrocki\IofXmlPhp\Model\OrganisationServiceRequestType $organisationServiceRequest): self
    {
        $this->organisationServiceRequest[] = $organisationServiceRequest;
        return $this;
    }

    public function issetOrganisationServiceRequest(int|string $index): bool
    {
        return isset($this->organisationServiceRequest[$index]);
    }

    public function unsetOrganisationServiceRequest(int|string $index): void
    {
        unset($this->organisationServiceRequest[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\OrganisationServiceRequestType[]
     */
    public function getOrganisationServiceRequest(): array
    {
        return $this->organisationServiceRequest;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\OrganisationServiceRequestType[]|null $organisationServiceRequest
     */
    public function setOrganisationServiceRequest(?array $organisationServiceRequest = null): self
    {
        $this->organisationServiceRequest = $organisationServiceRequest ?? [];
        return $this;
    }

    public function addToPersonServiceRequest(\Petrocki\IofXmlPhp\Model\PersonServiceRequestType $personServiceRequest): self
    {
        $this->personServiceRequest[] = $personServiceRequest;
        return $this;
    }

    public function issetPersonServiceRequest(int|string $index): bool
    {
        return isset($this->personServiceRequest[$index]);
    }

    public function unsetPersonServiceRequest(int|string $index): void
    {
        unset($this->personServiceRequest[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\PersonServiceRequestType[]
     */
    public function getPersonServiceRequest(): array
    {
        return $this->personServiceRequest;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\PersonServiceRequestType[]|null $personServiceRequest
     */
    public function setPersonServiceRequest(?array $personServiceRequest = null): self
    {
        $this->personServiceRequest = $personServiceRequest ?? [];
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

