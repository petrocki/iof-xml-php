<?php

namespace Petrocki\IofXmlPhp\Tests;

/**
 * @internal
 *
 * @coversNothing
 */
class ClassListSerializationTest extends AbstractIofXmlTestCase
{
    public function testSerializesClassList(): void
    {
        $original = $this->deserializer->deserializeClassList(file_get_contents(__DIR__.'/fixtures/ClassList.xml'));
        $xml = $this->serializer->serializeClassList($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeClassList($xml);
        self::assertCount(2, $reparsed->getClass());
        self::assertSame('Men Open', $reparsed->getClass()[0]->getName());
        self::assertSame('Women Open', $reparsed->getClass()[1]->getName());
    }

    public function testSerializesClassListIndividualStep1(): void
    {
        $original = $this->deserializer->deserializeClassList(file_get_contents(__DIR__.'/fixtures/ClassList_Individual_Step1.xml'));
        $xml = $this->serializer->serializeClassList($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeClassList($xml);
        self::assertCount(2, $reparsed->getClass());
        self::assertSame('Men Open', $reparsed->getClass()[0]->getName());
    }

    public function testSerializesClassListRelayStep1(): void
    {
        $original = $this->deserializer->deserializeClassList(file_get_contents(__DIR__.'/fixtures/ClassList_Relay_Step1.xml'));
        $xml = $this->serializer->serializeClassList($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeClassList($xml);
        self::assertCount(2, $reparsed->getClass());
        self::assertSame('Men Open', $reparsed->getClass()[0]->getName());
        self::assertSame('Women Open', $reparsed->getClass()[1]->getName());
    }
}
