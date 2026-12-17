<?php

namespace Petrocki\IofXmlPhp\Deserializer;

use JMS\Serializer\SerializerInterface;
use Petrocki\IofXmlPhp\Internal\SerializerFactory;
use Petrocki\IofXmlPhp\Model\ClassList;
use Petrocki\IofXmlPhp\Model\CompetitorList;
use Petrocki\IofXmlPhp\Model\ControlCardList;
use Petrocki\IofXmlPhp\Model\CourseData;
use Petrocki\IofXmlPhp\Model\EntryList;
use Petrocki\IofXmlPhp\Model\EventList;
use Petrocki\IofXmlPhp\Model\OrganisationList;
use Petrocki\IofXmlPhp\Model\ResultList;
use Petrocki\IofXmlPhp\Model\ServiceRequestList;
use Petrocki\IofXmlPhp\Model\StartList;

class IofXmlDeserializer
{
    private SerializerInterface $serializer;

    public function __construct(?SerializerInterface $serializer = null)
    {
        $this->serializer = $serializer ?? SerializerFactory::create();
    }

    public function deserializeEntryList(string $xml): EntryList
    {
        return $this->serializer->deserialize($xml, EntryList::class, 'xml');
    }

    public function deserializeStartList(string $xml): StartList
    {
        return $this->serializer->deserialize($xml, StartList::class, 'xml');
    }

    public function deserializeResultList(string $xml): ResultList
    {
        return $this->serializer->deserialize($xml, ResultList::class, 'xml');
    }

    public function deserializeCourseData(string $xml): CourseData
    {
        return $this->serializer->deserialize($xml, CourseData::class, 'xml');
    }

    public function deserializeClassList(string $xml): ClassList
    {
        return $this->serializer->deserialize($xml, ClassList::class, 'xml');
    }

    public function deserializeCompetitorList(string $xml): CompetitorList
    {
        return $this->serializer->deserialize($xml, CompetitorList::class, 'xml');
    }

    public function deserializeOrganisationList(string $xml): OrganisationList
    {
        return $this->serializer->deserialize($xml, OrganisationList::class, 'xml');
    }

    public function deserializeEventList(string $xml): EventList
    {
        return $this->serializer->deserialize($xml, EventList::class, 'xml');
    }

    public function deserializeServiceRequestList(string $xml): ServiceRequestList
    {
        return $this->serializer->deserialize($xml, ServiceRequestList::class, 'xml');
    }

    public function deserializeControlCardList(string $xml): ControlCardList
    {
        return $this->serializer->deserialize($xml, ControlCardList::class, 'xml');
    }
}
