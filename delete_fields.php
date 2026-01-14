<?php

// 简单的PHP脚本，用于删除数据库中的字段
// 直接执行SQL语句，无需框架支持

declare(strict_types=1);

// 配置数据库连接参数
$host = 'localhost';
$dbname = 'sspanel';
$username = 'sspanel';
$password = 'sspanel_password';

// 创建数据库连接
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    echo "数据库连接成功！\n";
    
    // 删除字段
    $sql = "ALTER TABLE `user` 
            DROP COLUMN `campus_sub_url`,
            DROP COLUMN `normal_sub_url`";
    
    $pdo->exec($sql);
    echo "成功删除campus_sub_url和normal_sub_url字段！\n";
    
} catch (PDOException $e) {
    echo "数据库连接或执行失败: " . $e->getMessage() . "\n";
    exit(1);
}

// 关闭连接
$pdo = null;

echo "脚本执行完成！\n";