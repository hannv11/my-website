@extends('layouts.app')
@section('title', 'Dự án - Dashboard')
@section('content')
    <h1 class="project-list-title">Dự án</h1>
    <div class="project-list">
        @foreach($projects as $project)
        <div class="project-card">
            <div class="project-header">
                <div>
                    <a href="#" class="project-title">{{ $project['title'] }}</a>
                    <div class="project-meta">{{ $project['description'] }}</div>
                </div>
                {{-- <div class="project-actions">
                    <button class="project-share">
                        <svg width="18" height="18" fill="none" stroke="#222" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M16 8l-8 8M8 8h8v8"/></svg>
                        Share
                    </button>
                </div> --}}
            </div>
            <div class="project-footer">
                <span class="project-date">{{ $project['created_at'] }}</span>
                <a href="#" class="project-apply">See Details</a>
            </div>
        </div>
        @endforeach
    </div>
    <style>
        .project-list-title {
            font-size: 2.6em;
            font-weight: 800;
            margin: 24px 0 32px 0;
            letter-spacing: -1px;
        }
        .project-list { display: flex; flex-direction: column; gap: 18px; }
        .project-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px #0001;
            border: 1.5px solid #e0e0e0;
            padding: 18px 22px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .project-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .project-title {
            font-size: 1.18em;
            font-weight: bold;
            color: #222;
            text-decoration: underline;
        }
        .project-meta {
            color: #444;
            font-size: 0.98em;
            margin-top: 6px;
        }
        .project-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .project-share {
            background: none;
            border: none;
            color: #222;
            font-size: 0.98em;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 3px;
            padding: 2px 8px;
            border-radius: 6px;
            transition: background 0.15s;
        }
        .project-share:hover {
            background: #f3f4f6;
        }
        .project-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px;
        }
        .project-date {
            color: #888;
            font-size: 0.97em;
        }
        .project-apply {
            background: #111;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 1em;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.15s;
        }
        .project-apply:hover {
            background: #333;
        }
    </style>
@endsection 