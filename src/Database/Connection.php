<?php

namespace Database;

use PDO;

/**
 * Connection
 *
 * 這個 class 的責任只有一個：
 * 👉 管理「資料庫連線」並提供基本操作方法
 *
 * 在 framework 裡，它通常會被：
 * - 當成 Singleton（每個 request 只要一個）
 * - 由 Container 管理
 */
class Connection
{
    /**
     * 真正的 PDO 物件
     */
    private $pdo;

    /**
     * 建立資料庫連線
     *
     * @param array $config
     * [
     *   'host'     => 'localhost',
     *   'database' => 'test',
     *   'username' => 'root',
     *   'password' => '1234'
     * ]
     */
    public function __construct($config)
    {
        /**
         * DSN = Data Source Name
         * 告訴 PDO：
         * - 用什麼 driver（mysql）
         * - 連哪台主機
         * - 哪個資料庫
         * - 用什麼編碼
         */
        $dsn = sprintf(
            "mysql:host=%s;dbname=%s;charset=utf8mb4",
            $config['host'],
            $config['database']
        );

        /**
         * 建立 PDO 連線
         */
        $this->pdo = new PDO(
            $dsn,
            $config['username'],
            $config['password'],
            [
                // 發生 SQL 錯誤時直接丟 Exception
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                // 預設用「關聯陣列」取資料
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }

    /**
     * query()
     *
     * 用來執行「會回傳資料」的 SQL
     * 例如：
     * - SELECT
     */
    public function query($sql, $params = [])
    {
        /**
         * prepare = 預處理 SQL
         * 可以避免 SQL Injection
         */
        $stmt = $this->pdo->prepare($sql);

        /**
         * 執行 SQL，並綁定參數
         */
        $stmt->execute($params);

        /**
         * 回傳所有資料列
         */
        return $stmt->fetchAll();
    }

    /**
     * execute()
     *
     * 用來執行「不需要回傳資料」的 SQL
     * 例如：
     * - INSERT
     * - UPDATE
     * - DELETE
     */
    public function execute($sql, $params = [])
    {
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * 取得最後一次 INSERT 的 ID
     */
    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }
}
