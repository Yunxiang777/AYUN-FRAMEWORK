<?php

namespace Factories;

use Core\Application;
use Core\Container;

/*singleton 設計原因：整個系統只需要一份服務實例，每個request 重新載入php檔案，重新建立所有物件
 結束就全部銷毀，沒有跨request 狀態保存問題，或共用物件的問題 */

/**
 * ApplicationFactory
 * 註冊所有「核心服務」到 Container
 */
class ApplicationFactory
{
    /**
     * 建立整個應用程式
     */
    public static function create()
    {
        /**
         * 取得全域唯一的 Container
         */
        $container = Container::getInstance();
        
        /**
         * 載入 app 設定檔
         * require 會直接回傳 php 檔案的 return 值
         */
        $config = require __DIR__ . '/../../config/app.php';

        /**
         * 把 config 註冊成 singleton
         * config：不會變- 整個系統共用
         */
        $container->singleton('config', function () use ($config) {
            return $config;
        });

        /**
         * 註冊 router - 也是全系統共用
         */
        $container->singleton('router', function ($c) {
            return new RouteFactory();
        });

        /**
         * 註冊 view
         */
        $container->singleton('view', function ($c) {
            $config = $c->make('config');
            return new ViewFactory($config['views_path']);
        });

        /**
         * 載入資料庫設定
         */
        $dbConfig = require __DIR__ . '/../../config/database.php';

        /**
         * 如果有設定資料庫，才註冊 db
         */
        if ($dbConfig) {
            $container->singleton('db', function () use ($dbConfig) {
                return DatabaseFactory::createConnection($dbConfig);
            });
        }

        /**
         * 建立 Application 實例並回傳
         */
        return new Application($container);
    }
}
