<?php
session_start();

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    die('Требуется авторизация');
}

require_once __DIR__ . '/../../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// Создаем новый документ
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Устанавливаем заголовки
$sheet->setCellValue('A1', 'Номер акта');
$sheet->setCellValue('B1', 'Показы по факту');

// Делаем заголовки жирными и выравниваем по центру
$sheet->getStyle('A1:B1')->getFont()->setBold(true);
$sheet->getStyle('A1:B1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Задаем ширину столбцов, чтобы было красиво
$sheet->getColumnDimension('A')->setWidth(25);
$sheet->getColumnDimension('B')->setWidth(25);

// Добавим одну пустую строку для примера (пользователь её перезапишет)
$sheet->setCellValue('A2', '28144');
$sheet->setCellValue('B2', '4201181');

// Настраиваем заголовки для скачивания файла
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Шаблон_фактических_показов.xlsx"');
header('Cache-Control: max-age=0');

// Сохраняем прямо в поток вывода (в браузер)
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;