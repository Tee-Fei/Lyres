<?php
header('Content-Type: application/json');

$uin = $_GET['uin'] ?? null;
$filename = $_GET['filename'] ?? null;

if (!$uin || !$filename) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => '缺少参数']);
    exit;
}

$logDir = __DIR__ . '/logs';
$filePath = $logDir . '/' . $uin . '/' . $filename;

if (!file_exists($filePath)) {
    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => '文件不存在']);
    exit;
}

if (!unlink($filePath)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => '文件删除失败']);
    exit;
}

echo json_encode(['status' => 'success', 'message' => '文件已删除']);
?>