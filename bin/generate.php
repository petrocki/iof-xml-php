<?php

declare(strict_types=1);

/**
 * Regenerates src/Model and src/Metadata from resources/IOF.xsd.
 *
 * The XSD defines both complexType "Class" and complexType "ClassType". xsd2php
 * maps both to the PHP class ClassType, so one silently overwrites the other.
 * To avoid it, the XSD complexType "ClassType" is renamed to "ClassTypeType" in a
 * temporary copy of the XSD before generating (resources/IOF.xsd is not changed).
 */
$root = dirname(__DIR__);
$xsd = file_get_contents($root.'/resources/IOF.xsd');

$patched = str_replace(
    ['<xsd:complexType name="ClassType">', 'type="ClassType"'],
    ['<xsd:complexType name="ClassTypeType">', 'type="ClassTypeType"'],
    $xsd,
    $count
);
if (2 !== $count) {
    fwrite(STDERR, "Expected 2 ClassType references in the XSD, found {$count}\n");

    exit(1);
}

$tmp = sys_get_temp_dir().'/IOF-'.getmypid().'.xsd';
file_put_contents($tmp, $patched);

try {
    passthru(sprintf('cd %s && vendor/bin/xsd2php convert config/xsd2php.yaml %s', escapeshellarg($root), escapeshellarg($tmp)), $code);
    if (0 === $code) {
        passthru(sprintf('php %s', escapeshellarg(__DIR__.'/add-types.php')), $code);
    }
} finally {
    unlink($tmp);
}

exit($code);
