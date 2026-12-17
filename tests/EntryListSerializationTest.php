<?php

namespace Petrocki\IofXmlPhp\Tests;

/**
 * @internal
 *
 * @coversNothing
 */
class EntryListSerializationTest extends AbstractIofXmlTestCase
{
    public function testSerializesEntryList1Individual(): void
    {
        $original = $this->deserializer->deserializeEntryList(file_get_contents(__DIR__.'/fixtures/EntryList1.xml'));
        $xml = $this->serializer->serializeEntryList($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeEntryList($xml);
        self::assertSame('Example event', $reparsed->getEvent()->getName());
        self::assertCount(3, $reparsed->getPersonEntry());
        self::assertSame('Wood', $reparsed->getPersonEntry()[0]->getPerson()->getName()->getFamily());
        self::assertSame('794021', (string) $reparsed->getPersonEntry()[0]->getControlCard()[0]);
    }

    public function testSerializesEntryList2Relay(): void
    {
        $original = $this->deserializer->deserializeEntryList(file_get_contents(__DIR__.'/fixtures/EntryList2.xml'));
        $xml = $this->serializer->serializeEntryList($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeEntryList($xml);
        self::assertSame('Example event', $reparsed->getEvent()->getName());
        self::assertCount(2, $reparsed->getTeamEntry());
        self::assertSame('Forest Vagabonds 1', $reparsed->getTeamEntry()[0]->getName());
    }
}
