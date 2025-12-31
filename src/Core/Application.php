<?php

namespace Core;

use Http\Request;
use Http\Response;
use Factories\RequestFactory;
use Factories\ResponseFactory;
use Factories\MiddlewareFactory;

/**
 * Application
 *
 * 框架的「核心入口」
 * - 管理路由
 * - 管理 middleware
 * - 啟動 request → response 的整個生命週期
 */
class Application
{
    /**
     * DI Container
     * 所有服務（router、db、config...）都從這裡來
     */
    private $container;

    /**
     * 全域 middleware 清單
     * 每個 request 都會跑過
     */
    private $middlewares = [];

    /**
     * Application 建構子
     *
     * @param Container $container
     */
    public function __construct($container)
    {
        $this->container = $container;
    }

    /**
     * 註冊 GET 路由
     */
    public function get($path, $handler)
    {
        $this->container
            ->make('router')
            ->create('GET', $path, $handler);

        return $this;
    }

    /**
     * 註冊 POST 路由
     */
    public function post($path, $handler)
    {
        $this->container
            ->make('router')
            ->create('POST', $path, $handler);

        return $this;
    }

    /**
     * 註冊 PUT 路由
     */
    public function put($path, $handler)
    {
        $this->container
            ->make('router')
            ->create('PUT', $path, $handler);

        return $this;
    }

    /**
     * 註冊 DELETE 路由
     */
    public function delete($path, $handler)
    {
        $this->container
            ->make('router')
            ->create('DELETE', $path, $handler);

        return $this;
    }

    /**
     * 註冊全域 middleware
     *
     * middleware 可以是：
     * - class 名稱
     * - callable
     */
    public function use($middleware)
    {
        $this->middlewares[] = $middleware;
        return $this;
    }

    /**
     * 啟動應用程式
     *
     * 整個 HTTP Request Lifecycle 的起點
     */
    public function run()
    {
        try {
            /**
             * 1️⃣ 建立 Request 與 Response 物件
             * Factory 負責「怎麼建」
             * Application 只管「用」
             */
            $request  = RequestFactory::createFromGlobals();
            $response = ResponseFactory::create();

            /**
             * 2️⃣ 路由比對
             */
            $router = $this->container->make('router');
            $route  = $router->match($request->method, $request->uri);

            /**
             * 3️⃣ 找不到路由 → 404
             */
            if (!$route) {
                $response
                    ->html('<h1>404 - Page Not Found</h1>', 404)
                    ->send();
                return;
            }

            /**
             * 4️⃣ 將 route handler 包成 callable
             *
             * 這個 closure 是「middleware pipeline 的終點」
             */
            $handler = function ($request, $response) use ($route) {
                return $route->execute($request, $response);
            };

            /**
             * 5️⃣ 如果有 middleware
             * 交給 MiddlewarePipeline 處理
             */
            if (!empty($this->middlewares)) {

                $pipeline = MiddlewareFactory::createPipeline(
                    $this->middlewares
                );

                $result = $pipeline->handle(
                    $request,
                    $response,
                    $handler
                );
            } else {
                /**
                 * 6️⃣ 沒有 middleware，直接執行 handler
                 */
                $result = $handler($request, $response);
            }

            /**
             * 7️⃣ 如果回傳的是 Response，就送出
             */
            if ($result instanceof Response) {
                $result->send();
            }
        } catch (\Exception $e) {

            /**
             * 8️⃣ 捕捉所有未處理例外
             */
            $this->handleException($e);
        }
    }

    /**
     * 統一的例外處理
     */
    private function handleException(\Exception $e)
    {
        http_response_code(500);
        echo "<h1>500 - Internal Server Error</h1>";
        echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    }

    /**
     * 取得 Container
     * 讓外部仍可操作 DI
     */
    public function container()
    {
        return $this->container;
    }
}
