<?php
require 'vendor/autoload.php';
use End\QrCode\QrCode;
use End\QrCode\Writer\SvgWriter;

try {
    $qrCode = QrCode::create("test");
    $writer = new SvgWriter();
    $result = $writer->write($qrCode);

    echo "Class: " . get_class($result) . "\n";
    echo "Methods: " . implode(", ", get_class_methods($result)) . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
