<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing InformationItemType
 *
 * Defines a general-purpose information object containing a title and content.
 * XSD Type: InformationItem
 */
class InformationItemType
{
    private ?\DateTime $modifyTime = null;

    /**
     * A short summary of the information.
     */
    private ?string $title = null;

    /**
     * The information in detailed form.
     */
    private ?string $content = null;

    public function getModifyTime(): ?\DateTime
    {
        return $this->modifyTime;
    }

    public function setModifyTime(\DateTime $modifyTime): self
    {
        $this->modifyTime = $modifyTime;
        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): self
    {
        $this->content = $content;
        return $this;
    }
}

