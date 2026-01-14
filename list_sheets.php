<?php

require __DIR__ . '/vendor/autoload.php';

$filePath = "JATENG TB 2 SEPTEMBER 2025 (1) (1).xlsx";

try {
    $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
    $sheetNames = $reader->listWorksheetNames($filePath);
    echo implode("\n", $sheetNames);
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
