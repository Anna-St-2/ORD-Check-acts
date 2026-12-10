<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);
session_start();
header('Content-Type: application/json; charset=utf-8');

try {
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Не авторизован');
    }

    if (!isset($_FILES['impFile']) || $_FILES['impFile']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Файл не передан или ошибка загрузки');
    }

    if (!file_exists(__DIR__ . '/../../../vendor/autoload.php')) {
        throw new Exception('Библиотека PhpSpreadsheet не установлена');
    }
    require_once __DIR__ . '/../../../vendor/autoload.php';
    require_once __DIR__ . '/../../../config/database.php';

    $pdo = Database::getInstance()->getConnection();

    $file = $_FILES['impFile']['tmp_name'];
    $inputFileType = \PhpOffice\PhpSpreadsheet\IOFactory::identify($file);
    $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
    $spreadsheet = $reader->load($file);
    $rows = $spreadsheet->getActiveSheet()->toArray();

    if (count($rows) < 2) {
        throw new Exception('Файл пуст или содержит только заголовки');
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->prepare("INSERT INTO fact_impressions (act_number, impressions) VALUES (:act, :imp) ON DUPLICATE KEY UPDATE impressions = :imp");

    $updated = 0;

    for ($i = 1; $i < count($rows); $i++) {
        $row = $rows[$i];
        $actNum = preg_replace('/\D+/', '', (string) ($row[0] ?? ''));
        $impNum = (int) preg_replace('/\D+/', '', (string) ($row[1] ?? ''));

        if ($actNum === '')
            continue;

        $stmt->execute([':act' => $actNum, ':imp' => $impNum]);
        $updated++;
    }

    echo json_encode(['success' => true, 'count' => $updated]);

} catch (Throwable $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}