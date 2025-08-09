<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { margin: 0; font-family: 'Segoe UI', Arial, sans-serif; background: #f6f8fa; color: #222; }
        /* Header, sidebar, rightbar, main-content, ... (copy toàn bộ CSS từ home.blade.php) */
        .macos-header { background: #fff; border-radius: 0 0 18px 18px; box-shadow: 0 2px 12px #0001; display: flex; align-items: center; justify-content: space-between; padding: 0 32px; height: 85px; position: sticky; top: 0; z-index: 10; }
        .macos-header-left { display: flex; align-items: center; gap: 14px; }
        .macos-logo { display: flex; align-items: center; justify-content: center; background: #e3f2fd; border-radius: 8px; width: 38px; height: 38px; box-shadow: 0 1px 4px #1976d211; }
        .macos-title { font-size: 1.18em; font-weight: 600; color: #000000; letter-spacing: 0.5px; }
        .macos-header-right { display: flex; align-items: center; gap: 18px; }
        .macos-search { background: #f6f8fa; border: 1px solid #e0e0e0; border-radius: 8px; padding: 7px 16px; font-size: 1em; min-width: 220px; outline: none; transition: border 0.18s; box-shadow: 0 1px 4px #0001; }
        .macos-search:focus { border: 1.5px solid #1976d2; }
        .gh-container { display: flex; min-height: calc(100vh - 56px); }
        .macos-sidebar { width: 220px; background: #f9fafb; border-right: 1px solid #ececec; box-shadow: 2px 0 12px #0001; border-radius: 18px 0 0 18px; display: flex; flex-direction: column; align-items: center; padding: 32px 0; min-height: 80vh; }
        .macos-menu { display: flex; flex-direction: column; gap: 18px; width: 100%; align-items: center; }
        .macos-menu-item { display: flex; align-items: center; gap: 14px; font-size: 1.08em; color: #222; text-decoration: none; padding: 10px 28px 10px 18px; border-radius: 12px; transition: background 0.18s, color 0.18s, box-shadow 0.18s; font-weight: 500; width: 170px; box-sizing: border-box; }
        .macos-menu-item:hover { background: #e8f0fe; color: #1976d2; box-shadow: 0 2px 8px #1976d211; }
        .macos-menu-item.active { background: #e3f2fd; color: #1976d2; box-shadow: 0 2px 8px #1976d233; }
        .macos-icon { display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; font-size: 1.25em; color: #fff; box-shadow: 0 1px 4px #0001; }
        .gh-main-content { flex: 1; padding: 32px 36px 32px 36px; background: #f6f8fa; }
        .gh-rightbar { width: 320px; background: #fff; border-left: 1px solid #e1e4e8; padding: 24px 18px; font-size: 0.98em; }
        .gh-rightbar-title { font-size: 1.08em; font-weight: bold; margin-bottom: 12px; color: #24292f; }
        .gh-timeline { margin-left: 8px; padding-left: 18px; }
        .gh-timeline-item { margin-bottom: 18px; position: relative; }
        .gh-timeline-dot { width: 10px; height: 10px; background: #34c759; border-radius: 50%; position: absolute; left: -19px; top: 3px; box-shadow: 0 1px 4px #34c75922; }
        .gh-timeline-time { color: #888; font-size: 0.95em; margin-bottom: 2px; }
        .gh-timeline-content { color: #222; font-size: 1.04em; font-weight: 400; line-height: 1.5; }
        .gh-timeline-content b { font-weight: 600; color: #222; }
        @media (max-width: 900px) { .macos-sidebar { display: none; } .gh-main-content { padding: 18px 4vw; } }
        @media (max-width: 700px) { .macos-header { padding: 0 10px; height: 54px; } .macos-title { font-size: 1em; } .macos-logo { width: 30px; height: 30px; } .macos-search { min-width: 120px; font-size: 0.95em; } }
    </style>
    @yield('head')
</head>
<body>
    <header class="gh-header macos-header">
        <div class="macos-header-left">
            <span class="macos-logo">
                <img src="/images/logo.png" alt="Logo" style="width:100%; height:100%; border-radius:8px; object-fit:cover; display:block; box-shadow:0 1px 4px #1976d211;">
            </span>
            <span class="macos-title">Nguyễn Văn Hân</span>
        </div>
        <div class="macos-header-right">
            <input class="macos-search" type="text" placeholder="Tìm kiếm...">
        </div>
    </header>
    <div class="gh-container">
        <aside class="gh-sidebar macos-sidebar">
            <nav class="macos-menu">
                <a class="macos-menu-item {{ request()->is('home*') ? 'active' : '' }}" href="/home">
                    <span class="macos-icon" style="background:#e5e7eb; color:#222;">🏠</span> Trang chủ
                </a>
                <a class="macos-menu-item {{ request()->is('blog*') ? 'active' : '' }}" href="/blog">
                    <span class="macos-icon" style="background:#e5e7eb; color:#222;">📝</span> Blog
                </a>
                <a class="macos-menu-item {{ request()->is('documents*') ? 'active' : '' }}" href="/documents">
                    <span class="macos-icon" style="background:#e5e7eb; color:#222;">📄</span> Tài liệu
                </a>
                <a class="macos-menu-item {{ request()->is('projects*') ? 'active' : '' }}" href="/projects">
                    <span class="macos-icon" style="background:#e5e7eb; color:#222;">📁</span> Dự án
                </a>
                <a class="macos-menu-item {{ request()->is('plans*') ? 'active' : '' }}" href="/plans">
                    <span class="macos-icon" style="background:#e5e7eb; color:#222;">🎯</span> Dự định
                </a>
                <a class="macos-menu-item {{ request()->is('calendar*') ? 'active' : '' }}" href="/calendar">
                    <span class="macos-icon" style="background:#e5e7eb; color:#222;">📅</span> Lịch của tôi
                </a>
                <a class="macos-menu-item {{ request()->is('contact*') ? 'active' : '' }}" href="/contact">
                    <span class="macos-icon" style="background:#e5e7eb; color:#222;">✉️</span> Liên hệ
                </a>
            </nav>
        </aside>
        <main class="gh-main-content">
            @yield('content')
        </main>
        <aside class="gh-rightbar">
            <x-latest-changes />
        </aside>
    </div>
</body>
</html> 