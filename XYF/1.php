<?php
// 随机数字生成与日志记录工具（带访问频率限制）

// 检查访问频率限制
function checkRateLimit() {
    $ip = $_SERVER['REMOTE_ADDR'];
    $limit = 100; // 最大请求数
    $timeWindow = 0; // 时间窗口（秒）
    $cacheDir = __DIR__ . '/cache/rate_limit';
    
    // 确保缓存目录存在
    if (!file_exists($cacheDir)) {
        mkdir($cacheDir, 0755, true);
    }
    
    $cacheFile = $cacheDir . '/' . md5($ip);
    
    // 读取或初始化缓存
    if (file_exists($cacheFile)) {
        $data = json_decode(file_get_contents($cacheFile), true);
        $currentTime = time();
        
        // 检查是否在同一时间窗口内
        if ($currentTime - $data['timestamp'] <= $timeWindow) {
            $data['count']++;
            
            // 超过限制则返回false
            if ($data['count'] > $limit) {
                file_put_contents($cacheFile, json_encode($data));
                return false;
            }
        } else {
            // 新时间窗口，重置计数
            $data = [
                'count' => 1,
                'timestamp' => $currentTime
            ];
        }
    } else {
        // 首次访问
        $data = [
            'count' => 1,
            'timestamp' => time()
        ];
    }
    
    file_put_contents($cacheFile, json_encode($data));
    return true;
}

// 生成5-10位的随机数字
function generateRandomNumber($minDigits = 5, $maxDigits = 10) {
    $digits = rand($minDigits, $maxDigits);
    $min = pow(10, $digits - 1);
    $max = pow(10, $digits) - 1;
    return rand($min, $max);
}

// 访问API并获取响应
function callApiWithNumber($number) {
    $url = "http://47.110.152.203/XYF/?uin=" . $number;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return "cURL Error: " . $error;
    }
    
    curl_close($ch);
    
    if ($httpCode !== 200) {
        return "HTTP Error: " . $httpCode;
    }
    
    return $response;
}

// 写入日志文件
function writeToLog($number, $response) {
    $logDir = __DIR__ . '/logs';
    
    // 确保日志目录存在
    if (!file_exists($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    $logFile = $logDir . '/api_log_' . date('Y-m-d') . '.txt';
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] Number: $number | Response: $response" . PHP_EOL;
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    
    return $logFile;
}

// 主执行流程
try {
    // 检查频率限制
    if (!checkRateLimit()) {
        header("HTTP/1.1 404 Not Found");
        echo "404 Not Found - 访问频率过高";
        exit;
    }
    
    // 生成随机数字
    $randomNumber = generateRandomNumber();
    echo "生成的随机数字: " . $randomNumber . PHP_EOL;
    
    // 使用数字访问API
    $apiResponse = callApiWithNumber($randomNumber);
    echo "API响应: " . $apiResponse . PHP_EOL;
    
    // 记录到日志文件
    $logFile = writeToLog($randomNumber, $apiResponse);
    
} catch (Exception $e) {
    echo "发生错误: " . $e->getMessage() . PHP_EOL;
}
?>