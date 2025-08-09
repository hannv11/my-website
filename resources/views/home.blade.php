@extends('layouts.app')
@section('title', 'Dashboard - Nguyễn Văn Hân')
@section('content')
<div class="profile-container">
    <div class="profile-header">
        <div class="profile-avatar">
            <img src="/images/1.jpg" alt="Nguyễn Văn Hân" />
        </div>
        <div class="profile-info">
            <h1 class="profile-name">Nguyễn Văn Hân</h1>
            <div class="profile-contact">
                <span>📞 (84) 982.341387</span> |
                <span>✉️ <a href="mailto:nguuyenvanhan.pers@gmail.com">nguuyenvanhan.pers@gmail.com</a></span> |
                <span>🔗 <a href="https://linkedin.com/in/han-nguyen-4b8621315" target="_blank">linkedin.com/in/han-nguyen-4b8621315</a></span>
            </div>
        </div>
    </div>
    <div class="profile-section">
        <h2 class="profile-section-title">🎓 Học vấn</h2>
        <div class="profile-section-content">
            <b>CỬ NHÂN NGÀNH ĐIỆN TỬ - VIỄN THÔNG</b> <span class="profile-date">(Dự kiến 2026)</span><br>
            Hanoi University of Science and Technology (HUST) | Hanoi, Vietnam<br>
            GPA: 2.6
        </div>
    </div>
    <div class="profile-section">
        <h2 class="profile-section-title">💻 Kinh nghiệm phát triển phần mềm</h2>
        <div class="profile-section-content">
            <ul>
                <li><b>Hệ thống báo cháy tự động (2022):</b> Thiết kế và lập trình hệ thống cảm biến phát hiện cháy dùng Arduino, điều khiển vòi phun nước tự động, gửi cảnh báo qua ứng dụng di động.</li>
                <li><b>Website thương mại điện tử (2022):</b> Xây dựng hệ thống bán hàng sử dụng PHP, MySQL; tích hợp giỏ hàng, thanh toán, quản lý sản phẩm; tối ưu hiệu suất và bảo mật.</li>
                <li><b>Website thương mại điện tử nâng cấp (2023):</b> Nâng cấp hệ thống với Laravel framework, SQL Server; tích hợp API thanh toán, thiết kế giao diện hiện đại bằng Bootstrap.</li>
                <li><b>Caro game (2024):</b> Sử dụng C/C++ để tạo ra một trò chơi đơn giản.</li>
                <li><b>Điều khiển LED (2024):</b> Sử dụng C/C++ lập trình nhúng trên Arduino để điều khiển dãy LED.</li>
            </ul>
        </div>
    </div>
    <div class="profile-section">
        <h2 class="profile-section-title">🚀 Các dự án tiêu biểu</h2>
        <div class="profile-section-content">
            <ul>
                <li><b>Hệ thống báo cháy tự động (2022):</b> Thiết kế, phát triển hệ thống cảm biến phát hiện cháy sử dụng Arduino, tích hợp mô-đun điều khiển vòi phun nước tự động, kiểm thử đa môi trường.</li>
                <li><b>Website thương mại điện tử (2022):</b> Phát triển website bán lẻ thời trang với HTML, CSS, PHP, MySQL; xây dựng giỏ hàng, quản lý sản phẩm, thanh toán, tối ưu hiệu suất và bảo mật.</li>
                <li><b>Website thương mại điện tử (nâng cấp) (2023):</b> Chuyển sang Laravel, SQL Server, tích hợp API thanh toán, quản lý người dùng, sử dụng Bootstrap cho giao diện hiện đại.</li>
                <li><b>Caro game (2024):</b> Phát triển trò chơi cờ Caro bằng C++ với giao diện đồ họa đơn giản.</li>
                <li><b>Điều khiển dãy đèn LED (2024):</b> Thiết kế, lập trình hệ thống điều khiển đèn LED Arduino, tích hợp nhiều chế độ sáng.</li>
            </ul>
        </div>
    </div>
    <div class="profile-section">
        <h2 class="profile-section-title">🛠️ Kỹ năng kỹ thuật</h2>
        <div class="profile-section-content">
            <ul class="profile-skills">
                <li><b>Ngôn ngữ lập trình:</b> C/C++, Java, PHP, HTML</li>
                <li><b>Cơ sở dữ liệu:</b> MySQL, SQL Server</li>
                <li><b>Hệ điều hành:</b> Android, Windows, Linux, iOS, macOS</li>
                <li><b>Kiến thức nền tảng:</b> Toán học ứng dụng, Vật lý kỹ thuật</li>
            </ul>
        </div>
    </div>
</div>
<style>
.profile-container {
    max-width: 900px;
    margin: 48px auto 0 auto;
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 2px 12px #0001;
    padding: 36px 32px 40px 32px;
}
.profile-header {
    display: flex;
    align-items: center;
    gap: 28px;
    margin-bottom: 28px;
}
.profile-avatar img {
    width: 90px;
    height: 90px;
    border-radius: 16px;
    object-fit: cover;
    box-shadow: 0 2px 8px #1976d211;
}
.profile-info {
    flex: 1;
}
.profile-name {
    font-size: 2em;
    font-weight: 800;
    margin-bottom: 8px;
    color: #1976d2;
}
.profile-contact {
    color: #444;
    font-size: 1.08em;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
}
.profile-contact a { color: #1976d2; text-decoration: underline; }
.profile-section {
    margin-bottom: 28px;
}
.profile-section-title {
    font-size: 1.18em;
    font-weight: 700;
    color: #222;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.profile-section-content {
    color: #222;
    font-size: 1.08em;
    line-height: 1.7;
}
.profile-section-content ul {
    margin: 0 0 0 18px;
    padding: 0;
}
.profile-section-content li {
    margin-bottom: 7px;
}
.profile-date {
    color: #888;
    font-size: 0.98em;
    margin-left: 8px;
}
.profile-skills li { margin-bottom: 4px; }
@media (max-width: 900px) {
    .profile-container { padding: 12px 2vw 18px 2vw; }
    .profile-header { flex-direction: column; align-items: flex-start; gap: 12px; }
    .profile-avatar img { width: 64px; height: 64px; }
    .profile-name { font-size: 1.2em; }
}
</style>
@endsection 