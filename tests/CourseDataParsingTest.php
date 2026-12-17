<?php

namespace Petrocki\IofXmlPhp\Tests;

/**
 * @internal
 *
 * @coversNothing
 */
class CourseDataParsingTest extends AbstractIofXmlTestCase
{
    public function testParsesCourseDataIndividual(): void
    {
        $xml = file_get_contents(__DIR__.'/fixtures/CourseData_Individual_Step2.xml');

        $courseData = $this->deserializer->deserializeCourseData($xml);

        self::assertSame('Example event', $courseData->getEvent()->getName());
        self::assertCount(1, $courseData->getRaceCourseData());
        $raceCourseData = $courseData->getRaceCourseData()[0];
        self::assertCount(2, $raceCourseData->getCourse());
        self::assertSame('A', $raceCourseData->getCourse()[0]->getName());
        self::assertSame(2960.0, $raceCourseData->getCourse()[0]->getLength());
    }

    public function testParsesCourseDataRelay(): void
    {
        $xml = file_get_contents(__DIR__.'/fixtures/CourseData_Relay_Step2.xml');

        $courseData = $this->deserializer->deserializeCourseData($xml);

        self::assertSame('Example event', $courseData->getEvent()->getName());
        self::assertCount(1, $courseData->getRaceCourseData());
        $raceCourseData = $courseData->getRaceCourseData()[0];
        self::assertCount(3, $raceCourseData->getCourse());
        self::assertSame('A', $raceCourseData->getCourse()[0]->getName());
        self::assertSame(1770.0, $raceCourseData->getCourse()[0]->getLength());
    }
}
