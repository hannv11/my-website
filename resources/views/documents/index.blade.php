@extends('layouts.app')
@section('title', 'Tài liệu - Dashboard')
@section('content')
<h1 class="doc-list-title">Tài liệu</h1>
<div class="doc-list-grid-vertical">
    <div class="doc-list-col">
        @foreach($documents->where(function($doc, $i){ return $i % 2 === 0; }) as $doc)
        <div class="doc-card">
            <a href="{{ route('documents.show', $doc) }}" class="doc-card-title">{{ $doc->title }}</a>
            @if($doc->description)
                <div class="doc-card-desc">{{ $doc->description }}</div>
            @endif
            <div class="doc-card-date">{{ $doc->created_at->format('d/m/Y H:i') }}</div>
            {{-- <div class="doc-card-actions">
                <a href="{{ route('documents.download', $doc) }}" class="doc-action-btn">Tải về</a>
            </div> --}}
        </div>
        @endforeach
    </div>
    <div class="doc-list-col">
        @foreach($documents->where(function($doc, $i){ return $i % 2 === 1; }) as $doc)
        <div class="doc-card">
            <a href="{{ route('documents.show', $doc) }}" class="doc-card-title">{{ $doc->title }}</a>
            @if($doc->description)
                <div class="doc-card-desc">{{ $doc->description }}</div>
            @endif
            <div class="doc-card-date">{{ $doc->created_at->format('d/m/Y H:i') }}</div>
            {{-- <div class="doc-card-actions">
                <a href="{{ route('documents.download', $doc) }}" class="doc-action-btn">Tải về</a>
            </div> --}}
        </div>
        @endforeach
    </div>
</div>

<style>
.doc-list-title {
    font-size: 2.6em;
    font-weight: 800;
    margin: 24px 0 32px 0;
    letter-spacing: -1px;
}
.doc-btn-create {
    display: inline-block;
    margin-bottom: 24px;
    background: #1976d2;
    color: #fff;
    font-weight: 500;
    padding: 10px 22px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 1.08em;
    transition: background 0.18s;
}
.doc-btn-create:hover { background: #1256a3; }
.doc-list-grid-vertical {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0 36px;
    margin-bottom: 40px;
}
.doc-list-col {
    display: flex;
    flex-direction: column;
    gap: 40px;
}
.doc-card {
    background: #fff;
    border-radius: 22px;
    border: 1.5px solid #e3e3e3;
    box-shadow: 0 2px 12px #0001;
    padding: 32px 28px 24px 28px;
    transition: box-shadow 0.18s, border 0.18s;
    margin-bottom: 0;
}
.doc-card:hover {
    box-shadow: 0 4px 24px #1976d211;
    border: 1.5px solid #1976d2;
}
.doc-card-title {
    text-decoration: none;
    color: #111;
    font-size: 1.35em;
    font-weight: 700;
    margin-bottom: 10px;
    display: block;
    transition: color 0.18s;
}
.doc-card-title:hover {
    color: #1976d2;
    text-decoration: underline;
}
.doc-card-desc {
    color: #444;
    font-size: 1.08em;
    margin-bottom: 12px;
}
@media (max-width: 900px) {
    .doc-list-grid-vertical { grid-template-columns: 1fr; gap: 0; }
    .doc-list-col { gap: 22px; }
    .doc-card { padding: 22px 10vw 18px 10vw; }
}
</style>
@endsection 