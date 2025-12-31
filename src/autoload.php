<?php

/**
 * 註冊 autoload 函式
 * 載入「框架核心（src）」相關類別
 */
spl_autoload_register(function ($class) {

    // 命名空間前綴（保留擴充）限定某個 namespace 才能走這個 autoloader，可以用到
    $prefix = '';

    // 設定「基準目錄」檔案所在目錄（public/）
    $baseDir = __DIR__ . '/';

    // namespace 的 \ 轉成資料夾路徑 /
    $file = $baseDir . str_replace('\\', '/', $class) . '.php';

    // 載入該類別檔案
    if (file_exists($file)) {
        require $file;
    }
});


/**
 * 註冊 autoload 函式
 * 載入「應用層（app）」類別
 */
spl_autoload_register(function ($class) {

    // 設定 app 目錄為基準目錄
    $baseDir = __DIR__ . '/../app/';

    $file = $baseDir . str_replace('\\', '/', $class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
