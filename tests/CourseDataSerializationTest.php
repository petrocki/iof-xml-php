<?php

namespace Petrocki\IofXmlPhp\Tests;

/**
 * @internal
 *
 * @coversNothing
 */
class CourseDataSerializationTest extends AbstractIofXmlTestCase
{
    public function testSerializesCourseDataIndividual(): void
    {
        $original = $this->deserializer->deserializeCourseData(file_get_contents(__DIR__.'/fixtures/CourseData_Individual_Step2.xml'));
        $xml = $this->serializer->serializeCourseData($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeCourseData($xml);
        self::assertSame('Example event', $reparsed->getEvent()->getName());
        $raceCourseData = $reparsed->getRaceCourseData()[0];
        self::assertCount(2, $raceCourseData->getCourse());
        self::assertSame('A', $raceCourseData->getCourse()[0]->getName());
        self::assertSame(2960.0, $raceCourseData->getCourse()[0]->getLength());
    }

    public function testSerializesCourseDataRelay(): void
    {
        $original = $this->deserializer->deserializeCourseData(file_get_contents(__DIR__.'/fixtures/CourseData_Relay_Step2.xml'));
        $xml = $this->serializer->serializeCourseData($original);

        self::assertValidIofXml($xml);

        $reparsed = $this->deserializer->deserializeCourseData($xml);
        self::assertSame('Example event', $reparsed->getEvent()->getName());
        $raceCourseData = $reparsed->getRaceCourseData()[0];
        self::assertCount(3, $raceCourseData->getCourse());
        self::assertSame('A', $raceCourseData->getCourse()[0]->getName());
        self::assertSame(1770.0, $raceCourseData->getCourse()[0]->getLength());
    }
}
