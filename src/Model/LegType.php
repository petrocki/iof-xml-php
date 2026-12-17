<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing LegType
 *
 * Defines extra information for a relay leg.
 * XSD Type: Leg
 */
class LegType
{
    /**
     * The minimum number of competitors in case of a parallel leg.
     */
    private ?int $minNumberOfCompetitors = null;

    /**
     * The maximum number of competitors in case of a parallel leg.
     */
    private ?int $maxNumberOfCompetitors = null;

    /**
     * The name of the leg, if not sequentially named.
     */
    private ?string $name = null;

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getMinNumberOfCompetitors(): ?int
    {
        return $this->minNumberOfCompetitors;
    }

    public function setMinNumberOfCompetitors(?int $minNumberOfCompetitors): self
    {
        $this->minNumberOfCompetitors = $minNumberOfCompetitors;
        return $this;
    }

    public function getMaxNumberOfCompetitors(): ?int
    {
        return $this->maxNumberOfCompetitors;
    }

    public function setMaxNumberOfCompetitors(?int $maxNumberOfCompetitors): self
    {
        $this->maxNumberOfCompetitors = $maxNumberOfCompetitors;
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

