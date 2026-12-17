<?php

namespace Petrocki\IofXmlPhp\Model\CompetitorList;

use Petrocki\IofXmlPhp\Model\BaseMessageElementType;

/**
 * Class representing CompetitorListAType
 */
class CompetitorListAType extends BaseMessageElementType
{
    /**
     * @var \Petrocki\IofXmlPhp\Model\CompetitorType[]
     */
    private array $competitor = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function addToCompetitor(\Petrocki\IofXmlPhp\Model\CompetitorType $competitor): self
    {
        $this->competitor[] = $competitor;
        return $this;
    }

    public function issetCompetitor(int|string $index): bool
    {
        return isset($this->competitor[$index]);
    }

    public function unsetCompetitor(int|string $index): void
    {
        unset($this->competitor[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\CompetitorType[]
     */
    public function getCompetitor(): array
    {
        return $this->competitor;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\CompetitorType[]|null $competitor
     */
    public function setCompetitor(?array $competitor = null): self
    {
        $this->competitor = $competitor ?? [];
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

