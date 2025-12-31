<?php
use PhpOffice\PhpSpreadsheet\IOFactory;

/**
 * Đọc dữ liệu tỉnh / huyện / xã từ file XLSX
 */
function loadAddressData(string $file): array
{
    if (!file_exists($file)) {
        return [];
    }

    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    $data = [];

    foreach ($rows as $index => $row) {
        // Bỏ dòng tiêu đề
        if ($index === 0) continue;

        $city     = trim($row[0] ?? '');
        $district = trim($row[1] ?? '');
        $ward     = trim($row[2] ?? '');

        if ($city === '' || $district === '' || $ward === '') {
            continue;
        }

        $data[$city][$district][] = $ward;
    }

    return $data;
}
