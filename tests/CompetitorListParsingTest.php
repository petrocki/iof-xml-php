<?php

namespace Petrocki\IofXmlPhp\Tests;

/**
 * @internal
 *
 * @coversNothing
 */
class CompetitorListParsingTest extends AbstractIofXmlTestCase
{
    public function testParsesCompetitorList(): void
    {
        $xml = file_get_contents(__DIR__.'/fixtures/CompetitorList.xml');

        $competitorList = $this->deserializer->deserializeCompetitorList($xml);

        self::assertCount(4, $competitorList->getCompetitor());
        self::assertSame('West', $competitorList->getCompetitor()[0]->getPerson()->getName()->getFamily());
        self::assertSame('Unintentional Navigators', $competitorList->getCompetitor()[0]->getOrganisation()[0]->getName());
    }
}
