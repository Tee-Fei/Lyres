<?php
header('Content-Type: application/json');

// 检查请求方法
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => '只支持POST请求']);
    exit;
}

// 获取POST数据
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => '无效的JSON数据']);
    exit;
}

$uin = $data['uin'] ?? null;
$filename = $data['filename'] ?? null;
$log = $data['log'] ?? null;

// 验证必要参数
if (!$uin || !$filename || !$log) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => '缺少必要参数']);
    exit;
}

// 创建UIN目录
$logDir = __DIR__ . '/logs';
$uinDir = $logDir . '/' . $uin;

if (!file_exists($uinDir)) {
    if (!mkdir($uinDir, 0777, true)) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => '无法创建目录']);
        exit;
    }
}

// 保存日志文件
$filePath = $uinDir . '/' . $filename;

if (file_put_contents($filePath, $log) === false) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => '文件保存失败']);
    exit;
}

echo json_encode(['status' => 'success', 'message' => '日志保存成功']);
?>