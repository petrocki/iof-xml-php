<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ControlAnswerType
 *
 * Defines the the selected answer, the correct answer and the time used on a Trail-O control.
 * XSD Type: ControlAnswer
 */
class ControlAnswerType
{
    /**
     * The answer that the competitor selected. If the competitor did not give any answer, use an empty string.
     */
    private ?string $answer = null;

    /**
     * The correct answer. If no answer is correct, use an empty string.
     */
    private ?string $correctAnswer = null;

    /**
     * The time in seconds used to give the answer, in case of a timed control. Fractions of seconds (e.g. 258.7) may be used if the time resolution is higher than one second.
     */
    private ?float $time = null;

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getAnswer(): ?string
    {
        return $this->answer;
    }

    public function setAnswer(?string $answer): self
    {
        $this->answer = $answer;
        return $this;
    }

    public function getCorrectAnswer(): ?string
    {
        return $this->correctAnswer;
    }

    public function setCorrectAnswer(?string $correctAnswer): self
    {
        $this->correctAnswer = $correctAnswer;
        return $this;
    }

    public function getTime(): ?float
    {
        return $this->time;
    }

    public function setTime(?float $time): self
    {
        $this->time = $time;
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

