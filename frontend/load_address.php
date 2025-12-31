<?php
use PhpOffice\PhpSpreadsheet\IOFactory;

require '../vendor/autoload.php';

$sheet = IOFactory::load("/mnt/data/diachi.xlsx")->getActiveSheet();
$rows = $sheet->toArray();

echo json_encode($rows);
