<?php

namespace Controllers;

use Factories\ResponseFactory;

/**
 * HomeController
 *
 * Controller 的責任只有一個：
 * 👉 接收 Request
 * 👉 呼叫 Service / View
 * 👉 回傳 Response
 *
 * ❗ Controller 不該：
 * - 直接處理 SQL
 * - 直接 echo
 * - 直接操作 header
 */
class HomeController
{
    /**
     * GET /
     */
    public function index($request, $response)
    {
        /**
         * 要傳給 View 的資料
         * 本質就是一個 array
         */
        $data = [
            'title'   => '首頁',
            'message' => '歡迎來到迷你 PHP Framework！'
        ];

        /**
         * 從 Container 取出 view factory
         *
         * 為什麼用 Container？
         * - Controller 不需要知道 ViewFactory 怎麼 new
         * - 依賴交給 Container 管理
         */
        $viewFactory = \Core\Container::getInstance()->make('view');

        /**
         * render() 回傳的是「HTML 字串」
         * ❗不是 echo
         */
        $html = $viewFactory->render('home', $data);

        /**
         * 把 HTML 包成 Response
         * 並回傳給 Application
         */
        return $response->html($html);
    }

    /**
     * GET /about
     */
    public function about($request, $response)
    {
        /**
         * 簡單頁面也可以直接回傳 HTML
         * 不一定每個 action 都要用 view
         */
        return $response->html(
            '<h1>關於我們</h1><p>這是一個使用工廠模式的 PHP 框架</p>'
        );
    }
}
