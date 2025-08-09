@extends('layouts.app')
@section('content')
<h2>Đăng tải tài liệu</h2>
<form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Tiêu đề:</label>
    <input type="text" name="title" required>
    <br>
    <label>Chọn file:</label>
    <input type="file" name="file" required>
    <br>
    <button type="submit">Tải lên</button>
</form>
@endsection 