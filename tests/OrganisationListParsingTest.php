<?php

namespace Petrocki\IofXmlPhp\Tests;

/**
 * @internal
 *
 * @coversNothing
 */
class OrganisationListParsingTest extends AbstractIofXmlTestCase
{
    public function testParsesOrganisationList(): void
    {
        $xml = file_get_contents(__DIR__.'/fixtures/OrganisationList.xml');

        $organisationList = $this->deserializer->deserializeOrganisationList($xml);

        self::assertCount(4, $organisationList->getOrganisation());
        self::assertSame('Super Fast Orienteers', $organisationList->getOrganisation()[0]->getName());
        self::assertSame('SFO', $organisationList->getOrganisation()[0]->getShortName());
    }
}
