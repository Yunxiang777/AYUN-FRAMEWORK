<?php

namespace Http;

/**
 * Class Response
 *
 * Response 物件代表「一次 HTTP 回應」
 *
 * 目的：
 * - 封裝 HTTP status / headers / body
 * - 讓 Controller / Middleware 用物件方式組合回應
 * - 最後由 send() 統一輸出給瀏覽器
 */
class Response
{
    /**
     * 回應內容（response body）
     * 例如：HTML、JSON、純文字
     */
    private $content = '';

    /**
     * HTTP 狀態碼
     * 預設為 200 OK
     */
    private $status = 200;

    /**
     * HTTP headers
     * 以 key => value 形式儲存
     */
    private $headers = [];

    /**
     * 設定 JSON 回應
     *
     * 使用情境：
     * - API 回傳
     * - AJAX 請求
     *
     * @param mixed $data   要回傳的資料
     * @param int   $status HTTP status code
     *
     * @return $this  回傳自己，支援 chain 呼叫
     */
    public function json($data, $status = 200)
    {
        // 設定 HTTP 狀態碼
        $this->status = $status;

        // 設定 Content-Type 為 JSON
        $this->headers['Content-Type'] = 'application/json';

        // 將資料轉為 JSON 字串
        // JSON_UNESCAPED_UNICODE：避免中文字被轉成 \uXXXX
        $this->content = json_encode($data, JSON_UNESCAPED_UNICODE);

        return $this;
    }

    /**
     * 設定 HTML 回應
     *
     * 使用情境：
     * - 一般網頁輸出
     * - View render 結果
     */
    public function html($content, $status = 200)
    {
        // 設定 HTTP 狀態碼
        $this->status = $status;

        // 設定 Content-Type 為 HTML
        $this->headers['Content-Type'] = 'text/html; charset=utf-8';

        // 設定回應內容
        $this->content = $content;

        return $this;
    }

    /**
     * 設定純文字回應
     *
     * 使用情境：
     * - debug
     * - CLI / webhook
     */
    public function text($content, $status = 200)
    {
        // 設定 HTTP 狀態碼
        $this->status = $status;

        // 設定 Content-Type 為純文字
        $this->headers['Content-Type'] = 'text/plain; charset=utf-8';

        // 設定回應內容
        $this->content = $content;

        return $this;
    }

    /**
     * 設定重新導向（Redirect）
     *
     * 使用情境：
     * - 登入成功導向
     * - 權限不足導向
     *
     * 注意：
     * - redirect 通常不需要 body
     * - 瀏覽器會依 Location header 自動跳轉
     */
    public function redirect($url, $status = 302)
    {
        // 設定 HTTP 狀態碼（預設 302 Found）
        $this->status = $status;

        // 設定 Location header
        $this->headers['Location'] = $url;

        return $this;
    }

    /**
     * 將 Response 真正送出給瀏覽器
     *
     * ⚠️ 這是整個 Response 最重要的方法
     *
     * 做的事情：
     * 1. 設定 HTTP status code
     * 2. 輸出所有 headers
     * 3. echo body
     */
    public function send()
    {
        // 設定 HTTP 狀態碼
        http_response_code($this->status);

        // 逐一送出 HTTP headers
        foreach ($this->headers as $key => $value) {
            header("{$key}: {$value}");
        }

        // 輸出回應內容
        echo $this->content;
    }
}
