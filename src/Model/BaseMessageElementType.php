<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing BaseMessageElementType
 *
 * The base message element that all message elements extend.
 * XSD Type: BaseMessageElement
 */
class BaseMessageElementType
{
    /**
     * The version of the IOF Interface Standard that the file conforms to.
     */
    private ?string $iofVersion = null;

    /**
     * The time when the file was created.
     */
    private ?\DateTime $createTime = null;

    /**
     * The name of the software that created the file.
     */
    private ?string $creator = null;

    public function getIofVersion(): ?string
    {
        return $this->iofVersion;
    }

    public function setIofVersion(?string $iofVersion): self
    {
        $this->iofVersion = $iofVersion;
        return $this;
    }

    public function getCreateTime(): ?\DateTime
    {
        return $this->createTime;
    }

    public function setCreateTime(\DateTime $createTime): self
    {
        $this->createTime = $createTime;
        return $this;
    }

    public function getCreator(): ?string
    {
        return $this->creator;
    }

    public function setCreator(?string $creator): self
    {
        $this->creator = $creator;
        return $this;
    }
}

