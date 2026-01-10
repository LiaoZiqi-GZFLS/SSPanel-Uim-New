<?php
// 用于调试节点请求的脚本

// 获取所有请求信息
$requestInfo = [
    'method' => $_SERVER['REQUEST_METHOD'],
    'url' => $_SERVER['REQUEST_URI'],
    'host' => $_SERVER['HTTP_HOST'] ?? '',
    'remote_addr' => $_SERVER['REMOTE_ADDR'],
    'query_params' => $_GET,
    'headers' => getallheaders(),
];

// 记录请求信息到文件
file_put_contents('/home/ubuntu/TraeProjects/sspanel/requests.log', json_encode($requestInfo, JSON_PRETTY_PRINT) . PHP_EOL, FILE_APPEND);

// 返回与NodeToken中间件相同的响应格式
if (!isset($_GET['key'])) {
    http_response_code(401);
    echo json_encode([
        'ret' => 0,
        'msg' => 'Invalid request.',
    ]);
    exit;
}

// 检查key是否匹配
if ($_GET['key'] !== 'sspanel_webapi_key_2026') {
    http_response_code(401);
    echo json_encode([
        'ret' => 0,
        'msg' => 'Invalid request.',
    ]);
    exit;
}

// 检查Host是否匹配
if ('https://' . $_SERVER['HTTP_HOST'] !== 'https://proxy.sustlzq.cn') {
    http_response_code(401);
    echo json_encode([
        'ret' => 0,
        'msg' => 'Invalid request.',
    ]);
    exit;
}

// 如果所有检查通过
http_response_code(200);
echo json_encode([
    'ret' => 1,
    'msg' => 'Success',
]);
