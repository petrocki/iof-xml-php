<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing AssignedFeeType
 *
 * Contains information about a fee that has been assigned to a competitor or a team, and the amount that has been paid.
 * XSD Type: AssignedFee
 */
class AssignedFeeType
{
    private ?\DateTime $modifyTime = null;

    /**
     * The fee that has been assigned to the competitor or the team.
     */
    private ?\Petrocki\IofXmlPhp\Model\FeeType $fee = null;

    /**
     * The amount that has been paid, optionally including currency code.
     */
    private ?\Petrocki\IofXmlPhp\Model\AmountType $paidAmount = null;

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

    public function getFee(): ?\Petrocki\IofXmlPhp\Model\FeeType
    {
        return $this->fee;
    }

    public function setFee(\Petrocki\IofXmlPhp\Model\FeeType $fee): self
    {
        $this->fee = $fee;
        return $this;
    }

    public function getPaidAmount(): ?\Petrocki\IofXmlPhp\Model\AmountType
    {
        return $this->paidAmount;
    }

    public function setPaidAmount(?\Petrocki\IofXmlPhp\Model\AmountType $paidAmount = null): self
    {
        $this->paidAmount = $paidAmount;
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

