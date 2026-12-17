# IOF XML PHP

[![Latest Version](https://img.shields.io/packagist/v/petrocki/iof-xml-php)](https://packagist.org/packages/petrocki/iof-xml-php)

PHP model classes and XML serialization/deserialization tools for the [IOF XML 3.0](https://orienteering.sport/iof/it/data-standard-3-0/) data standard.

## Requirements

- PHP 8.3+

## Installation

```bash
composer require petrocki/iof-xml-php
```

## Usage

### Deserializing (XML → PHP objects)

```php
use Petrocki\IofXmlPhp\Deserializer\IofXmlDeserializer;

$deserializer = new IofXmlDeserializer();
$entryList = $deserializer->deserializeEntryList(file_get_contents('entry-list.xml'));

echo $entryList->getEvent()->getName();
```

### Serializing (PHP objects → XML)

```php
use Petrocki\IofXmlPhp\Serializer\IofXmlSerializer;

$serializer = new IofXmlSerializer();
$xml = $serializer->serializeEntryList($entryList);
```

### Configuring message metadata

- IOF XML root message elements (for example `OrganisationList`, `EntryList`, etc.) contain common metadata fields 
such as the IOF version, creation time, and creator.
- The library provides an `IofMessageFactory` that creates message objects with these metadata fields automatically initialized.

```php
use IofXmlPhp\Factory\IofMessageFactory;

$factory = new IofMessageFactory(creator: 'My Application');
$organisationList = $factory->create(OrganisationList::class);
```

## Development

### Docker

Build image:

```bash
docker build -t iof-xml-php:current .
```

Use bash in the container:

```bash
docker run -it -v "$(pwd):/var/www/iof-xml-php" iof-xml-php:current bash
```

### Regenerating model classes

The classes in `src/Model/` and metadata in `src/Metadata/` are auto-generated from `resources/IOF.xsd`. Do not edit them manually. To regenerate after an XSD change:

```bash
composer generate
```

`composer generate` (`bin/generate.php`) runs xsd2php and then `bin/add-types.php`, which moves the types from the generated docblocks to native PHP types (only the element types of arrays remain as `@var`/`@param`/`@return`, as PHP cannot express them natively). The XSD defines both a `Class` and a `ClassType` complex type, which xsd2php would both name `ClassType`; the script renames the XSD `ClassType` to `ClassTypeType` in a temporary copy of the XSD before generating.

### Running tests

```bash
composer phpunit
```

### Static analysis

```bash
composer phpstan
```

### Code style

```bash
composer cs-check
composer cs-fix
```

## Related

- [IOF XML 3.0 Data Standard](https://github.com/international-orienteering-federation/datastandard-v3) — official IOF repository with the XSD schema and documentation
- [IOF XML 3.0 for .NET / C#](https://github.com/international-orienteering-federation/Dotnet-Client-IOF.XML.V3) — official IOF client library with model classes and utilities
- [IOF XML 3.0 for Java / Kotlin](https://github.com/orienteering-oss/iof-xml) — community library with model classes and utilities
- [IOF XML 3.0 classes and helpers for GO](https://github.com/mikaello/go-iof-xml) — community library with model classes and utilities
