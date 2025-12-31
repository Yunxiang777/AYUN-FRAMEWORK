<?php

namespace Controllers;

use Factories\ResponseFactory;

/**
 * UserController
 *
 * 這是一個「API 風格」Controller
 * - 不 render view
 * - 全部回傳 JSON
 */
class UserController
{
    /**
     * GET /users
     */
    public function index($request, $response)
    {
        /**
         * 假資料
         * 真實情況會從 DB 來
         */
        $users = [
            ['id' => 1, 'name' => '張三', 'email' => 'zhang@example.com'],
            ['id' => 2, 'name' => '李四', 'email' => 'li@example.com'],
            ['id' => 3, 'name' => '王五', 'email' => 'wang@example.com'],
        ];

        /**
         * 回傳 JSON response
         */
        return $response->json([
            'success' => true,
            'data'    => $users
        ]);
    }

    /**
     * GET /users/{id}
     */
    public function show($request, $response)
    {
        /**
         * 取 route 參數
         *
         * /users/5
         * ↓
         * $request->params['id'] = 5
         */
        $id = $request->param('id');

        /**
         * 模擬單一使用者
         */
        $user = [
            'id'    => $id,
            'name'  => '用戶 ' . $id,
            'email' => "user{$id}@example.com"
        ];

        return $response->json([
            'success' => true,
            'data'    => $user
        ]);
    }

    /**
     * POST /users
     */
    public function create($request, $response)
    {
        /**
         * 取得 POST 參數
         */
        $name  = $request->post('name');
        $email = $request->post('email');

        /**
         * 真實世界這裡會：
         * - 驗證
         * - 呼叫 Model
         * - 寫入 DB
         */

        return $response->json([
            'success' => true,
            'message' => '用戶創建成功',
            'data'    => [
                'id'    => rand(100, 999),
                'name'  => $name,
                'email' => $email
            ]
        ]);
    }
}
