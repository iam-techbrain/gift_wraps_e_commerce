<?php

namespace App\Helpers;

use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelCsvParser
{
    /**
     * Parse an uploaded CSV or Excel file into structured product rows.
     */
    public static function parse(string $filePath, string $extension): array
    {
        $rows = [];
        $ext = strtolower($extension);

        if (in_array($ext, ['xlsx', 'xls']) && class_exists(IOFactory::class)) {
            try {
                $spreadsheet = IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray(null, true, true, true);
            } catch (\Throwable $e) {
                $rows = self::parseCsvFile($filePath);
            }
        } else {
            $rows = self::parseCsvFile($filePath);
        }

        if (empty($rows)) {
            return [];
        }

        // Standardize header row
        $rawHeaderRow = array_shift($rows);
        if (!$rawHeaderRow) {
            return [];
        }

        $headerMap = [];
        foreach ($rawHeaderRow as $colIndex => $headerText) {
            if (!$headerText) continue;
            $cleanHeader = strtolower(trim((string)$headerText));
            $cleanHeader = preg_replace('/[^a-z0-9_]/', '_', $cleanHeader);
            $headerMap[$colIndex] = $cleanHeader;
        }

        $products = [];
        $rowNum = 1;

        foreach ($rows as $row) {
            $rowNum++;
            $data = [];
            foreach ($row as $colIndex => $value) {
                if (isset($headerMap[$colIndex])) {
                    $data[$headerMap[$colIndex]] = is_string($value) ? trim($value) : $value;
                }
            }

            // Extract fields with fallbacks
            $name = self::getFieldValue($data, ['name', 'product_name', 'title', 'product_title']);
            if (empty($name)) {
                continue; // Skip empty rows
            }

            $category = self::getFieldValue($data, ['category', 'category_name', 'category_id']);
            $sku = self::getFieldValue($data, ['sku', 'product_sku', 'code']);
            $price = self::getFieldValue($data, ['price', 'regular_price', 'mrp']);
            $salePrice = self::getFieldValue($data, ['sale_price', 'discount_price', 'offer_price']);
            $stock = self::getFieldValue($data, ['stock_quantity', 'stock', 'qty', 'quantity']);
            $description = self::getFieldValue($data, ['description', 'desc', 'details']);
            $isFeatured = self::getFieldValue($data, ['is_featured', 'featured']);
            $isActive = self::getFieldValue($data, ['is_active', 'active', 'status']);

            $products[] = [
                'temp_id' => uniqid('p_'),
                'name' => (string)$name,
                'category' => (string)($category ?? ''),
                'sku' => (string)($sku ?? ''),
                'price' => is_numeric($price) ? (float)$price : 0.00,
                'sale_price' => is_numeric($salePrice) && $salePrice !== '' ? (float)$salePrice : null,
                'stock_quantity' => is_numeric($stock) ? (int)$stock : 10,
                'description' => (string)($description ?? ''),
                'is_featured' => self::parseBoolean($isFeatured, 0),
                'is_active' => self::parseBoolean($isActive, 1),
            ];
        }

        return $products;
    }

    /**
     * Fallback CSV reader supporting comma, semicolon, tab delimiters.
     */
    private static function parseCsvFile(string $filePath): array
    {
        $rows = [];
        if (!file_exists($filePath) || !is_readable($filePath)) {
            return [];
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return [];
        }

        // Detect delimiter
        $firstLine = fgets($handle);
        rewind($handle);

        $delimiter = ',';
        if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
            $delimiter = ';';
        } elseif (substr_count($firstLine, "\t") > substr_count($firstLine, ',')) {
            $delimiter = "\t";
        }

        while (($data = fgetcsv($handle, 4096, $delimiter)) !== false) {
            // Convert to 1-indexed array matching PhpSpreadsheet array structure ('A', 'B', 'C'...)
            $formattedRow = [];
            $colLetter = 'A';
            foreach ($data as $val) {
                $formattedRow[$colLetter] = $val;
                $colLetter++;
            }
            $rows[] = $formattedRow;
        }

        fclose($handle);
        return $rows;
    }

    private static function getFieldValue(array $data, array $keys)
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $data) && $data[$key] !== null && $data[$key] !== '') {
                return $data[$key];
            }
        }
        return null;
    }

    private static function parseBoolean($value, int $default = 0): int
    {
        if ($value === null || $value === '') {
            return $default;
        }

        $valStr = strtolower(trim((string)$value));
        if (in_array($valStr, ['1', 'true', 'yes', 'y', 'active', 'featured'])) {
            return 1;
        }
        if (in_array($valStr, ['0', 'false', 'no', 'n', 'inactive', 'unfeatured'])) {
            return 0;
        }

        return (int)$value ? 1 : 0;
    }

    /**
     * Generate sample CSV file data for user download.
     */
    public static function generateSampleCsvContent(): string
    {
        $output = fopen('php://temp', 'r+');

        // Headers
        fputcsv($output, [
            'Category',
            'Name',
            'SKU',
            'Price',
            'Sale Price',
            'Stock Quantity',
            'Description',
            'Is Featured',
            'Is Active'
        ]);

        // Sample Data Row 1
        fputcsv($output, [
            'Gift Wraps',
            'Premium Red Satin Gift Ribbon',
            'GW-RED-SATIN-01',
            '299.00',
            '249.00',
            '50',
            'Luxury red satin ribbon perfect for festival and birthday gift wrapping.',
            '1',
            '1'
        ]);

        // Sample Data Row 2
        fputcsv($output, [
            'Gift Boxes',
            'Golden Marble Embossed Gift Box',
            'GB-GOLD-MARBLE-02',
            '499.00',
            '399.00',
            '30',
            'High-quality rigid cardboard gift box with magnetic closure.',
            '0',
            '1'
        ]);

        rewind($output);
        $content = stream_get_contents($output);
        fclose($output);

        return $content;
    }
}
