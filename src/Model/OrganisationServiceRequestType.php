<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing OrganisationServiceRequestType
 *
 * Service requests made by an organisation.
 * XSD Type: OrganisationServiceRequest
 */
class OrganisationServiceRequestType
{
    /**
     * The organisation that made the requests.
     */
    private ?\Petrocki\IofXmlPhp\Model\OrganisationType $organisation = null;

    /**
     * The service requests that the organisation made.
     *
     * @var \Petrocki\IofXmlPhp\Model\ServiceRequestType[]
     */
    private array $serviceRequest = [];

    /**
     * The service requests made by persons representing the organisation.
     *
     * @var \Petrocki\IofXmlPhp\Model\PersonServiceRequestType[]
     */
    private array $personServiceRequest = [];

    public function getOrganisation(): ?\Petrocki\IofXmlPhp\Model\OrganisationType
    {
        return $this->organisation;
    }

    public function setOrganisation(\Petrocki\IofXmlPhp\Model\OrganisationType $organisation): self
    {
        $this->organisation = $organisation;
        return $this;
    }

    public function addToServiceRequest(\Petrocki\IofXmlPhp\Model\ServiceRequestType $serviceRequest): self
    {
        $this->serviceRequest[] = $serviceRequest;
        return $this;
    }

    public function issetServiceRequest(int|string $index): bool
    {
        return isset($this->serviceRequest[$index]);
    }

    public function unsetServiceRequest(int|string $index): void
    {
        unset($this->serviceRequest[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ServiceRequestType[]
     */
    public function getServiceRequest(): array
    {
        return $this->serviceRequest;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ServiceRequestType[]|null $serviceRequest
     */
    public function setServiceRequest(?array $serviceRequest = null): self
    {
        $this->serviceRequest = $serviceRequest ?? [];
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
}

