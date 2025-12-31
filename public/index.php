<?php

require_once __DIR__ . '/../src/autoload.php';

use Factories\ApplicationFactory;

// 創建應用程式實例
$app = ApplicationFactory::create();

// 載入路由
require_once __DIR__ . '/../config/routes.php';

// 運行應用程式
$app->run();
