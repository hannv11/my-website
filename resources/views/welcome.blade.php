<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Chào mừng đến với Website của tôi!</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; color: #222; margin: 0; }
        .container { max-width: 800px; margin: 60px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px #0001; padding: 32px; }
        .main-flex { display: flex; align-items: center; gap: 32px; }
        .main-img { width: 30%; min-width: 120px; max-width: 200px; border-radius: 10px; box-shadow: 0 2px 8px #0002; }
        .main-content { width: 70%; }
        h1 { color: #007bff; margin-top: 0; }
        .tag { display: inline-block; background: #e3f2fd; color: #1976d2; padding: 4px 12px; border-radius: 8px; margin-bottom: 16px; }
        .footer { margin-top: 32px; color: #888; font-size: 0.95em; }
        a { color: #1976d2; text-decoration: none; }
        a:hover { text-decoration: underline; }
        @media (max-width: 700px) {
            .main-flex { flex-direction: column; align-items: center; gap: 18px; }
            .main-img { width: 60%; max-width: 260px; }
            .main-content { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="main-flex">
            <img src="/images/1.jpg" alt="Embedded Systems" class="main-img">
            <div class="main-content">
                <span class="tag">Sinh viên Điện tử Viễn thông</span>
                <h1>Xin chào! 👋</h1>
                <p>
                    Tôi là <b>Nguyễn Văn Hân</b>, sinh viên ngành Điện tử Viễn thông, định hướng phát triển trong lĩnh vực <b>Hệ thống Nhúng</b> và <b>IoT</b>.
                </p>
                <p>
                    Đam mê lập trình vi điều khiển, thiết kế mạch, và xây dựng các giải pháp kết nối thông minh cho cuộc sống hiện đại.
                </p>
                <p>
                    <i>"Embedded systems are the heart of modern technology!"</i>
                </p>
                <a href="/home" style="display:inline-block; margin:24px 0 0 0; padding:12px 32px; background:#1976d2; color:#fff; border-radius:8px; font-size:1.1em; font-weight:bold; text-decoration:none; box-shadow:0 2px 8px #1976d233; transition:background 0.2s;">Vào trang chủ</a>
            </div>
        </div>
        <div class="footer">
            Liên hệ: <a href="mailto:your.email@example.com">your.email@example.com</a> <br>
            LinkedIn: <a href="https://www.linkedin.com/in/yourprofile" target="_blank">yourprofile</a>
        </div>
    </div>
</body>
</html>
