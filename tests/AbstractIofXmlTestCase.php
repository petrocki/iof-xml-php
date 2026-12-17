<?php

namespace Petrocki\IofXmlPhp\Tests;

use Petrocki\IofXmlPhp\Deserializer\IofXmlDeserializer;
use Petrocki\IofXmlPhp\Serializer\IofXmlSerializer;
use PHPUnit\Framework\TestCase;

abstract class AbstractIofXmlTestCase extends TestCase
{
    protected IofXmlDeserializer $deserializer;
    protected IofXmlSerializer $serializer;

    protected function setUp(): void
    {
        $this->deserializer = new IofXmlDeserializer();
        $this->serializer = new IofXmlSerializer();
    }

    protected function assertValidIofXml(string $xml): void
    {
        $dom = new \DOMDocument();
        $dom->loadXML($xml);
        self::assertTrue($dom->schemaValidate(__DIR__.'/../resources/IOF.xsd'));
    }
}
