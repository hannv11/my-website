@extends('layouts.app')
@section('title', 'Blog - Nguyễn Văn Hân')
@section('content')

<h1 class="blog-list-title">Blog</h1>
<div class="blog-list-grid">
    @foreach($blogs as $blog)
    <div class="blog-card">
        <a href="{{ route('blog.show', $blog->id) }}" class="blog-card-title">{{ $blog->title }}</a>
        <div class="blog-card-desc">{{ $blog->description ?? Str::limit(strip_tags($blog->content), 120) }}</div>
        <div class="blog-card-meta">
            <img class="blog-card-avatar" src="{{ $blog->image ?? 'https://randomuser.me/api/portraits/men/32.jpg' }}" alt="{{ $blog->author }}">
            <div>
                <div class="blog-card-author">By {{ $blog->author }}</div>
                <div class="blog-card-read">{{ $blog->created_at->diffForHumans() }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<style>
.blog-list-title {
    font-size: 2.6em;
    font-weight: 800;
    margin: 24px 0 32px 0;
    letter-spacing: -1px;
}
.blog-list-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(370px, 1fr));
    gap: 32px 28px;
    margin-bottom: 40px;
}
.blog-card {
    background: #fff;
    border-radius: 22px;
    border: 1.5px solid #e3e3e3;
    box-shadow: 0 2px 12px #0001;
    padding: 32px 28px 24px 28px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 210px;
    transition: box-shadow 0.18s, border 0.18s;
}
.blog-card:hover {
    box-shadow: 0 4px 24px #1976d211;
    border: 1.5px solid #1976d2;
}
.blog-card-title {
    text-decoration: none;
    color: #111;
    font-size: 1.55em;
    font-weight: 700;
    margin-bottom: 10px;
    display: block;
    transition: color 0.18s;
}
.blog-card-title:hover {
    color: #1976d2;
    text-decoration: underline;
}
.blog-card-desc {
    color: #444;
    font-size: 1.13em;
    margin-bottom: 22px;
}
.blog-card-meta {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: auto;
}
.blog-card-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 1px 4px #0001;
    border: 1.5px solid #e3e3e3;
}
.blog-card-author {
    font-weight: 500;
    color: #222;
}
.blog-card-read {
    color: #888;
    font-size: 0.98em;
}
@media (max-width: 900px) {
    .blog-list-grid { grid-template-columns: 1fr; gap: 22px; }
    .blog-card { padding: 22px 10vw 18px 10vw; }
    .blog-list-title { font-size: 2em; }
}
</style>
@endsection 