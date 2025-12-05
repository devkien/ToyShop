<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>404 - Không tìm thấy trang</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top left, #ffe6cc, #f9d4b3, #f5c19d);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            color: #333;
        }

        .background-blur {
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(255, 200, 150, 0.3);
            filter: blur(120px);
            border-radius: 50%;
            top: -100px;
            right: -150px;
            z-index: 0;
        }

        .background-blur2 {
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 170, 100, 0.2);
            filter: blur(100px);
            border-radius: 50%;
            bottom: -100px;
            left: -100px;
            z-index: 0;
        }

        .container {
            z-index: 1;
            background: rgba(255, 255, 255, 0.85);
            padding: 50px 40px;
            border-radius: 20px;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
            animation: fadeIn 1s ease-out;
        }

        h1 {
            font-size: 96px;
            color: #ff7a00;
            margin-bottom: 10px;
        }

        h2 {
            font-size: 28px;
            margin-bottom: 15px;
        }

        p {
            font-size: 16px;
            color: #555;
            margin-bottom: 25px;
        }

        a.button {
            display: inline-block;
            padding: 12px 26px;
            background-color: #ff7a00;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 30px;
            transition: background 0.3s ease;
        }

        a.button:hover {
            background-color: #e06300;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="background-blur"></div>
    <div class="background-blur2"></div>
    <div class="container">
        <h1>404</h1>
        <h2>Không tìm thấy trang</h2>
        <p>Trang bạn đang truy cập không tồn tại hoặc đã bị xoá.</p>
        <a href="/" class="button">Quay về trang chủ</a>
    </div>
</body>

</html>
