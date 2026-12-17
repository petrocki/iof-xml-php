<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing StartTimeAllocationRequestType
 *
 * Used to state start time allocation requests. It consists of a possible reference Organisation or Person and the allocation request, e.g. late start or grouped with the reference Organisation/Person. This way it is possible to state requests to the event organizer so that e.g. all members of an organisation has start times close to each other - or parents have start times far from each other. It is totally up to the event software and organizers whether they will support such requests.
 * XSD Type: StartTimeAllocationRequest
 */
class StartTimeAllocationRequestType
{
    /**
     * The type of start time allocation request.
     */
    private ?string $type = null;

    /**
     * The reference organisation for the start time allocation request.
     */
    private ?\Petrocki\IofXmlPhp\Model\OrganisationType $organisation = null;

    /**
     * The reference person for the start time allocation request.
     */
    private ?\Petrocki\IofXmlPhp\Model\PersonType $person = null;

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getOrganisation(): ?\Petrocki\IofXmlPhp\Model\OrganisationType
    {
        return $this->organisation;
    }

    public function setOrganisation(?\Petrocki\IofXmlPhp\Model\OrganisationType $organisation = null): self
    {
        $this->organisation = $organisation;
        return $this;
    }

    public function getPerson(): ?\Petrocki\IofXmlPhp\Model\PersonType
    {
        return $this->person;
    }

    public function setPerson(?\Petrocki\IofXmlPhp\Model\PersonType $person = null): self
    {
        $this->person = $person;
        return $this;
    }
}

