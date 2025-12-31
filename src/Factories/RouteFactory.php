<?php

namespace Factories;

use Routing\Route;

/**
 * RouteFactory
 *
 * 注意：名字叫 Factory，但它其實「同時是路由註冊表」
 * - 負責建立 Route
 * - 負責保存所有 Route
 * - 負責比對 request 與 route
 */
class RouteFactory
{
    /**
     * 所有已註冊的路由
     * [
     *   Route,
     *   Route,
     *   ...
     * ]
     */
    private $routes = [];

    /**
     * 建立並註冊一條路由
     *
     * @param string $method  HTTP method (GET/POST/PUT/DELETE)
     * @param string $path    路徑 (/users)
     * @param mixed  $handler 對應的處理器
     */
    public function create($method, $path, $handler)
    {
        // 建立 Route 物件
        $route = new Route($method, $path, $handler);

        // 存進路由表
        $this->routes[] = $route;

        return $route;
    }

    /**
     * 根據 request method + path 找對應的 Route
     */
    public function match($method, $path)
    {
        foreach ($this->routes as $route) {

            // 每一條 route 自己判斷能不能匹配
            if ($route->matches($method, $path)) {
                return $route;
            }
        }

        // 沒找到
        return null;
    }

    /**
     * 取得所有已註冊路由
     */
    public function getAll()
    {
        return $this->routes;
    }
}
