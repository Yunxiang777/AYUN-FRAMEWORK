<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 20px;
            padding: 60px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 800px;
            text-align: center;
        }
        h1 {
            color: #667eea;
            font-size: 3em;
            margin-bottom: 20px;
        }
        p {
            color: #666;
            font-size: 1.2em;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        .feature {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .feature h3 {
            color: #764ba2;
            margin-bottom: 10px;
        }
        .links {
            margin-top: 40px;
        }
        .links a {
            display: inline-block;
            margin: 10px;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: background 0.3s;
        }
        .links a:hover {
            background: #764ba2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?= htmlspecialchars($message) ?></h1>
        <p>這是一個使用工廠模式構建的輕量級 PHP 框架，具有清晰的架構和易於擴展的特性。</p>
        
        <div class="features">
            <div class="feature">
                <h3>🏭 工廠模式</h3>
                <p>大量使用工廠模式，代碼結構清晰</p>
            </div>
            <div class="feature">
                <h3>🛣️ 路由系統</h3>
                <p>支援動態路由參數和 RESTful API</p>
            </div>
            <div class="feature">
                <h3>🔧 依賴注入</h3>
                <p>內建容器管理服務依賴</p>
            </div>
            <div class="feature">
                <h3>📦 中間件</h3>
                <p>靈活的中間件管道系統</p>
            </div>
        </div>

        <div class="links">
            <a href="/about">關於我們</a>
            <a href="/api/users">API 示例</a>
            <a href="/hello/世界">測試路由</a>
        </div>
    </div>
</body>
</html>