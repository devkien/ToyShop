<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Gửi Mail Google</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            padding: 40px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input,
        textarea,
        button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .success,
        .error {
            text-align: center;
            margin-top: 15px;
            font-weight: bold;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Email được gửi từ : {{ $name }}</h2>
        <h4>Với nội dung là : {{ $body }}</h4>
        {{-- <form id="contactForm">
            <input type="text" name="user_name" placeholder="Họ tên" required />
            <input type="email" name="user_email" placeholder="Email" required />
            <textarea name="message" rows="5" placeholder="Nội dung" required></textarea>
            <button type="submit">Gửi</button>
        </form>
        <div id="statusMessage"></div> --}}
    </div>

    <!-- EmailJS SDK -->
    <script src="https://cdn.emailjs.com/dist/email.min.js"></script>
    <script>
        // Khởi tạo EmailJS với public key của bạn
        (function() {
            emailjs.init("YOUR_PUBLIC_KEY"); // Thay YOUR_PUBLIC_KEY bằng key của bạn
        })();

        // Xử lý form gửi
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            emailjs.sendForm('YOUR_SERVICE_ID', 'YOUR_TEMPLATE_ID', this)
                .then(function() {
                    document.getElementById('statusMessage').innerHTML =
                        '<div class="success">Gửi thành công!</div>';
                }, function(error) {
                    document.getElementById('statusMessage').innerHTML = '<div class="error">Có lỗi xảy ra: ' +
                        error.text + '</div>';
                });

            this.reset();
        });
    </script>
</body>

</html>
