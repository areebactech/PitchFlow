<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PitchFlow — Terminal Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #080c14; /* Deep bluish-black */
            --bg-surface: #0f1524;
            --bg-elevated: #182035;
            --border: rgba(59, 130, 246, 0.2);
            --border-hover: rgba(59, 130, 246, 0.45);
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --accent: #3b82f6;
            --accent-hover: #1d4ed8;
            --danger: #ef4444;
            --success: #10b981;
            --font-sans: 'Inter', sans-serif;
            --font-serif: 'Syne', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            background: var(--bg-base); 
            color: var(--text-main); 
            font-family: var(--font-sans); 
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }
        
        /* Navigation */
        nav { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 20px 40px; 
            border-bottom: 1px solid var(--border); 
            background: rgba(8, 12, 20, 0.85); 
            backdrop-filter: blur(16px); 
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .brand { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            text-decoration: none; 
        }

        .brand-mark {
            width: 20px;
            height: 20px;
            background: var(--text-main);
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            position: relative;
        }
        
        .brand-text {
            font-family: var(--font-serif);
            font-size: 18px;
            color: var(--text-main);
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .user-panel {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.05em;
        }

        .user-role {
            font-size: 11px;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 2px;
        }

        /* Chat trigger button in nav */
        .chat-nav-btn {
            position: relative;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            color: var(--text-muted);
            font-size: 20px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .chat-nav-btn:hover {
            border-color: var(--accent);
            color: var(--accent);
        }
        .chat-unread-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--danger);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            border-radius: 100px;
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            display: none;
            animation: badgePop 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes badgePop {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        .logout-btn {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 8px 16px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            color: var(--text-main);
            border-color: var(--text-main);
        }

        /* Layout Grid */
        .main-container { 
            max-width: 1200px; 
            margin: 40px auto; 
            padding: 0 40px; 
            display: grid; 
            grid-template-columns: 360px 1fr; 
            gap: 60px; 
            align-items: start; 
        }
        .main-container.entrepreneur-view {
            grid-template-columns: 1fr;
            max-width: 900px;
        }

        /* Form Card */
        .card { 
            background: var(--bg-surface); 
            border: 1px solid var(--border); 
            padding: 32px; 
        }
        
        .card-header { 
            font-family: var(--font-serif); 
            font-size: 24px; 
            margin-bottom: 24px; 
            color: var(--text-main); 
            letter-spacing: 0.02em;
        }
        
        .input-group {
            margin-bottom: 20px;
        }

        .input-label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .input-control {
            width: 100%;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            color: var(--text-main);
            font-family: var(--font-sans);
            font-size: 14px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }

        .input-control:focus {
            outline: none;
            border-color: var(--accent);
        }

        textarea.input-control {
            resize: vertical;
            min-height: 120px;
        }
        
        .btn-submit { 
            width: 100%; 
            background: var(--text-main); 
            border: none; 
            padding: 14px; 
            color: var(--bg-base); 
            font-family: var(--font-sans);
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            cursor: pointer; 
            transition: 0.3s ease; 
        }
        
        .btn-submit:hover { 
            background: var(--accent); 
            color: #fff;
        }

        /* Deal Flow */
        .deal-flow-header {
            font-family: var(--font-serif); 
            font-size: 24px; 
            margin-bottom: 24px; 
            color: var(--text-main); 
            letter-spacing: 0.02em;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .deal-badge {
            font-family: var(--font-sans);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--success);
            border: 1px solid var(--success);
            padding: 4px 12px;
            border-radius: 100px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .deal-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--success);
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        
        .pitch-card { 
            background: var(--bg-surface); 
            padding: 32px; 
            margin-bottom: 20px; 
            border: 1px solid var(--border); 
            transition: all 0.3s ease; 
            position: relative;
        }

        .pitch-card::before {
            content: '';
            position: absolute;
            left: -1px; top: -1px; bottom: -1px;
            width: 2px;
            background: var(--accent);
            transform: scaleY(0);
            transition: transform 0.3s ease;
            transform-origin: top;
        }
        
        .pitch-card:hover { 
            border-color: var(--border-hover); 
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .pitch-card:hover::before {
            transform: scaleY(1);
        }
        
        .pitch-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .pitch-title {
            font-family: var(--font-serif);
            font-size: 22px;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .pitch-industry {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
        }

        .funding-amount {
            font-family: var(--font-serif);
            font-size: 24px;
            color: var(--accent);
            font-style: italic;
        }
        
        .pitch-desc {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .pitch-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid var(--border);
            padding-top: 16px;
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .empty-state {
            padding: 60px;
            text-align: center;
            border: 1px dashed var(--border);
            color: var(--text-muted);
            font-family: var(--font-serif);
            font-size: 18px;
            font-style: italic;
        }

        /* Toaster Notifications */
        .toaster-container {
            position: fixed;
            top: 30px;
            right: 30px;
            z-index: 2000;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .toast {
            background: var(--bg-elevated);
            border-left: 2px solid;
            color: var(--text-main);
            padding: 16px 24px;
            font-size: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            animation: slideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards, slideOut 0.4s 4s forwards;
            opacity: 0;
            transform: translateX(100%);
        }

        .toast.error { border-color: var(--danger); }
        .toast.success { border-color: var(--success); }
        .toast.info { border-color: var(--accent); }

        @keyframes slideIn {
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideOut {
            to { opacity: 0; transform: translateX(100%); }
        }

        @media (max-width: 900px) {
            .main-container { grid-template-columns: 1fr; gap: 40px; padding: 0 20px; }
            nav { padding: 20px; }
        }
        .ambient-grid {
            position: fixed;
            inset: 0;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 30px 30px;
            z-index: 0;
            pointer-events: none;
        }

        .grain {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
            opacity: 0.075;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }

        /* Stats Banner */
        .stats-banner {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            padding: 20px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: var(--border-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(59, 130, 246, 0.1);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 4px; height: 100%;
            background: var(--accent);
            opacity: 0.7;
        }

        .stat-value {
            font-family: var(--font-serif);
            font-size: 24px;
            color: var(--text-main);
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .stat-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            margin-top: 6px;
        }

        /* Filter Tags */
        .filter-tag {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            color: var(--text-muted);
            padding: 6px 12px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: var(--font-sans);
            border-radius: 4px;
        }

        .filter-tag:hover {
            border-color: var(--accent);
            color: var(--text-main);
        }

        .filter-tag.active {
            background: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }

        /* Watchlist star button */
        .watchlist-star-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 22px;
            line-height: 1;
            transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), color 0.2s ease;
            color: var(--text-muted);
            display: flex;
            align-items: center;
        }
        .watchlist-star-btn.starred { color: var(--accent); }
        .watchlist-star-btn:hover { transform: scale(1.25); }
        .watchlist-star-btn.spinning { animation: starSpin 0.4s ease; }
        @keyframes starSpin {
            0%   { transform: scale(1) rotate(0deg); }
            50%  { transform: scale(1.4) rotate(180deg); }
            100% { transform: scale(1) rotate(360deg); }
        }

        /* ─── CHAT DRAWER ─────────────────────────────────────── */
        .chat-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 899;
            opacity: 0; pointer-events: none;
            transition: opacity 0.3s ease;
        }
        .chat-overlay.open { opacity: 1; pointer-events: all; }

        .chat-drawer {
            position: fixed;
            top: 0; right: -460px;
            width: 440px;
            height: 100vh;
            background: var(--bg-surface);
            border-left: 1px solid var(--border);
            z-index: 900;
            display: flex;
            flex-direction: column;
            box-shadow: -10px 0 40px rgba(0,0,0,0.6);
            transition: right 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .chat-drawer.open { right: 0; }

        .chat-drawer-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--bg-elevated);
            flex-shrink: 0;
        }
        .chat-drawer-title {
            font-family: var(--font-serif);
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .chat-close-btn {
            background: none; border: none; color: var(--text-muted);
            font-size: 24px; cursor: pointer; transition: color 0.2s;
            line-height: 1;
        }
        .chat-close-btn:hover { color: var(--text-main); }

        /* Conversations list pane */
        .chat-convos-list {
            flex: 1; overflow-y: auto; padding: 12px;
        }
        .convo-item {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 12px; border-radius: 6px;
            cursor: pointer; transition: background 0.2s ease;
            position: relative;
        }
        .convo-item:hover { background: var(--bg-elevated); }
        .convo-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #7c3aed);
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: #fff;
            flex-shrink: 0;
        }
        .convo-info { flex: 1; overflow: hidden; }
        .convo-name { font-size: 13px; font-weight: 600; }
        .convo-pitch { font-size: 11px; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px; }
        .convo-badge {
            background: var(--danger); color: #fff; font-size: 10px;
            font-weight: 700; border-radius: 100px; min-width: 18px;
            height: 18px; display: flex; align-items: center; justify-content: center;
            padding: 0 4px; flex-shrink: 0;
        }
        .convo-empty { padding: 40px; text-align: center; color: var(--text-muted); font-style: italic; font-size: 13px; }

        /* Chat message pane */
        .chat-msg-pane {
            display: none; flex-direction: column; height: 100%;
        }
        .chat-msg-pane.active { display: flex; }
        .chat-msg-header {
            padding: 16px 20px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; gap: 10px;
            background: var(--bg-elevated); flex-shrink: 0;
        }
        .chat-back-btn {
            background: none; border: none; color: var(--text-muted);
            font-size: 20px; cursor: pointer; line-height: 1;
            transition: color 0.2s;
        }
        .chat-back-btn:hover { color: var(--text-main); }
        .chat-online-dot {
            width: 8px; height: 8px; background: var(--success);
            border-radius: 50%; box-shadow: 0 0 8px var(--success);
        }
        .chat-body {
            flex: 1; padding: 20px; overflow-y: auto;
            display: flex; flex-direction: column; gap: 12px;
        }
        .chat-bubble {
            max-width: 82%; padding: 10px 14px; border-radius: 10px;
            font-size: 13px; line-height: 1.6;
        }
        .chat-bubble.them {
            background: var(--bg-elevated); border: 1px solid var(--border);
            align-self: flex-start; border-bottom-left-radius: 2px;
        }
        .chat-bubble.me {
            background: var(--accent); color: #fff;
            align-self: flex-end; border-bottom-right-radius: 2px;
        }
        .chat-bubble.typing {
            background: var(--bg-elevated); color: var(--text-muted);
            font-style: italic; border: 1px solid var(--border);
            align-self: flex-start;
        }
        .chat-footer {
            padding: 16px 20px; border-top: 1px solid var(--border);
            background: var(--bg-elevated); flex-shrink: 0;
        }
        .chat-input-row {
            display: flex; gap: 10px;
        }
        .chat-input {
            flex: 1; background: var(--bg-surface);
            border: 1px solid var(--border); border-radius: 6px;
            padding: 10px 14px; font-size: 13px;
            color: var(--text-main); font-family: var(--font-sans);
            transition: border-color 0.2s;
        }
        .chat-input:focus { outline: none; border-color: var(--accent); }
        .chat-send-btn {
            background: var(--accent); color: #fff; border: none;
            border-radius: 6px; padding: 10px 16px; font-size: 13px;
            font-weight: 600; cursor: pointer; transition: background 0.2s;
        }
        .chat-send-btn:hover { background: var(--accent-hover); }

        /* Watchlist sidebar item */
        .watchlist-item {
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            transition: opacity 0.3s ease;
        }
        .watchlist-remove-btn {
            background: none; border: none;
            color: var(--danger); cursor: pointer;
            font-size: 18px; transition: transform 0.2s ease;
        }
        .watchlist-remove-btn:hover { transform: scale(1.2); }
    </style>
</head>
<body>

<div class="ambient-grid"></div>
<div class="grain"></div>

<nav>
    <a href="/" class="brand">
        <div class="brand-mark"></div>
        <span class="brand-text">PitchFlow</span>
    </a>
    <div class="user-panel">
        <div class="user-info">
            <div class="user-name">{{ session('user_name') }}</div>
            <div class="user-role">{{ session('user_role') }}</div>
        </div>
        {{-- Chat trigger button (all users) --}}
        <button class="chat-nav-btn" id="chatNavBtn" title="Messages" onclick="openChatDrawer()">
            💬
            <span class="chat-unread-badge" id="chatUnreadBadge">0</span>
        </button>
        <a href="/logout" class="logout-btn">Disconnect</a>
    </div>
</nav>

<div class="toaster-container" id="toaster">
    @if(session('error'))
        <div class="toast error">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="toast success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        @foreach($errors->all() as $error)
            <div class="toast error">{{ $error }}</div>
        @endforeach
    @endif
</div>

<div class="main-container @if(session('user_role') === 'entrepreneur') entrepreneur-view @endif">
    @if(session('user_role') !== 'entrepreneur')
    {{-- Sidebar Panel --}}
    <div>
        <div class="card" style="border-top: 2px solid var(--accent);">
            <h3 class="card-header">Investor Clearance</h3>
            <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6;">
                Authentication verified. You have full institutional clearance to view and analyze proprietary deal flow data. Act according to SEC regulations and internal mandates.
            </p>
            <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border);">
                <div class="input-label">Total Active Deals</div>
                <div style="font-family: var(--font-serif); font-size: 32px; color: var(--text-main);">{{ $activeMemorandums }}</div>
            </div>
        </div>

        <div class="card" style="border-top: 2px solid var(--accent); margin-top: 24px;">
            <h3 class="card-header" style="font-size: 16px;">Saved Watchlist</h3>
            <div id="watchlist-sidebar">
                @php
                    $savedPitches = $pitches->filter(fn($p) => in_array($p->id, $watchlist_ids ?? []));
                @endphp
                @forelse($savedPitches as $saved)
                    <div class="watchlist-item" id="wl-item-{{ $saved->id }}">
                        <div>
                            <a href="{{ route('pitch.show', $saved->id) }}" style="color: var(--text-main); font-weight: 500; text-decoration: none; font-size: 14px;">{{ $saved->title }}</a>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $saved->industry }}</div>
                        </div>
                        <button class="watchlist-remove-btn" onclick="toggleWatchlist({{ $saved->id }}, this)" title="Remove">★</button>
                    </div>
                @empty
                    <p style="font-size: 13px; color: var(--text-muted); font-style: italic;" id="wl-empty-msg">No bookmarked deals.</p>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    {{-- Main Deal Flow --}}
    <div>
        <!-- Stats Banner — Real Numbers -->
        <div class="stats-banner">
            <div class="stat-card">
                <div class="stat-value" id="stat-capital">
                    @php
                        $capital = $totalCapital ?? 0;
                        if ($capital >= 1000000) echo '$' . number_format($capital / 1000000, 1) . 'M';
                        elseif ($capital >= 1000) echo '$' . number_format($capital / 1000, 0) . 'K';
                        else echo '$' . number_format($capital, 0);
                    @endphp
                </div>
                <div class="stat-label">Total Capital Requested</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $activeInvestors ?? 0 }}</div>
                <div class="stat-label">Active Investors</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $activeEntrepreneurs ?? 0 }}</div>
                <div class="stat-label">Entrepreneurs</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $activeMemorandums ?? 0 }}</div>
                <div class="stat-label">Active Memorandums</div>
            </div>
        </div>

        <div class="deal-flow-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--border); padding-bottom: 12px; margin-bottom: 20px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="font-family: var(--font-serif); font-size: 20px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-main);">Terminal Deal Flow</span>
                <span class="deal-badge" style="margin-left: 0;">Live Feed</span>
            </div>
            @if(session('user_role') === 'entrepreneur')
                <a href="{{ route('pitch.create') }}" style="background: var(--accent); color: #ffffff; text-decoration: none; padding: 10px 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; border-radius: 4px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);" onmouseover="this.style.background='var(--accent-hover)'" onmouseout="this.style.background='var(--accent)'">
                    + Add New Pitch
                </a>
            @endif
        </div>

        <!-- Search and Filters -->
        <div class="search-filter-section" style="margin-bottom: 24px; display: flex; flex-direction: column; gap: 16px;">
            <div style="position: relative; width: 100%;">
                <input type="text" id="search-input" class="input-control" placeholder="Search pitches by title, industry, operator..." style="background: var(--bg-surface); padding-left: 40px; border-radius: 6px; font-size: 14px;">
                <span style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; font-size: 14px;">🔍</span>
            </div>
            
            <div class="filter-tags" style="display: flex; gap: 8px; flex-wrap: wrap;">
                <button class="filter-tag active" data-category="all">All Sectors</button>
                <button class="filter-tag" data-category="ai">AI / SaaS</button>
                <button class="filter-tag" data-category="fintech">Fintech</button>
                <button class="filter-tag" data-category="biotech">Biotech</button>
                <button class="filter-tag" data-category="energy">Clean Energy</button>
                <button class="filter-tag" data-category="estate">Real Estate</button>
            </div>
        </div>
        
        @forelse($pitches as $pitch)
            <div class="pitch-card" data-id="{{ $pitch->id }}">
                <div class="pitch-header">
                    <div>
                        <h4 class="pitch-title">{{ $pitch->title }}</h4>
                        <div class="pitch-industry">{{ $pitch->industry }}</div>
                    </div>
                    <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
                        <div class="funding-amount">${{ number_format($pitch->funding_required ?? 0) }}</div>
                        @if(session('user_role') === 'investor')
                            <button
                                class="watchlist-star-btn {{ in_array($pitch->id, $watchlist_ids ?? []) ? 'starred' : '' }}"
                                data-pitch-id="{{ $pitch->id }}"
                                title="{{ in_array($pitch->id, $watchlist_ids ?? []) ? 'Remove from Watchlist' : 'Add to Watchlist' }}"
                                onclick="toggleWatchlist({{ $pitch->id }}, this)"
                            >
                                {{ in_array($pitch->id, $watchlist_ids ?? []) ? '★' : '☆' }}
                            </button>
                        @endif
                    </div>
                </div>
                
                <p class="pitch-desc">{{ \Illuminate\Support\Str::limit($pitch->description, 180) }}</p>
                
                <div class="pitch-meta">
                    <div style="display:flex; flex-direction:column; gap:4px;">
                        <span>Operator: {{ $pitch->user_name ?? 'Confidential' }}</span>
                        <span style="font-size:11px; opacity:0.6;">{{ \Carbon\Carbon::parse($pitch->created_at)->diffForHumans() }}</span>
                    </div>
                    <a href="{{ route('pitch.show', $pitch->id) }}" style="color: var(--accent); text-decoration: none; font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; border: 1px solid rgba(59,130,246,0.3); padding: 7px 16px; transition: all 0.2s ease;" onmouseover="this.style.background='rgba(59,130,246,0.1)'" onmouseout="this.style.background='transparent'">View Details &rarr;</a>
                </div>
            </div>
        @empty
            <div class="empty-state">
                No active allocations present in the pipeline.
            </div>
        @endforelse
    </div>
</div>

{{-- ── CHAT DRAWER ────────────────────────────────────────────── --}}
<div class="chat-overlay" id="chatOverlay" onclick="closeChatDrawer()"></div>
<div class="chat-drawer" id="chatDrawer">

    {{-- Conversations List Pane --}}
    <div id="convosPane" style="display:flex; flex-direction:column; height:100%;">
        <div class="chat-drawer-header">
            <span class="chat-drawer-title">💬 Messages</span>
            <button class="chat-close-btn" onclick="closeChatDrawer()">&times;</button>
        </div>
        <div class="chat-convos-list" id="convosList">
            <div class="convo-empty" id="convosEmpty">Loading conversations…</div>
        </div>
    </div>

    {{-- Message Pane (hidden until a conversation is selected) --}}
    <div class="chat-msg-pane" id="msgPane">
        <div class="chat-msg-header">
            <button class="chat-back-btn" onclick="showConvosPane()">&#8592;</button>
            <div class="chat-online-dot"></div>
            <div>
                <div id="msgPaneName" style="font-size:13px; font-weight:600;"></div>
                <div id="msgPanePitch" style="font-size:10px; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.06em;"></div>
            </div>
        </div>
        <div class="chat-body" id="chatMessages"></div>
        <div class="chat-footer">
            <div class="chat-input-row">
                <input type="text" class="chat-input" id="chatInput" placeholder="Type a message…" onkeydown="if(event.key==='Enter') sendChatMessage()">
                <button class="chat-send-btn" onclick="sendChatMessage()">Send</button>
            </div>
        </div>
    </div>
</div>

<script>
    // ── Helpers ──────────────────────────────────────────────────
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;

    function showToast(type, message) {
        const toaster = document.getElementById('toaster');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        toaster.appendChild(toast);
        setTimeout(() => { if(toast.parentNode) toast.parentNode.removeChild(toast); }, 4500);
    }

    // ── AJAX Watchlist Toggle ────────────────────────────────────
    function toggleWatchlist(pitchId, btn) {
        btn.classList.add('spinning');
        btn.disabled = true;

        fetch(`/pitch/${pitchId}/watchlist`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            const isStarred = data.status === 'added';

            // Update ALL stars for this pitch on the page
            document.querySelectorAll(`[data-pitch-id="${pitchId}"]`).forEach(b => {
                b.classList.toggle('starred', isStarred);
                b.textContent = isStarred ? '★' : '☆';
                b.title = isStarred ? 'Remove from Watchlist' : 'Add to Watchlist';
            });

            // Refresh the sidebar watchlist
            refreshWatchlistSidebar(data.watchlist);

            showToast('success', data.message);
        })
        .catch(() => showToast('error', 'Something went wrong. Try again.'))
        .finally(() => {
            btn.classList.remove('spinning');
            btn.disabled = false;
        });
    }

    function refreshWatchlistSidebar(watchlist) {
        const container = document.getElementById('watchlist-sidebar');
        if (!container) return;

        if (!watchlist || watchlist.length === 0) {
            container.innerHTML = '<p style="font-size:13px;color:var(--text-muted);font-style:italic;" id="wl-empty-msg">No bookmarked deals.</p>';
            return;
        }

        container.innerHTML = watchlist.map(p => `
            <div class="watchlist-item" id="wl-item-${p.id}">
                <div>
                    <a href="/pitch/${p.id}" style="color:var(--text-main);font-weight:500;text-decoration:none;font-size:14px;">${p.title}</a>
                    <div style="font-size:11px;color:var(--text-muted);">${p.industry}</div>
                </div>
                <button class="watchlist-remove-btn" onclick="toggleWatchlist(${p.id},this)" title="Remove">★</button>
            </div>
        `).join('');
    }

    // ── Search and Sector Filters ────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search-input');
        const filterTags = document.querySelectorAll('.filter-tag');
        const pitchCards = document.querySelectorAll('.pitch-card');

        let activeCategory = 'all';
        let searchQuery = '';

        function filterPitches() {
            pitchCards.forEach(card => {
                const title = card.querySelector('.pitch-title').textContent.toLowerCase();
                const industry = card.querySelector('.pitch-industry').textContent.toLowerCase();
                const desc = card.querySelector('.pitch-desc').textContent.toLowerCase();
                const operator = card.textContent.toLowerCase();

                const matchesSearch = title.includes(searchQuery) || 
                                      industry.includes(searchQuery) || 
                                      desc.includes(searchQuery) ||
                                      operator.includes(searchQuery);

                let matchesCategory = true;
                if (activeCategory !== 'all') {
                    const indText = industry.toLowerCase();
                    if (activeCategory === 'ai') {
                        matchesCategory = indText.includes('ai') || indText.includes('saas') || indText.includes('software') || indText.includes('tech');
                    } else if (activeCategory === 'fintech') {
                        matchesCategory = indText.includes('fintech') || indText.includes('finance') || indText.includes('pay');
                    } else if (activeCategory === 'biotech') {
                        matchesCategory = indText.includes('biotech') || indText.includes('health') || indText.includes('med');
                    } else if (activeCategory === 'energy') {
                        matchesCategory = indText.includes('energy') || indText.includes('solar') || indText.includes('wind') || indText.includes('clean');
                    } else if (activeCategory === 'estate') {
                        matchesCategory = indText.includes('estate') || indText.includes('property') || indText.includes('real');
                    } else {
                        matchesCategory = indText.includes(activeCategory);
                    }
                }

                if (matchesSearch && matchesCategory) {
                    card.style.display = 'block';
                    card.style.opacity = '0';
                    setTimeout(() => {
                        card.style.transition = 'opacity 0.3s ease';
                        card.style.opacity = '1';
                    }, 50);
                } else {
                    card.style.display = 'none';
                }
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                searchQuery = e.target.value.toLowerCase().trim();
                filterPitches();
            });
        }

        filterTags.forEach(tag => {
            tag.addEventListener('click', function() {
                filterTags.forEach(t => t.classList.remove('active'));
                tag.classList.add('active');
                activeCategory = tag.getAttribute('data-category');
                filterPitches();
            });
        });
    });

    // ── Chat Drawer Logic ────────────────────────────────────────
    let activePitchId = null;
    let activeOtherUserId = null;
    let chatPollInterval = null;
    let lastMsgId = 0;

    function openChatDrawer() {
        document.getElementById('chatDrawer').classList.add('open');
        document.getElementById('chatOverlay').classList.add('open');
        loadConversations();
    }

    function closeChatDrawer() {
        document.getElementById('chatDrawer').classList.remove('open');
        document.getElementById('chatOverlay').classList.remove('open');
        stopChatPolling();
    }

    function showConvosPane() {
        document.getElementById('convosPane').style.display = 'flex';
        document.getElementById('msgPane').classList.remove('active');
        stopChatPolling();
        activePitchId = null;
        activeOtherUserId = null;
        lastMsgId = 0;
        loadConversations();
    }

    function loadConversations() {
        fetch('/chat/conversations', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(convos => {
            const list = document.getElementById('convosList');
            if (!Array.isArray(convos) || convos.length === 0) {
                list.innerHTML = '<div class="convo-empty">No conversations yet.<br>Start by opening a pitch memorandum and sending a message.</div>';
                return;
            }
            list.innerHTML = convos.map(c => `
                <div class="convo-item" onclick="openConversation(${c.pitch_id}, ${c.other_user_id}, '${escapeHtml(c.other_user_name)}', '${escapeHtml(c.pitch_title)}')">
                    <div class="convo-avatar">${c.other_user_name.charAt(0).toUpperCase()}</div>
                    <div class="convo-info">
                        <div class="convo-name">${escapeHtml(c.other_user_name)} <span style="font-size:10px;color:var(--text-muted);font-weight:400;">${c.other_user_role}</span></div>
                        <div class="convo-pitch">Re: ${escapeHtml(c.pitch_title)}</div>
                    </div>
                    ${c.unread_count > 0 ? `<div class="convo-badge">${c.unread_count}</div>` : ''}
                </div>
            `).join('');
        })
        .catch(() => {});
    }

    function openConversation(pitchId, otherUserId, otherName, pitchTitle) {
        activePitchId = pitchId;
        activeOtherUserId = otherUserId;
        lastMsgId = 0;

        document.getElementById('convosPane').style.display = 'none';
        document.getElementById('msgPane').classList.add('active');
        document.getElementById('msgPaneName').textContent = otherName;
        document.getElementById('msgPanePitch').textContent = 'Re: ' + pitchTitle;
        document.getElementById('chatMessages').innerHTML = '';

        fetchMessages();
        startChatPolling();
    }

    function fetchMessages() {
        if (!activePitchId || !activeOtherUserId) return;
        fetch(`/chat/messages/${activePitchId}/${activeOtherUserId}`, { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(msgs => {
            if (!Array.isArray(msgs)) return;
            const container = document.getElementById('chatMessages');
            container.innerHTML = '';
            lastMsgId = 0;
            msgs.forEach(msg => {
                appendChatBubble(msg.message, msg.is_mine, msg.id);
                if (msg.id > lastMsgId) lastMsgId = msg.id;
            });
            container.scrollTop = container.scrollHeight;
            updateBadgeFromServer();
        })
        .catch(() => {});
    }

    function pollMessages() {
        if (!activePitchId || !activeOtherUserId) return;
        fetch(`/chat/messages/${activePitchId}/${activeOtherUserId}`, { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(msgs => {
            if (!Array.isArray(msgs)) return;
            const newMsgs = msgs.filter(m => m.id > lastMsgId);
            newMsgs.forEach(msg => {
                appendChatBubble(msg.message, msg.is_mine, msg.id);
                if (msg.id > lastMsgId) lastMsgId = msg.id;
            });
            if (newMsgs.length > 0) {
                document.getElementById('chatMessages').scrollTop = document.getElementById('chatMessages').scrollHeight;
            }
            updateBadgeFromServer();
        })
        .catch(() => {});
    }

    function appendChatBubble(text, isMine, id) {
        const container = document.getElementById('chatMessages');
        const bubble = document.createElement('div');
        bubble.className = `chat-bubble ${isMine ? 'me' : 'them'}`;
        bubble.dataset.msgId = id;
        bubble.textContent = text;
        container.appendChild(bubble);
    }

    function sendChatMessage() {
        const input = document.getElementById('chatInput');
        const text = input.value.trim();
        if (!text || !activePitchId || !activeOtherUserId) return;
        input.value = '';

        fetch('/chat/send', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ pitch_id: activePitchId, receiver_id: activeOtherUserId, message: text })
        })
        .then(r => r.json())
        .then(msg => {
            if (msg.id) {
                appendChatBubble(msg.message, true, msg.id);
                if (msg.id > lastMsgId) lastMsgId = msg.id;
                document.getElementById('chatMessages').scrollTop = document.getElementById('chatMessages').scrollHeight;
            }
        })
        .catch(() => showToast('error', 'Message failed to send.'));
    }

    function startChatPolling() {
        stopChatPolling();
        chatPollInterval = setInterval(pollMessages, 2500);
    }

    function stopChatPolling() {
        if (chatPollInterval) { clearInterval(chatPollInterval); chatPollInterval = null; }
    }

    // ── Unread Badge (polls every 5s) ────────────────────────────
    function updateBadgeFromServer() {
        fetch('/chat/unread-count', { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => {
            const badge = document.getElementById('chatUnreadBadge');
            if (data.count > 0) {
                badge.textContent = data.count;
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        })
        .catch(() => {});
    }

    // Poll unread count every 5 seconds
    setInterval(updateBadgeFromServer, 5000);
    updateBadgeFromServer(); // immediately on load

    function escapeHtml(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
</script>

</body>
</html>