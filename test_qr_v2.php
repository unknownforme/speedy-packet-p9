<?php
require 'vendor/autoload.php';
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Color\Color;

try {
    $qrCode = new QrCode(
        data: "test",
        size: 150,
        margin: 1
    );
    $writer = new SvgWriter();
    $result = $writer->write($qrCode);

    echo "Class: " . get_class($result) . "\n";
    echo "Methods: " . implode(", ", get_class_methods($result)) . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
