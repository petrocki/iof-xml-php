<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing OverallResultType
 *
 *
 * XSD Type: OverallResult
 */
class OverallResultType
{
    /**
     * The time, in seconds, that is shown in the result list. Fractions of seconds (e.g. 258.7) may be used if the time resolution is higher than one second.
     */
    private ?float $time = null;

    /**
     * The time, in seconds, that the the person or team is behind the leader or winner. Fractions of seconds (e.g. 258.7) may be used if the time resolution is higher than one second.
     */
    private ?float $timeBehind = null;

    /**
     * The position in the result list for the person or team that the result belongs to. This element should only be present when the Status element is set to OK.
     */
    private ?int $position = null;

    /**
     * The status of the result.
     */
    private ?string $status = null;

    /**
     * Any scores that are attached to the result, e.g. World Ranking points.
     *
     * @var \Petrocki\IofXmlPhp\Model\ScoreType[]
     */
    private array $score = [];

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getTime(): ?float
    {
        return $this->time;
    }

    public function setTime(?float $time): self
    {
        $this->time = $time;
        return $this;
    }

    public function getTimeBehind(): ?float
    {
        return $this->timeBehind;
    }

    public function setTimeBehind(?float $timeBehind): self
    {
        $this->timeBehind = $timeBehind;
        return $this;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(?int $position): self
    {
        $this->position = $position;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;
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

