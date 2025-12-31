<?php

namespace Core;

/**
 * 依賴注入容器（Service Container / DI Container）
 *
 * 功能：
 * - 管理所有服務（Service）
 * - 負責「建立物件」而不是讓外部 new
 * - 控制 singleton（單例）與一般物件生命週期
 */
class Container
{
    /**
     * Container 自己的單例實體
     * 整個應用程式只會有一個 Container
     */
    private static $instance = null;

    /**
     * 所有服務的「工廠方法」
     * [
     *   'db' => function($container) { return new Connection(...); }
     * ]
     */
    private $services = [];

    /**
     * 標記哪些服務是 singleton
     * [
     *   'db' => true
     * ]
     */
    private $singletons = [];

    /**
     * 已經建立過的 singleton 實體
     * [
     *   'db' => Connection 物件
     * ]
     */
    private $instances = [];

    /**
     * 私有建構子
     * 防止外部使用 new Container()
     * 強制只能用 getInstance()
     */
    private function __construct() {}

    /**
     * 取得 Container 單例
     *
     * Singleton Pattern
     */
    public static function getInstance()
    {
        // 如果還沒有建立過 Container
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * 註冊一般服務（每次 make 都會產生新物件）
     *
     * @param string   $name     服務名稱
     * @param callable $factory 負責建立物件的工廠函式
     */
    public function register($name, $factory)
    {
        $this->services[$name] = $factory;
    }

    /**
     * 註冊 singleton 服務
     * 整個應用程式只會建立一次
     */
    public function singleton($name, $factory)
    {
        // 註冊工廠
        $this->services[$name] = $factory;

        // 標記為 singleton
        $this->singletons[$name] = true;
    }

    /**
     * 從容器取得（或建立）服務
     *
     * @param string $name
     * @return mixed
     */
    public function make($name)
    {
        // 如果服務沒註冊過，直接丟例外
        if (!isset($this->services[$name])) {
            throw new \Exception("Service {$name} not found");
        }

        // 如果是 singleton
        if (isset($this->singletons[$name])) {

            // 還沒建立過實體
            if (!isset($this->instances[$name])) {

                // 執行工廠，並把 Container 傳進去
                // 讓服務可以取得其他依賴
                $this->instances[$name] = $this->services[$name]($this);
            }

            // 回傳同一個實體
            return $this->instances[$name];
        }

        // 非 singleton：每次都呼叫工廠，產生新物件
        return $this->services[$name]($this);
    }

    /**
     * 檢查某個服務是否已註冊
     */
    public function has($name)
    {
        return isset($this->services[$name]);
    }
}
