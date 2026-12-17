<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing LanguageStringType
 *
 * Defines a text that is given in a particular language.
 * XSD Type: LanguageString
 */
class LanguageStringType
{
    private ?string $__value = null;

    /**
     * The ISO 639-1 two-letter code of the language as stated in https://en.wikipedia.org/wiki/List_of_ISO_639-1_codes.
     */
    private ?string $language = null;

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

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(?string $language): self
    {
        $this->language = $language;
        return $this;
    }
}

