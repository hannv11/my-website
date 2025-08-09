@extends('layouts.app')
@section('title', $document->title)
@section('content')
<div class="doc-detail-container">
    <h1 class="doc-detail-title">{{ $document->title }}</h1>
    @if($document->description)
        <div class="doc-detail-desc">{{ $document->description }}</div>
    @endif
    <div class="doc-detail-date">Ngày đăng: {{ $document->created_at->format('d/m/Y H:i') }}</div>
    <a href="{{ route('documents.download', $document) }}" class="doc-detail-download">Tải tài liệu</a>
</div>
<style>
.doc-detail-container {
    max-width: 700px;
    margin: 40px auto;
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 2px 12px #0001;
    padding: 36px 32px 40px 32px;
    text-align: center;
}
.doc-detail-title {
    font-size: 2em;
    font-weight: 800;
    color: #1976d2;
    margin-bottom: 18px;
}
.doc-detail-desc {
    color: #444;
    font-size: 1.13em;
    margin-bottom: 18px;
}
.doc-detail-date {
    color: #888;
    font-size: 0.98em;
    margin-bottom: 22px;
}
.doc-detail-download {
    display: inline-block;
    background: #1976d2;
    color: #fff;
    font-weight: 500;
    padding: 10px 22px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 1.08em;
    margin-top: 18px;
    transition: background 0.18s;
}
.doc-detail-download:hover { background: #1256a3; }
@media (max-width: 900px) {
    .doc-detail-container { padding: 12px 2vw 18px 2vw; }
    .doc-detail-title { font-size: 1.3em; }
}
</style>
@endsection 