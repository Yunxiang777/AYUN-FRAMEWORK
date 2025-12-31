<?php

namespace Factories;

use Http\Request;

/**
 * RequestFactory
 *
 * 專門負責建立 Request 物件
 * Application 不應該碰 $_GET / $_POST / $_SERVER
 */
class RequestFactory
{
    /**
     * 從 PHP 全域變數建立 Request
     *
     * 這是 Web request 的主要入口
     */
    public static function createFromGlobals()
    {
        return new Request(
            // HTTP method
            $_SERVER['REQUEST_METHOD'] ?? 'GET',

            // URI
            $_SERVER['REQUEST_URI'] ?? '/',

            // Query string (?a=1)
            $_GET,

            // POST body
            $_POST,

            // Server 資訊
            $_SERVER
        );
    }

    /**
     * 手動建立 Request
     *
     * 常用於：
     * - 測試
     * - CLI
     * - 模擬 request
     */
    public static function create($method, $uri, $query = [], $post = [])
    {
        return new Request(
            $method,
            $uri,
            $query,
            $post,
            [] // 沒有 server 資訊
        );
    }
}
