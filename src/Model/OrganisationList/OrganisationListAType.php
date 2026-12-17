<?php

namespace Petrocki\IofXmlPhp\Model\OrganisationList;

use Petrocki\IofXmlPhp\Model\BaseMessageElementType;

/**
 * Class representing OrganisationListAType
 */
class OrganisationListAType extends BaseMessageElementType
{
    /**
     * @var \Petrocki\IofXmlPhp\Model\OrganisationType[]
     */
    private array $organisation = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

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

