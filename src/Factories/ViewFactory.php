<?php

namespace Factories;

use View\View;

/**
 * ViewFactory
 *
 * 負責建立 View 物件
 * 並注入 views 路徑
 */
class ViewFactory
{
    /**
     * views 根目錄
     * 例如: /resources/views
     */
    private $viewPath;

    /**
     * 建構子注入 viewPath
     *
     * 這就是為什麼它要 singleton
     */
    public function __construct($viewPath)
    {
        $this->viewPath = $viewPath;
    }

    /**
     * 建立 View 物件（但不 render）
     */
    public function create($template, $data = [])
    {
        return new View(
            $this->viewPath,
            $template,
            $data
        );
    }

    /**
     * 快速 render
     *
     * Controller 最常用
     */
    public function render($template, $data = [])
    {
        $view = $this->create($template, $data);
        return $view->render();
    }
}
