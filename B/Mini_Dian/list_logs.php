<?php
// 确保在开头没有任何输出
if (ob_get_level()) ob_end_clean();

// 设置JSON头
header('Content-Type: application/json');

// 确保没有PHP错误输出
ini_set('display_errors', 0);
error_reporting(0);

try {
    $uin = $_GET['uin'] ?? null;

    if (!$uin) {
        throw new Exception('缺少UIN参数', 400);
    }

    $logDir = __DIR__ . '/logs';
    
    // 确保日志目录存在
    if (!is_dir($logDir)) {
        throw new Exception('日志根目录不存在', 500);
    }

    $uinDir = $logDir . '/' . $uin;

    if (!is_dir($uinDir)) {
        throw new Exception('UIN目录不存在', 404);
    }

    // 获取日志文件列表
    $files = [];
    $dir = new DirectoryIterator($uinDir);
    foreach ($dir as $fileinfo) {
        if ($fileinfo->isFile() && $fileinfo->getExtension() === 'log') {
            $filename = $fileinfo->getFilename();
            $size = $fileinfo->getSize();
            $mtime = $fileinfo->getMTime();
            $files[] = [
                'filename' => $filename,
                'time' => date('Y-m-d H:i:s', $mtime),
                'size' => $size
            ];
        }
    }

    // 按文件名（时间戳）倒序排序
    usort($files, function($a, $b) {
        return strcmp($b['filename'], $a['filename']);
    });

    echo json_encode([
        'status' => 'success',
        'files' => $files
    ]);
    
} catch (Exception $e) {
    http_response_code($e->getCode());
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

// 确保没有额外输出
exit;
?>