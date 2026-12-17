<?php

namespace Petrocki\IofXmlPhp\Tests;

/**
 * @internal
 *
 * @coversNothing
 */
class CompetitorListSerializationTest extends AbstractIofXmlTestCase
{
    public function testSerializesCompetitorList(): void
    {
        $original = $this->deserializer->deserializeCompetitorList(file_get_contents(__DIR__.'/fixtures/CompetitorList.xml'));
        $xml = $this->serializer->serializeCompetitorList($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeCompetitorList($xml);
        self::assertCount(4, $reparsed->getCompetitor());
        self::assertSame('West', $reparsed->getCompetitor()[0]->getPerson()->getName()->getFamily());
        self::assertSame('Unintentional Navigators', $reparsed->getCompetitor()[0]->getOrganisation()[0]->getName());
    }
}
