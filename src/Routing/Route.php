<?php

namespace Routing;

/**
 * Route
 *
 * 一條 Route 代表：
 * - 一個 HTTP method
 * - 一個 URL path
 * - 一個 handler（closure 或 controller）
 */
class Route
{
    /**
     * HTTP method，例如 GET / POST
     */
    private $method;

    /**
     * 路由路徑，例如 /users/{id}
     */
    private $path;

    /**
     * 處理請求的 handler
     *
     * 可以是：
     * - closure
     * - Controller@method
     */
    private $handler;

    /**
     * 從 URL 解析出來的參數
     *
     * 例如：
     * /users/10
     * → ['id' => 10]
     */
    private $params = [];

    /**
     * 建立一條 route
     */
    public function __construct($method, $path, $handler)
    {
        $this->method  = $method;
        $this->path    = $path;
        $this->handler = $handler;
    }

    /**
     * 判斷目前 request 是否符合這條 route
     *
     * @param string $method HTTP method
     * @param string $path   請求路徑
     *
     * @return bool
     */
    public function matches($method, $path)
    {
        /**
         * HTTP method 不同，直接不匹配
         */
        if ($this->method !== $method) {
            return false;
        }

        /**
         * 把 route path 轉成 regex
         *
         * 原本：
         *   /users/{id}
         *
         * 轉成：
         *   /users/(?P<id>[^/]+)
         *
         * (?P<id>) 是「命名群組」
         */
        $pattern = preg_replace(
            '/\{(\w+)\}/',
            '(?P<$1>[^/]+)',
            $this->path
        );

        /**
         * 加上 regex 邊界符號
         */
        $pattern = '#^' . $pattern . '$#';

        /**
         * 嘗試匹配請求路徑
         */
        if (preg_match($pattern, $path, $matches)) {

            /**
             * $matches 會長這樣：
             *
             * [
             *   0    => "/users/10"
             *   "id" => "10"
             * ]
             *
             * 我們只要「字串 key」
             */
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $this->params[$key] = $value;
                }
            }

            return true;
        }

        return false;
    }

    /**
     * 執行 route handler
     */
    public function execute($request, $response)
    {
        /**
         * 把解析好的 route params 塞進 request
         *
         * 之後 controller 可以直接用：
         *   $request->params['id']
         */
        $request->params = $this->params;

        /**
         * handler 是 closure
         */
        if (is_callable($this->handler)) {
            return call_user_func(
                $this->handler,
                $request,
                $response
            );
        }

        /**
         * handler 是 Controller@method 字串
         */
        if (is_string($this->handler) && strpos($this->handler, '@') !== false) {

            [$controller, $method] = explode('@', $this->handler);

            /**
             * ⚠️ 這裡是最簡單版 DI
             * 目前是直接 new
             * 之後可以改成從 Container 取
             */
            $controllerInstance = new $controller();

            return $controllerInstance->$method(
                $request,
                $response
            );
        }

        /**
         * handler 格式錯誤
         */
        throw new \Exception("Invalid route handler");
    }
}
