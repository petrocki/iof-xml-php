<?php

namespace Petrocki\IofXmlPhp\Tests;

/**
 * @internal
 *
 * @coversNothing
 */
class ClassListParsingTest extends AbstractIofXmlTestCase
{
    public function testParsesClassList(): void
    {
        $xml = file_get_contents(__DIR__.'/fixtures/ClassList.xml');

        $classList = $this->deserializer->deserializeClassList($xml);

        self::assertCount(2, $classList->getClass());
        self::assertSame('Men Open', $classList->getClass()[0]->getName());
        self::assertSame('Women Open', $classList->getClass()[1]->getName());
    }

    public function testParsesClassListIndividualStep1(): void
    {
        $xml = file_get_contents(__DIR__.'/fixtures/ClassList_Individual_Step1.xml');

        $classList = $this->deserializer->deserializeClassList($xml);

        self::assertCount(2, $classList->getClass());
        self::assertSame('Men Open', $classList->getClass()[0]->getName());
        self::assertSame('Women Open', $classList->getClass()[1]->getName());
    }

    public function testParsesClassListRelayStep1(): void
    {
        $xml = file_get_contents(__DIR__.'/fixtures/ClassList_Relay_Step1.xml');

        $classList = $this->deserializer->deserializeClassList($xml);

        self::assertCount(2, $classList->getClass());
        self::assertSame('Men Open', $classList->getClass()[0]->getName());
        self::assertSame('Women Open', $classList->getClass()[1]->getName());
    }

    public function testParsesClassAttributesAndLegs(): void
    {
        $xml = file_get_contents(__DIR__.'/fixtures/ClassList_Relay_Step1.xml');

        $class = $this->deserializer->deserializeClassList($xml)->getClass()[0];

        self::assertSame(35, $class->getNumberOfCompetitors());
        self::assertCount(3, $class->getLeg());
        self::assertSame(3, $class->getLeg()[1]->getMaxNumberOfCompetitors());
    }
}
