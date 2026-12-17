<?php

namespace Petrocki\IofXmlPhp\Tests;

/**
 * @internal
 *
 * @coversNothing
 */
class ResultListSerializationTest extends AbstractIofXmlTestCase
{
    public function testSerializesResultList1Individual(): void
    {
        $original = $this->deserializer->deserializeResultList(file_get_contents(__DIR__.'/fixtures/ResultList1.xml'));
        $xml = $this->serializer->serializeResultList($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeResultList($xml);
        self::assertSame('Example event', $reparsed->getEvent()->getName());
        self::assertSame('Complete', $reparsed->getStatus());
        self::assertCount(2, $reparsed->getClassResult());
        self::assertSame('Men Elite', $reparsed->getClassResult()[0]->getClass()->getName());
        self::assertSame('Wood', $reparsed->getClassResult()[0]->getPersonResult()[0]->getPerson()->getName()->getFamily());
    }

    public function testSerializesResultList2Relay(): void
    {
        $original = $this->deserializer->deserializeResultList(file_get_contents(__DIR__.'/fixtures/ResultList2.xml'));
        $xml = $this->serializer->serializeResultList($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeResultList($xml);
        self::assertSame('Example event', $reparsed->getEvent()->getName());
        self::assertSame('Open', $reparsed->getClassResult()[0]->getClass()->getName());
        self::assertSame('Forest Vagabonds 1', $reparsed->getClassResult()[0]->getTeamResult()[0]->getName());
    }

    public function testSerializesResultList3MultiRace(): void
    {
        $original = $this->deserializer->deserializeResultList(file_get_contents(__DIR__.'/fixtures/ResultList3.xml'));
        $xml = $this->serializer->serializeResultList($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeResultList($xml);
        self::assertSame('Example event', $reparsed->getEvent()->getName());
        self::assertCount(2, $reparsed->getEvent()->getRace());
        self::assertSame('Men Elite', $reparsed->getClassResult()[0]->getClass()->getName());
    }

    public function testSerializesResultList4WithExtensions(): void
    {
        $original = $this->deserializer->deserializeResultList(file_get_contents(__DIR__.'/fixtures/ResultList4.xml'));
        $xml = $this->serializer->serializeResultList($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeResultList($xml);
        self::assertSame('Example event', $reparsed->getEvent()->getName());
        self::assertSame('Men Elite', $reparsed->getClassResult()[0]->getClass()->getName());
        self::assertSame('Wood', $reparsed->getClassResult()[0]->getPersonResult()[0]->getPerson()->getName()->getFamily());
    }
}
