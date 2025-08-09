@extends('layouts.app')
@section('title', $blog->title)
@section('content')
<div class="blog-detail-container">
    <h1 class="blog-detail-title">{{ $blog->title }}</h1>
    <div class="blog-detail-meta">
        <img class="blog-detail-avatar" src="{{ $blog->image ?? 'https://randomuser.me/api/portraits/men/32.jpg' }}" alt="{{ $blog->author }}">
        <div>
            <div class="blog-detail-author">By {{ $blog->author }}</div>
            <div class="blog-detail-date">{{ $blog->created_at->format('d/m/Y H:i') }}</div>
        </div>
    </div>
    <div class="blog-detail-content">{!! nl2br(e($blog->content)) !!}</div>
</div>
<style>
.blog-detail-container {
    max-width: 800px;
    margin: 40px auto;
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 2px 12px #0001;
    padding: 36px 32px 40px 32px;
}
.blog-detail-title {
    font-size: 2em;
    font-weight: 800;
    color: #1976d2;
    margin-bottom: 18px;
}
.blog-detail-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 18px;
}
.blog-detail-avatar {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 1px 4px #0001;
    border: 1.5px solid #e3e3e3;
}
.blog-detail-author {
    font-weight: 500;
    color: #222;
}
.blog-detail-date {
    color: #888;
    font-size: 0.98em;
}
.blog-detail-content {
    color: #222;
    font-size: 1.13em;
    line-height: 1.7;
    margin-top: 18px;
    word-break: break-word;
}
@media (max-width: 900px) {
    .blog-detail-container { padding: 12px 2vw 18px 2vw; }
    .blog-detail-title { font-size: 1.3em; }
    .blog-detail-avatar { width: 36px; height: 36px; }
}
</style>
@endsection 