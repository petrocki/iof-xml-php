<?php

namespace Petrocki\IofXmlPhp\Model;

/**
 * Class representing ClassType
 *
 * Defines a class in an event.
 * XSD Type: Class
 */
class ClassType
{
    /**
     * The lowest allowed age for a competitor taking part in the class.
     */
    private ?int $minAge = null;

    /**
     * The highest allowed age for a competitor taking part in the class.
     */
    private ?int $maxAge = null;

    private ?string $sex = null;

    /**
     * The minimum number of members in a team taking part in the class, if the class is a team class.
     */
    private ?int $minNumberOfTeamMembers = null;

    /**
     * The maximum number of members in a team taking part in the class, if the class is a team class.
     */
    private ?int $maxNumberOfTeamMembers = null;

    /**
     * The lowest allowed age sum of the team members for a team taking part in the class.
     */
    private ?int $minTeamAge = null;

    /**
     * The highest allowed age sum of the team members for a team taking part in the class.
     */
    private ?int $maxTeamAge = null;

    /**
     * The number of competitors in the class. A competitor corresponds to a person (if an individual event) or a team (if a team or relay event).
     */
    private ?int $numberOfCompetitors = null;

    /**
     * The maximum number of competitors that are allowed to take part in the class. A competitor corresponds to a person (if an individual event) or a team (if a team or relay event). If the maximum number of competitors varies between races in a multi-day event, use the maxNumberOfCompetitors attribute in the RaceClass element.
     */
    private ?int $maxNumberOfCompetitors = null;

    /**
     * Defines the kind of information to include in the result list, and how to sort it. For example, the result list of a beginner's class may include just "finished" or "did not finish" instead of the actual times.
     */
    private ?string $resultListMode = null;

    private ?\DateTime $modifyTime = null;

    private ?\Petrocki\IofXmlPhp\Model\IdType $id = null;

    /**
     * The name of the class.
     */
    private ?string $name = null;

    /**
     * The abbreviated name of a class, used when space is limited.
     */
    private ?string $shortName = null;

    /**
     * The class type(s) for the class.
     *
     * @var \Petrocki\IofXmlPhp\Model\ClassTypeType[]
     */
    private array $classType = [];

    /**
     * Information about the legs, if the class is a relay class. One Leg element per leg must be present.
     *
     * @var \Petrocki\IofXmlPhp\Model\LegType[]
     */
    private array $leg = [];

    /**
     * The entry fees for a team as a whole taking part in this class. Use the Fee element to specify a fee for an individual competitor in the team. Use the TeamFee subelement of the RaceClass element to specify a fee on race level.
     *
     * @var \Petrocki\IofXmlPhp\Model\FeeType[]
     */
    private array $teamFee = [];

    /**
     * The entry fees for an individual competitor taking part in the class. Use the TeamFee element to specify a fee for the team as a whole. Use the Fee subelement of the RaceClass element to specify a fee on race level.
     *
     * @var \Petrocki\IofXmlPhp\Model\FeeType[]
     */
    private array $fee = [];

    /**
     * The overall status of the class, e.g. if overall results should be considered invalid due to misplaced controls.
     */
    private ?string $status = null;

    /**
     * Race-specific information for the class, e.g. course(s) assigned to the class.
     *
     * @var \Petrocki\IofXmlPhp\Model\RaceClassType[]
     */
    private array $raceClass = [];

    /**
     * The class that competitors in this class should be transferred to if there are too few entries in this class.
     */
    private ?\Petrocki\IofXmlPhp\Model\ClassType $tooFewEntriesSubstituteClass = null;

    /**
     * The class that competitors that are not qualified (e.g. due to too low ranking) should be transferred to if there are too many entries in this class.
     */
    private ?\Petrocki\IofXmlPhp\Model\ClassType $tooManyEntriesSubstituteClass = null;

    /**
     * Container element for custom elements from other schemas.
     */
    private ?\Petrocki\IofXmlPhp\Model\ExtensionsType $extensions = null;

    public function getMinAge(): ?int
    {
        return $this->minAge;
    }

    public function setMinAge(?int $minAge): self
    {
        $this->minAge = $minAge;
        return $this;
    }

    public function getMaxAge(): ?int
    {
        return $this->maxAge;
    }

    public function setMaxAge(?int $maxAge): self
    {
        $this->maxAge = $maxAge;
        return $this;
    }

    public function getSex(): ?string
    {
        return $this->sex;
    }

    public function setSex(?string $sex): self
    {
        $this->sex = $sex;
        return $this;
    }

    public function getMinNumberOfTeamMembers(): ?int
    {
        return $this->minNumberOfTeamMembers;
    }

    public function setMinNumberOfTeamMembers(?int $minNumberOfTeamMembers): self
    {
        $this->minNumberOfTeamMembers = $minNumberOfTeamMembers;
        return $this;
    }

    public function getMaxNumberOfTeamMembers(): ?int
    {
        return $this->maxNumberOfTeamMembers;
    }

    public function setMaxNumberOfTeamMembers(?int $maxNumberOfTeamMembers): self
    {
        $this->maxNumberOfTeamMembers = $maxNumberOfTeamMembers;
        return $this;
    }

    public function getMinTeamAge(): ?int
    {
        return $this->minTeamAge;
    }

    public function setMinTeamAge(?int $minTeamAge): self
    {
        $this->minTeamAge = $minTeamAge;
        return $this;
    }

    public function getMaxTeamAge(): ?int
    {
        return $this->maxTeamAge;
    }

    public function setMaxTeamAge(?int $maxTeamAge): self
    {
        $this->maxTeamAge = $maxTeamAge;
        return $this;
    }

    public function getNumberOfCompetitors(): ?int
    {
        return $this->numberOfCompetitors;
    }

    public function setNumberOfCompetitors(?int $numberOfCompetitors): self
    {
        $this->numberOfCompetitors = $numberOfCompetitors;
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

    public function getResultListMode(): ?string
    {
        return $this->resultListMode;
    }

    public function setResultListMode(?string $resultListMode): self
    {
        $this->resultListMode = $resultListMode;
        return $this;
    }

    public function getModifyTime(): ?\DateTime
    {
        return $this->modifyTime;
    }

    public function setModifyTime(\DateTime $modifyTime): self
    {
        $this->modifyTime = $modifyTime;
        return $this;
    }

    public function getId(): ?\Petrocki\IofXmlPhp\Model\IdType
    {
        return $this->id;
    }

    public function setId(?\Petrocki\IofXmlPhp\Model\IdType $id = null): self
    {
        $this->id = $id;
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

    public function getShortName(): ?string
    {
        return $this->shortName;
    }

    public function setShortName(?string $shortName): self
    {
        $this->shortName = $shortName;
        return $this;
    }

    public function addToClassType(\Petrocki\IofXmlPhp\Model\ClassTypeType $classType): self
    {
        $this->classType[] = $classType;
        return $this;
    }

    public function issetClassType(int|string $index): bool
    {
        return isset($this->classType[$index]);
    }

    public function unsetClassType(int|string $index): void
    {
        unset($this->classType[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\ClassTypeType[]
     */
    public function getClassType(): array
    {
        return $this->classType;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\ClassTypeType[]|null $classType
     */
    public function setClassType(?array $classType = null): self
    {
        $this->classType = $classType ?? [];
        return $this;
    }

    public function addToLeg(\Petrocki\IofXmlPhp\Model\LegType $leg): self
    {
        $this->leg[] = $leg;
        return $this;
    }

    public function issetLeg(int|string $index): bool
    {
        return isset($this->leg[$index]);
    }

    public function unsetLeg(int|string $index): void
    {
        unset($this->leg[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\LegType[]
     */
    public function getLeg(): array
    {
        return $this->leg;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\LegType[]|null $leg
     */
    public function setLeg(?array $leg = null): self
    {
        $this->leg = $leg ?? [];
        return $this;
    }

    public function addToTeamFee(\Petrocki\IofXmlPhp\Model\FeeType $teamFee): self
    {
        $this->teamFee[] = $teamFee;
        return $this;
    }

    public function issetTeamFee(int|string $index): bool
    {
        return isset($this->teamFee[$index]);
    }

    public function unsetTeamFee(int|string $index): void
    {
        unset($this->teamFee[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\FeeType[]
     */
    public function getTeamFee(): array
    {
        return $this->teamFee;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\FeeType[]|null $teamFee
     */
    public function setTeamFee(?array $teamFee = null): self
    {
        $this->teamFee = $teamFee ?? [];
        return $this;
    }

    public function addToFee(\Petrocki\IofXmlPhp\Model\FeeType $fee): self
    {
        $this->fee[] = $fee;
        return $this;
    }

    public function issetFee(int|string $index): bool
    {
        return isset($this->fee[$index]);
    }

    public function unsetFee(int|string $index): void
    {
        unset($this->fee[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\FeeType[]
     */
    public function getFee(): array
    {
        return $this->fee;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\FeeType[]|null $fee
     */
    public function setFee(?array $fee = null): self
    {
        $this->fee = $fee ?? [];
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

    public function addToRaceClass(\Petrocki\IofXmlPhp\Model\RaceClassType $raceClass): self
    {
        $this->raceClass[] = $raceClass;
        return $this;
    }

    public function issetRaceClass(int|string $index): bool
    {
        return isset($this->raceClass[$index]);
    }

    public function unsetRaceClass(int|string $index): void
    {
        unset($this->raceClass[$index]);
    }

    /**
     * @return \Petrocki\IofXmlPhp\Model\RaceClassType[]
     */
    public function getRaceClass(): array
    {
        return $this->raceClass;
    }

    /**
     * @param \Petrocki\IofXmlPhp\Model\RaceClassType[]|null $raceClass
     */
    public function setRaceClass(?array $raceClass = null): self
    {
        $this->raceClass = $raceClass ?? [];
        return $this;
    }

    public function getTooFewEntriesSubstituteClass(): ?\Petrocki\IofXmlPhp\Model\ClassType
    {
        return $this->tooFewEntriesSubstituteClass;
    }

    public function setTooFewEntriesSubstituteClass(?\Petrocki\IofXmlPhp\Model\ClassType $tooFewEntriesSubstituteClass = null): self
    {
        $this->tooFewEntriesSubstituteClass = $tooFewEntriesSubstituteClass;
        return $this;
    }

    public function getTooManyEntriesSubstituteClass(): ?\Petrocki\IofXmlPhp\Model\ClassType
    {
        return $this->tooManyEntriesSubstituteClass;
    }

    public function setTooManyEntriesSubstituteClass(?\Petrocki\IofXmlPhp\Model\ClassType $tooManyEntriesSubstituteClass = null): self
    {
        $this->tooManyEntriesSubstituteClass = $tooManyEntriesSubstituteClass;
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

