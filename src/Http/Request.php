<?php

namespace Http;

/**
 * Class Request
 *
 * Request 物件代表「一次 HTTP 請求」
 * 
 * 目的：
 * - 封裝 $_GET / $_POST / $_SERVER
 * - 避免 Controller 直接碰超全域變數
 * - 提供乾淨、可測試、可擴充的 API
 */
class Request
{
    /**
     * HTTP Method
     * 例如：GET / POST / PUT / DELETE
     */
    public $method;

    /**
     * Request URI（只包含 path，不含 query string）
     * 例如：/users/5
     */
    public $uri;

    /**
     * Query string 參數（$_GET）
     */
    public $query;

    /**
     * POST body 參數（$_POST）
     */
    public $post;

    /**
     * Server 相關資訊（$_SERVER）
     * 保留給 headers、IP、user-agent 等用途
     */
    public $server;

    /**
     * 路由參數（由 Router 動態注入）
     * 例如：/users/{id} → ['id' => 5]
     */
    public $params = [];

    /**
     * 建構子
     *
     * 注意：
     * - Request 不自己讀 $_GET / $_POST
     * - 資料由 RequestFactory 注入
     *
     * 這樣設計的好處：
     * - 可測試（可手動 new Request）
     * - 不綁定 Web Server 環境
     */
    public function __construct($method, $uri, $query, $post, $server)
    {
        // HTTP Method
        $this->method = $method;

        /**
         * parse_url 只取 path
         *
         * /users/5?sort=desc
         * → /users/5
         *
         * 為什麼？
         * - Router 只負責比對 path
         * - query string 不該影響路由
         */
        $this->uri = parse_url($uri, PHP_URL_PATH);

        // GET 參數
        $this->query = $query;

        // POST 參數
        $this->post = $post;

        // SERVER 參數
        $this->server = $server;
    }

    /**
     * 取得 GET 參數
     *
     * 等同於：
     * $_GET[$key] ?? $default
     */
    public function get($key, $default = null)
    {
        return $this->query[$key] ?? $default;
    }

    /**
     * 取得 POST 參數
     *
     * 等同於：
     * $_POST[$key] ?? $default
     */
    public function post($key, $default = null)
    {
        return $this->post[$key] ?? $default;
    }

    /**
     * 取得路由參數
     *
     * 例如：
     * 路由：/users/{id}
     * URI： /users/5
     *
     * → $request->param('id') === 5
     */
    public function param($key, $default = null)
    {
        return $this->params[$key] ?? $default;
    }

    /**
     * 取得所有輸入資料（GET + POST）
     *
     * 注意：
     * - POST 會覆蓋 GET 同名欄位
     */
    public function all()
    {
        return array_merge($this->query, $this->post);
    }

    /**
     * 取得輸入參數（不管 GET 或 POST）
     *
     * Controller 最常用的方法
     *
     * 用法：
     * $request->input('email');
     */
    public function input($key, $default = null)
    {
        return $this->all()[$key] ?? $default;
    }
}
