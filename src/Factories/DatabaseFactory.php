<?php

namespace Factories;

use Database\Connection;

/**
 * DatabaseFactory
 *
 * 專門建立 DB Connection
 */
class DatabaseFactory
{
    /**
     * 根據 config 建立資料庫連線
     */
    public static function createConnection($config)
    {
        return new Connection($config);
    }
}
