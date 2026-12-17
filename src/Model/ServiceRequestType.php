<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ServiceRequestType
 *
 *
 * XSD Type: ServiceRequest
 */
class ServiceRequestType
{
    private ?\DateTime $modifyTime = null;

    private ?\Petrocki\IofXmlPhp\Model\IdType $id = null;

    /**
     * The service that is requested.
     */
    private ?\Petrocki\IofXmlPhp\Model\ServiceType $service = null;

    /**
     * The quantity (number of instances) of the service that is requested.
     */
    private ?float $requestedQuantity = null;

    /**
     * The quantity (number of instances) of the service that has been delivered. Can differ from RequestedQuantity when the available number of instances of a service is limited.
     */
    private ?float $deliveredQuantity = null;

    /**
     * Any extra information or comment attached to the service request.
     */
    private ?string $comment = null;

    /**
     * The fees related to this service request.
     *
     * @var \Petrocki\IofXmlPhp\Model\AssignedFeeType[]
     */
    private array $assignedFee = [];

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

    public function getService(): ?\Petrocki\IofXmlPhp\Model\ServiceType
    {
        return $this->service;
    }

    public function setService(\Petrocki\IofXmlPhp\Model\ServiceType $service): self
    {
        $this->service = $service;
        return $this;
    }

    public function getRequestedQuantity(): ?float
    {
        return $this->requestedQuantity;
    }

    public function setRequestedQuantity(?float $requestedQuantity): self
    {
        $this->requestedQuantity = $requestedQuantity;
        return $this;
    }

    public function getDeliveredQuantity(): ?float
    {
        return $this->deliveredQuantity;
    }

    public function setDeliveredQuantity(?float $deliveredQuantity): self
    {
        $this->deliveredQuantity = $deliveredQuantity;
        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): self
    {
        $this->comment = $comment;
        return $this;
    }

    public function addToAssignedFee(\Petrocki\IofXmlPhp\Model\AssignedFeeType $assignedFee): self
    {
        $this->assignedFee[] = $assignedFee;
        return $this;
    }

    public function issetAssignedFee(int|string $index): bool
    {
        return isset($this->assignedFee[$index]);
    }

    public function unsetAssignedFee(int|string $index): void
    {
        unset($this->assignedFee[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\AssignedFeeType[]
     */
    public function getAssignedFee(): array
    {
        return $this->assignedFee;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\AssignedFeeType[]|null $assignedFee
     */
    public function setAssignedFee(?array $assignedFee = null): self
    {
        $this->assignedFee = $assignedFee ?? [];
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

