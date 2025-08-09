@extends('layouts.app')
@section('title', 'Liên hệ - Dashboard')
@section('content')
<div class="contact-warning">
    <span class="contact-warning-icon">⚠️</span>
    Lưu ý: Vui lòng không chia sẻ thông tin liên hệ của tôi cho bên thứ ba khi chưa có sự đồng ý.
</div>
<div class="contact-container">
    <h1 class="contact-title">Liên hệ với tôi</h1>
    <div class="contact-list">
        <div class="contact-item">
            <span class="contact-icon" style="background:#1976d2;">✉️</span>
            <span class="contact-label">Email:</span>
            <a href="mailto:hanvadev@gmail.com" class="contact-link">nguyenvanhan.pers@gmail.com</a>
        </div>
        <div class="contact-item">
            <span class="contact-icon" style="background:#43a047;">📞</span>
            <span class="contact-label">Số điện thoại:</span>
            <a href="tel:0982341387" class="contact-link">0982 341 387</a>
        </div>
        <div class="contact-item">
            <span class="contact-icon" style="background:#00b341;">💬</span>
            <span class="contact-label">Zalo:</span>
            <a href="https://zalo.me/0982341387" class="contact-link" target="_blank">0982 341 387</a>
        </div>
        <div class="contact-item">
            <span class="contact-icon" style="background:#1877f2;">📘</span>
            <span class="contact-label">Facebook:</span>
            <a href="https://www.facebook.com/aguh.hann11" class="contact-link" target="_blank">facebook.com/aguh.hann11</a>
        </div>
        <div class="contact-item">
            <span class="contact-icon" style="background:#0a66c2;">💼</span>
            <span class="contact-label">LinkedIn:</span>
            <a href="https://linkedin.com/in/hanvadev" class="contact-link" target="_blank">linkedin.com/in/hanvadev</a>
        </div>
        <div class="contact-item">
            <span class="contact-icon" style="background:#333;">🐱</span>
            <span class="contact-label">Github:</span>
            <a href="https://github.com/hannv11" class="contact-link" target="_blank">github.com/hannv11</a>
        </div>
    </div>
</div>

<style>
.contact-container {
    max-width: 520px;
    margin: 48px auto 0 auto;
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 2px 12px #0001;
    padding: 44px 32px 36px 32px;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.contact-title {
    font-size: 2em;
    font-weight: 800;
    margin-bottom: 32px;
    color: #1976d2;
    text-align: center;
}
.contact-list {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 22px;
}
.contact-item {
    display: flex;
    align-items: center;
    gap: 14px;
    font-size: 1.13em;
    background: #f6f8fa;
    border-radius: 12px;
    padding: 14px 18px;
    box-shadow: 0 1px 4px #0001;
}
.contact-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 8px;
    font-size: 1.45em;
    color: #fff;
    box-shadow: 0 1px 4px #0001;
}
.contact-label {
    font-weight: 600;
    color: #222;
    min-width: 110px;
}
.contact-link {
    color: #1976d2;
    text-decoration: underline;
    word-break: break-all;
}
.contact-link:hover {
    color: #0d47a1;
}
.contact-warning {
    /* margin-top: 36px; */
    background: #fffbe6;
    color: #b26a00;
    border-radius: 10px;
    padding: 14px 18px;
    text-align: center;
    font-size: 1.08em;
    font-weight: 500;
    box-shadow: 0 1px 4px #0001;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.contact-warning-icon {
    font-size: 1.3em;
}
@media (max-width: 700px) {
    .contact-container { padding: 22px 2vw 18px 2vw; }
    .contact-title { font-size: 1.3em; }
    .contact-item { font-size: 1em; padding: 10px 6px; }
    .contact-icon { width: 30px; height: 30px; font-size: 1.1em; }
}
</style>
@endsection 