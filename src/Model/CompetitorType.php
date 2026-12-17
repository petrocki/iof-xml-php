<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing CompetitorType
 *
 * Represents information about a person in a competition context, i.e. including organisation and control card.
 * XSD Type: Competitor
 */
class CompetitorType
{
    private ?\DateTime $modifyTime = null;

    private ?\Petrocki\IofXmlPhp\Model\PersonType $person = null;

    /**
     * The organisations that the person is member of.
     *
     * @var \Petrocki\IofXmlPhp\Model\OrganisationType[]
     */
    private array $organisation = [];

    /**
     * The default control cards of the competitor.
     *
     * @var \Petrocki\IofXmlPhp\Model\ControlCardType[]
     */
    private array $controlCard = [];

    /**
     * The default classes of the competitor.
     *
     * @var \Petrocki\IofXmlPhp\Model\ClassType[]
     */
    private array $class = [];

    /**
     * Any scores, e.g. ranking scores, for the person.
     *
     * @var \Petrocki\IofXmlPhp\Model\ScoreType[]
     */
    private array $score = [];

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

    public function getPerson(): ?\Petrocki\IofXmlPhp\Model\PersonType
    {
        return $this->person;
    }

    public function setPerson(\Petrocki\IofXmlPhp\Model\PersonType $person): self
    {
        $this->person = $person;
        return $this;
    }

    public function addToOrganisation(\Petrocki\IofXmlPhp\Model\OrganisationType $organisation): self
    {
        $this->organisation[] = $organisation;
        return $this;
    }

    public function issetOrganisation(int|string $index): bool
    {
        return isset($this->organisation[$index]);
    }

    public function unsetOrganisation(int|string $index): void
    {
        unset($this->organisation[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\OrganisationType[]
     */
    public function getOrganisation(): array
    {
        return $this->organisation;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\OrganisationType[]|null $organisation
     */
    public function setOrganisation(?array $organisation = null): self
    {
        $this->organisation = $organisation ?? [];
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

