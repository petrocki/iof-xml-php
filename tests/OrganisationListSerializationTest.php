<?php

namespace Petrocki\IofXmlPhp\Tests;

/**
 * @internal
 *
 * @coversNothing
 */
class OrganisationListSerializationTest extends AbstractIofXmlTestCase
{
    public function testSerializesOrganisationList(): void
    {
        $original = $this->deserializer->deserializeOrganisationList(file_get_contents(__DIR__.'/fixtures/OrganisationList.xml'));
        $xml = $this->serializer->serializeOrganisationList($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeOrganisationList($xml);
        self::assertCount(4, $reparsed->getOrganisation());
        self::assertSame('Super Fast Orienteers', $reparsed->getOrganisation()[0]->getName());
        self::assertSame('SFO', $reparsed->getOrganisation()[0]->getShortName());
    }
}
