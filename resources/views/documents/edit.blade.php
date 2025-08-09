@extends('layouts.app')
@section('content')
<h2>Chỉnh sửa tài liệu</h2>
<form action="{{ route('documents.update', $document) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label>Tiêu đề:</label>
    <input type="text" name="title" value="{{ $document->title }}" required>
    <br>
    <label>Chọn file mới (nếu muốn thay):</label>
    <input type="file" name="file">
    <br>
    <button type="submit">Cập nhật</button>
</form>
@endsection 