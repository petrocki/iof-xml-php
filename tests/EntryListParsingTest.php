<?php

namespace Petrocki\IofXmlPhp\Tests;

/**
 * @internal
 *
 * @coversNothing
 */
class EntryListParsingTest extends AbstractIofXmlTestCase
{
    public function testParsesEntryList1(): void
    {
        $xml = file_get_contents(__DIR__.'/fixtures/EntryList1.xml');

        $entryList = $this->deserializer->deserializeEntryList($xml);

        self::assertSame('Example event', $entryList->getEvent()->getName());
        self::assertCount(3, $entryList->getPersonEntry());
        self::assertSame('Wood', $entryList->getPersonEntry()[0]->getPerson()->getName()->getFamily());
        self::assertSame('794021', (string) $entryList->getPersonEntry()[0]->getControlCard()[0]);
    }

    public function testParsesEntryList2Relay(): void
    {
        $xml = file_get_contents(__DIR__.'/fixtures/EntryList2.xml');

        $entryList = $this->deserializer->deserializeEntryList($xml);

        self::assertSame('Example event', $entryList->getEvent()->getName());
        self::assertCount(2, $entryList->getTeamEntry());
        self::assertSame('Forest Vagabonds 1', $entryList->getTeamEntry()[0]->getName());
    }
}
