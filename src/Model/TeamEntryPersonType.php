<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing TeamEntryPersonType
 *
 * Defines a person that is part of a team entry.
 * XSD Type: TeamEntryPerson
 */
class TeamEntryPersonType
{
    /**
     * The person. Omit if the person is not known at the moment, but for example the control card is known.
     */
    private ?\Petrocki\IofXmlPhp\Model\PersonType $person = null;

    /**
     * The organisation that the person represent. Omit if this is the same as the organsiation given in the TeamEntry element.
     */
    private ?\Petrocki\IofXmlPhp\Model\OrganisationType $organisation = null;

    /**
     * For relay entries, the number of the leg that this person is taking part in.
     */
    private ?int $leg = null;

    /**
     * Defines the person's starting order within a team at a parallel relay leg.
     */
    private ?int $legOrder = null;

    /**
     * Information about the control cards (punching cards) that the person uses at the event. Multiple control cards can be specified, e.g. one for punch checking and another for timing.
     *
     * @var \Petrocki\IofXmlPhp\Model\ControlCardType[]
     */
    private array $controlCard = [];

    /**
     * Any score that is submitted together with the entry, e.g. World Ranking points.
     *
     * @var \Petrocki\IofXmlPhp\Model\ScoreType[]
     */
    private array $score = [];

    /**
     * The fees that this particular person has to pay when entering the event. In a multi-race event, there is usually one element for each race. Fees assigned to the team as a whole should be defined in the TeamEntry element.
     *
     * @var \Petrocki\IofXmlPhp\Model\AssignedFeeType[]
     */
    private array $assignedFee = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getPerson(): ?\Petrocki\IofXmlPhp\Model\PersonType
    {
        return $this->person;
    }

    public function setPerson(?\Petrocki\IofXmlPhp\Model\PersonType $person = null): self
    {
        $this->person = $person;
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

    public function getLeg(): ?int
    {
        return $this->leg;
    }

    public function setLeg(?int $leg): self
    {
        $this->leg = $leg;
        return $this;
    }

    public function getLegOrder(): ?int
    {
        return $this->legOrder;
    }

    public function setLegOrder(?int $legOrder): self
    {
        $this->legOrder = $legOrder;
        return $this;
    }

    public function addToControlCard(\Petrocki\IofXmlPhp\Model\ControlCardType $controlCard): self
    {
        $this->controlCard[] = $controlCard;
        return $this;
    }

    public function issetControlCard(int|string $index): bool
    {
        return isset($this->controlCard[$index]);
    }

    public function unsetControlCard(int|string $index): void
    {
        unset($this->controlCard[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ControlCardType[]
     */
    public function getControlCard(): array
    {
        return $this->controlCard;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ControlCardType[]|null $controlCard
     */
    public function setControlCard(?array $controlCard = null): self
    {
        $this->controlCard = $controlCard ?? [];
        return $this;
    }

    public function addToScore(\Petrocki\IofXmlPhp\Model\ScoreType $score): self
    {
        $this->score[] = $score;
        return $this;
    }

    public function issetScore(int|string $index): bool
    {
        return isset($this->score[$index]);
    }

    public function unsetScore(int|string $index): void
    {
        unset($this->score[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ScoreType[]
     */
    public function getScore(): array
    {
        return $this->score;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ScoreType[]|null $score
     */
    public function setScore(?array $score = null): self
    {
        $this->score = $score ?? [];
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

