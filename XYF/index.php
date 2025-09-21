<?php
// 关闭错误报告
error_reporting(0);

// 模拟 get_Vers() 函数获取版本号
function getVers() {
    return '1.0.0'; // 这里根据实际情况返回正确的版本号
}

// 获取用户输入的 Uin 参数
$uin = isset($_GET['uin']) ? $_GET['uin'] : '';

// 初始化最终返回结果
$result = [];

if (empty($uin)) {
    // 如果缺少uin参数，返回错误信息
    $result['code'] = 10001;
    $result['message'] = '缺少必要参数';
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit();
}

// 检查账号是否存在，并获取昵称
$accountCheck = checkAccountExistence($uin);

if (!$accountCheck['exists']) {
    // 如果账号不存在，返回错误信息
    $result['code'] = 10002;
    $result['状态'] = '该账号不存在。';
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit();
}
/**
 * 检查账号是否存在，并返回昵称
 */
function checkAccountExistence($uin) {
    $url = "https://webpay.mini1.cn/recharge/getNickName?uin=" . urlencode($uin);
    
    // 使用 cURL 替代 file_get_contents（避免 SSL 问题）
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    
    return [
        'exists' => $data['code'] === 200 && !empty($data['data']['NickName']),
        'nickname' => $data['data']['NickName'] ?? null
    ];

// 定义要请求的 map_id 数组
$mapIds = [
    68041905021710,
    4734942849063,
    4739237816359,
    4743532783655,
    4747827750951,
    4752122718247,
    4756417685543,
    4760712652839,
    4765007620135,
    4769302587431
];
}
// 遍历每个 map_id 并发送请求（不再存储结果）
foreach ($mapIds as $mapId) {
    // 获取当前时间戳
    $time = time();

    // 获取随机数
    $a = rand(300, 999);

    $ver = getVers();

    // 生成签名
    $signString = "aid=" . $mapId . "&appid=1006&channel=0&country=CN&data=[{\"enter_ts\":" . ($time - $a) . ",\"uin\":" . urlencode($uin) . "}]&language=0&room_id=" . urlencode($uin) . "&ts=" . $time . "&j9973tmv8kdhpsqj3nezp9pz45wr275v";
    $signature = md5($signString);

    // 构造请求 URL
    $url = "https://credit-api.mini1.cn/api/v1/action/exp_map_batch?aid=" . urlencode($mapId) . "&appid=1006&channel=0&country=CN&data=[{\"enter_ts\":" . ($time - $a) . ",\"uin\":" . urlencode($uin) . "}]&language=0&room_id=" . urlencode($uin) . "&ts=" . $time . "&sign=" . urlencode($signature);

    // 使用 cURL 发送请求并获取响应
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8'));
    $response = curl_exec($ch);

    // 检查是否有 cURL 错误
    if (curl_errno($ch)) {
        $result['code'] = 10003;
        $result['状态'] = '请求失败：' . curl_error($ch);
        curl_close($ch);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result, JSON_UNESCAPED_UNICODE);
        exit();
    }
    curl_close($ch);
}

// 设置最终返回结果
$result['code'] = '200';
$result['用户名称'] = $accountCheck['nickname'];
$result['迷你号'] = $_GET['uin'];  
$result['状态'] = '操作成功';
$result['返回文本'] = '恢复成功，每日预计可恢复10点信誉分';  

// 输出最终结果，确保中文字符不被转义
header('Content-Type: application/json; charset=utf-8');
echo json_encode($result, JSON_UNESCAPED_UNICODE);