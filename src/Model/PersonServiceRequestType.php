<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing PersonServiceRequestType
 *
 * Service requests made by a person.
 * XSD Type: PersonServiceRequest
 */
class PersonServiceRequestType
{
    /**
     * The person that made the requests.
     */
    private ?\Petrocki\IofXmlPhp\Model\PersonType $person = null;

    /**
     * The service requests.
     *
     * @var \Petrocki\IofXmlPhp\Model\ServiceRequestType[]
     */
    private array $serviceRequest = [];

    public function getPerson(): ?\Petrocki\IofXmlPhp\Model\PersonType
    {
        return $this->person;
    }

    public function setPerson(\Petrocki\IofXmlPhp\Model\PersonType $person): self
    {
        $this->person = $person;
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
     * @param \Petrocki\IofXmlPhp\Model\ServiceRequestType[] $serviceRequest
     */
    public function setServiceRequest(array $serviceRequest): self
    {
        $this->serviceRequest = $serviceRequest;
        return $this;
    }
}

