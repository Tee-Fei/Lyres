get_log.php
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

// 重命名文件（标记为待删除）
$newFilename = $filename . '.deleted';
$newFilePath = $logDir . '/' . $uin . '/' . $newFilename;

if (!rename($filePath, $newFilePath)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => '文件标记失败']);
    exit;
}

$content = file_get_contents($newFilePath);
if ($content === false) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => '读取文件失败']);
    exit;
}

echo json_encode([
    'status' => 'success',
    'content' => $content,
    'newFilename' => $newFilename // 返回新文件名，用于后续删除
]);
?>