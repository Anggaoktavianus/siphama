#!/usr/bin/env php
<?php

/**
 * CSV Data Cleaning Script
 * Cleans sampel jateng.csv for import to database
 */

$inputFile = __DIR__ . '/../sampel jateng.csv';
$outputFile = __DIR__ . '/../sampel_jateng_cleaned.csv';

if (!file_exists($inputFile)) {
    die("Error: Input file not found: $inputFile\n");
}

echo "Starting CSV cleaning...\n";
echo "Input: $inputFile\n";
echo "Output: $outputFile\n\n";

$inputHandle = fopen($inputFile, 'r');
$outputHandle = fopen($outputFile, 'w');

$rowNumber = 0;
$dataStartRow = 13; // Data starts at row 13 (after headers)
$cleanedRows = 0;
$skippedRows = 0;

while (($row = fgetcsv($inputHandle)) !== false) {
    $rowNumber++;
    
    // Skip header rows (1-12)
    if ($rowNumber < $dataStartRow) {
        continue;
    }
    
    // Skip empty rows
    if (empty(array_filter($row))) {
        $skippedRows++;
        continue;
    }
    
    // Skip summary rows (J U M L A H)
    if (isset($row[1]) && stripos($row[1], 'J U M L A H') !== false) {
        $skippedRows++;
        continue;
    }
    
    // Clean each cell
    $cleanedRow = [];
    foreach ($row as $index => $cell) {
        $cleaned = cleanCell($cell, $index, $rowNumber);
        $cleanedRow[] = $cleaned;
    }
    
    // Validate and fix critical issues
    $cleanedRow = validateRow($cleanedRow, $rowNumber);
    
    if ($cleanedRow !== null) {
        fputcsv($outputHandle, $cleanedRow);
        $cleanedRows++;
    } else {
        $skippedRows++;
    }
}

fclose($inputHandle);
fclose($outputHandle);

echo "\n=== Cleaning Complete ===\n";
echo "Total rows processed: " . ($rowNumber - $dataStartRow + 1) . "\n";
echo "Cleaned rows: $cleanedRows\n";
echo "Skipped rows: $skippedRows\n";
echo "\nCleaned file saved to: $outputFile\n";

/**
 * Clean individual cell
 */
function cleanCell($cell, $columnIndex, $rowNumber) {
    // Trim whitespace
    $cell = trim($cell);
    
    // Handle empty cells
    if ($cell === '' || $cell === null) {
        // For numeric columns, return 0
        if (in_array($columnIndex, [5, 6, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31])) {
            return '0';
        }
        return '';
    }
    
    // Remove #REF! errors
    if (stripos($cell, '#REF!') !== false) {
        echo "  Row $rowNumber, Col $columnIndex: Removed #REF!\n";
        return '';
    }
    
    // Clean backslash characters
    if (strpos($cell, '\\') !== false) {
        echo "  Row $rowNumber, Col $columnIndex: Removed backslash\n";
        $cell = str_replace('\\', '', $cell);
    }
    
    // Handle negative numbers (should be 0)
    if (is_numeric($cell) && $cell < 0) {
        echo "  Row $rowNumber, Col $columnIndex: Fixed negative value $cell → 0\n";
        return '0';
    }
    
    // Clean comma-separated varieties (take first one)
    if ($columnIndex == 4) { // Varietas column
        if (strpos($cell, ',') !== false) {
            $parts = explode(',', $cell);
            $cell = trim($parts[0]);
            echo "  Row $rowNumber: Multiple varieties, using first: $cell\n";
        }
    }
    
    return $cell;
}

/**
 * Validate and fix row-level issues
 */
function validateRow($row, $rowNumber) {
    // Check if kabupaten code is valid (should be 33xx)
    if (isset($row[0]) && !empty($row[0])) {
        $kodeKab = $row[0];
        if ($kodeKab == '0' || !preg_match('/^33\d{2}$/', $kodeKab)) {
            echo "  Row $rowNumber: Invalid kabupaten code: $kodeKab - SKIPPED\n";
            return null;
        }
    }
    
    // Inherit empty komoditas from context (would need state management)
    // For now, skip rows without komoditas
    if (empty($row[3])) {
        // echo "  Row $rowNumber: Empty komoditas - SKIPPED\n";
        // return null;
    }
    
    return $row;
}
