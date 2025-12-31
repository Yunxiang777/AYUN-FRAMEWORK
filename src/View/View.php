<?php

namespace View;

/**
 * View
 *
 * View 的責任：
 * 👉 把「資料」套進「模板」，產生 HTML 字串
 *
 * 它不輸出、不 echo
 * 只負責「render 成字串」
 */
class View
{
    /**
     * views 根目錄
     * 例如：src/views
     */
    private $viewPath;

    /**
     * 模板名稱（不含 .php）
     * 例如：users/show
     */
    private $template;

    /**
     * 要傳進 view 的資料
     * 例如：['user' => $user]
     */
    private $data;

    /**
     * 建立 View
     */
    public function __construct($viewPath, $template, $data)
    {
        $this->viewPath = $viewPath;
        $this->template = $template;
        $this->data     = $data;
    }

    /**
     * render()
     *
     * 回傳「HTML 字串」
     */
    public function render()
    {
        /**
         * 組出實際檔案路徑
         *
         * 例如：
         * viewPath = /app/views
         * template = users/show
         *
         * => /app/views/users/show.php
         */
        $filePath = $this->viewPath . '/' . $this->template . '.php';

        /**
         * 模板不存在就直接丟錯
         */
        if (!file_exists($filePath)) {
            throw new \Exception(
                "View {$this->template} not found at {$filePath}"
            );
        }

        /**
         * extract()
         *
         * 把 data 陣列變成變數
         *
         * ['user' => $user]
         * ↓
         * $user = $user
         */
        extract($this->data);

        /**
         * 開啟 output buffer
         * 接下來的 echo 都會被「暫存」
         */
        ob_start();

        /**
         * include 模板檔
         * 模板內可以直接使用 $user
         */
        include $filePath;

        /**
         * 取得 buffer 內容並清空
         * 回傳 HTML 字串
         */
        return ob_get_clean();
    }
}
