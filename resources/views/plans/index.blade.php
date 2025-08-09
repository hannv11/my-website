@extends('layouts.app')
@section('title', 'Dự định - Dashboard')
@section('content')
<div class="plans-update-container">
    <div class="plans-update-icon">🚧</div>
    <div class="plans-update-title">Trang đang được cập nhật!</div>
    {{-- <div class="plans-update-desc">Trang Dự định sẽ sớm ra mắt với nhiều nội dung hữu ích cho bạn.</div> --}}
</div>
<style>
.plans-update-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 340px;
    background: #fff;
    border-radius: 22px;
    box-shadow: 0 2px 12px #0001;
    margin: 48px auto 0 auto;
    max-width: 520px;
    padding: 48px 32px 40px 32px;
}
.plans-update-icon {
    font-size: 3.2em;
    margin-bottom: 18px;
}
.plans-update-title {
    font-size: 1.45em;
    font-weight: 700;
    color: #1976d2;
    margin-bottom: 10px;
    text-align: center;
}
.plans-update-desc {
    color: #444;
    font-size: 1.08em;
    text-align: center;
}
</style>
@endsection 