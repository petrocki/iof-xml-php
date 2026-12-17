<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ImageType
 *
 *
 * XSD Type: Image
 */
class ImageType
{
    private ?string $__value = null;

    /**
     * The url to the image if it is stored externally (i.e. not as base64-encoded binary data).
     */
    private ?string $url = null;

    /**
     * The type of the image file, e.g. image/jpeg. Refer to https://www.iana.org/assignments/media-types/media-types.xhtml#image for available media types.
     */
    private ?string $mediaType = null;

    /**
     * The width of the image in pixels.
     */
    private ?int $width = null;

    /**
     * The height of the image in pixels.
     */
    private ?int $height = null;

    /**
     * The resolution of the image in dpi.
     */
    private ?float $resolution = null;

    public function __construct(string $value)
    {
        $this->value($value);
    }

    public function value(): ?string
    {
        if ([] !== $args = func_get_args()) {
            $this->__value = $args[0];
        }
        return $this->__value;
    }

    public function __toString(): string
    {
        return strval($this->__value);
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): self
    {
        $this->url = $url;
        return $this;
    }

    public function getMediaType(): ?string
    {
        return $this->mediaType;
    }

    public function setMediaType(?string $mediaType): self
    {
        $this->mediaType = $mediaType;
        return $this;
    }

    public function getWidth(): ?int
    {
        return $this->width;
    }

    public function setWidth(?int $width): self
    {
        $this->width = $width;
        return $this;
    }

    public function getHeight(): ?int
    {
        return $this->height;
    }

    public function setHeight(?int $height): self
    {
        $this->height = $height;
        return $this;
    }

    public function getResolution(): ?float
    {
        return $this->resolution;
    }

    public function setResolution(?float $resolution): self
    {
        $this->resolution = $resolution;
        return $this;
    }
}

