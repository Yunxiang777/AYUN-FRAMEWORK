<?php

namespace Http\Middleware;

/**
 * Class MiddlewarePipeline
 *
 * MiddlewarePipeline 的責任：
 * - 將「多個 middleware」組合成「一個 callable」
 * - 依序執行 middleware → 最後執行 route handler
 *
 * 簡單說：
 * MiddlewarePipeline = middleware 執行順序的引擎
 */
class MiddlewarePipeline
{
    /**
     * middleware 清單
     *
     * 範例：
     * [
     *   new LogMiddleware(),
     *   new AuthMiddleware(),
     * ]
     */
    private $middlewares = [];

    /**
     * 建構子
     *
     * @param array $middlewares
     * 傳入所有要執行的 middleware
     */
    public function __construct(array $middlewares)
    {
        $this->middlewares = $middlewares;
    }

    /**
     * 執行 middleware pipeline
     *
     * @param object   $request  Request 物件
     * @param object   $response Response 物件
     * @param callable $next     最終 handler（通常是 route / controller）
     *
     * @return mixed
     */
    public function handle($request, $response, $next)
    {
        /**
         * 這一段是整個 middleware 機制最核心、也最難懂的地方
         *
         * 我們的目標是：
         * 把 middleware 陣列轉成「一層包一層的 closure」
         *
         * middleware 原始順序：
         *   [Log, Auth]
         *
         * 實際執行順序希望是：
         *   Log → Auth → Controller
         *
         * 但 closure 包裝必須「反向建立」
         */

        $pipeline = array_reduce(

            /**
             * 為什麼要 array_reverse？
             *
             * middleware 原本是：
             *   [Log, Auth]
             *
             * 包 closure 時要從「最後一個」開始包，
             * 所以先反轉成：
             *   [Auth, Log]
             */
            array_reverse($this->middlewares),

            /**
             * array_reduce 的 callback
             *
             * @param callable $next
             *        上一層包好的 closure（或最終 handler）
             *
             * @param object   $middleware
             *        當前要包進來的 middleware
             */
            function ($next, $middleware) {

                /**
                 * 回傳一個新的 closure
                 *
                 * 這個 closure：
                 * - 接收 request / response
                 * - 呼叫 middleware 的 handle()
                 * - 把「下一層」傳進去
                 */
                return function ($request, $response) use ($middleware, $next) {

                    /**
                     * 實際執行 middleware
                     *
                     * middleware::handle(
                     *   $request,
                     *   $response,
                     *   $nextClosure
                     * )
                     */
                    return $middleware->handle(
                        $request,
                        $response,
                        $next
                    );
                };
            },

            /**
             * array_reduce 的初始值
             *
             * 也就是：
             * 「最後一個要執行的東西」
             *
             * 通常是：
             * - route handler
             * - controller action
             */
            $next
        );

        /**
         * 到這裡為止：
         *
         * $pipeline 已經是一個完整的 callable
         * 裡面包了：
         *
         * LogMiddleware
         *   → AuthMiddleware
         *     → Route handler
         *
         * 現在只要「呼叫一次」就會全部跑完
         */

        return $pipeline($request, $response);
    }
}
