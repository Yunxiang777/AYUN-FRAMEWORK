<?php

namespace Http\Middleware;

/**
 * LogMiddleware
 *
 * 這是一個「前置型 middleware」
 * 功能：
 * - 在 request 進來時記錄請求資訊
 * - 不阻斷流程，最後一定會放行到下一層
 */
class LogMiddleware
{
    /**
     * Middleware 標準介面：
     *
     * handle($request, $response, $next)
     *
     * @param object   $request   Request 物件
     * @param object   $response  Response 物件
     * @param callable $next      下一層 middleware / controller
     */
    public function handle($request, $response, $next)
    {
        /**
         * 這裡是「進入 controller 之前」執行
         * 所以很適合做：
         * - log
         * - debug
         * - metrics
         */

        // 組合 log 內容
        $log = sprintf(
            "[%s] %s %s\n",
            date('Y-m-d H:i:s'), // 請求時間
            $request->method,   // HTTP method，例如 GET / POST
            $request->uri       // 請求路徑，例如 /users/10
        );

        /**
         * 把 log 寫入檔案
         *
         * FILE_APPEND 表示：
         * - 不覆蓋舊資料
         * - 每次請求都追加一行
         */
        file_put_contents(
            __DIR__ . '/../../../storage/logs/access.log',
            $log,
            FILE_APPEND
        );

        /**
         * ⚠️ 這一行是 middleware 的靈魂
         *
         * 呼叫 $next() 表示：
         * - 「這一關我處理完了」
         * - 「請繼續往下走」
         *
         * 如果你不呼叫：
         *   return $next(...)
         *
         * 那整個 request 會被「中斷在這裡」
         */
        return $next($request, $response);
    }
}
