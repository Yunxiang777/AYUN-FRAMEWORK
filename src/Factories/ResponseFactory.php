<?php

namespace Factories;

use Http\Response;

/**
 * ResponseFactory
 *
 * 專門負責「建立 Response 物件」
 * Application / Controller 不需要自己 new Response
 */
class ResponseFactory
{
    /**
     * 建立一個空的 Response
     *
     * 常用於 Application::run()
     */
    public static function create()
    {
        return new Response();
    }

    /**
     * 快速建立 JSON Response
     *
     * @param mixed $data   回傳資料
     * @param int   $status HTTP status code
     */
    public static function json($data, $status = 200)
    {
        $response = new Response();

        // 設定 header + body + status
        return $response->json($data, $status);
    }

    /**
     * 快速建立 HTML Response
     */
    public static function html($content, $status = 200)
    {
        $response = new Response();
        return $response->html($content, $status);
    }
}
