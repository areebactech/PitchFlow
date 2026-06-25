<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PitchFlow — Deploy Capital Request</title>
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

        .ambient-grid {
            position: fixed; inset: 0;
            background-image: 
                linear-gradient(to right, rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 30px 30px;
            z-index: 0; pointer-events: none;
        }

        /* Subtle static paper grain texture overlay */
        .grain {
            position: fixed; inset: 0; width: 100%; height: 100%;
            z-index: 1; pointer-events: none; opacity: 0.075;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }
        
        nav { 
            display: flex; align-items: center; justify-content: space-between; 
            padding: 20px 40px; border-bottom: 1px solid var(--border); 
            background: rgba(8, 12, 20, 0.85); backdrop-filter: blur(16px); 
            position: sticky; top: 0; z-index: 100;
        }
        
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }

        .brand-mark {
            width: 20px; height: 20px; background: var(--text-main);
            clip-path: polygon(50% 0%,100% 25%,100% 75%,50% 100%,0% 75%,0% 25%);
        }
        
        .brand-text {
            font-family: var(--font-serif); font-size: 18px; color: var(--text-main);
            letter-spacing: 0.1em; text-transform: uppercase;
        }

        .nav-right { display: flex; align-items: center; gap: 16px; }

        .btn-back {
            color: var(--text-muted); text-decoration: none; font-size: 12px;
            text-transform: uppercase; letter-spacing: 0.1em; padding: 8px 16px;
            border: 1px solid var(--border); transition: all 0.3s ease;
        }
        .btn-back:hover { color: var(--text-main); border-color: var(--text-main); }

        /* Chat nav icon */
        .chat-nav-btn {
            position: relative; background: var(--bg-elevated);
            border: 1px solid var(--border); color: var(--text-muted);
            font-size: 20px; width: 42px; height: 42px; border-radius: 50%;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            transition: all 0.3s ease;
        }
        .chat-nav-btn:hover { border-color: var(--accent); color: var(--accent); }
        .chat-unread-badge {
            position: absolute; top: -4px; right: -4px;
            background: var(--danger); color: #fff; font-size: 10px; font-weight: 700;
            border-radius: 100px; min-width: 18px; height: 18px;
            display: none; align-items: center; justify-content: center; padding: 0 4px;
            animation: badgePop 0.3s cubic-bezier(0.16,1,0.3,1);
        }
        @keyframes badgePop {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        .main-container { 
            max-width: 800px; margin: 40px auto 60px; padding: 0 20px;
            position: relative; z-index: 10;
        }

        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            padding: 50px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
            border-top: 3px solid var(--accent);
        }

        .card-header {
            font-family: var(--font-serif);
            font-size: 28px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .card-subheader {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 40px;
            line-height: 1.6;
            border-bottom: 1px solid var(--border);
            padding-bottom: 20px;
        }

        .form-section-title {
            font-family: var(--font-serif);
            font-size: 16px;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 20px;
            margin-top: 10px;
            border-left: 2px solid var(--accent);
            padding-left: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 20px;
        }
        .input-group.full-width {
            grid-column: span 2;
        }

        .input-label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .input-control {
            width: 100%;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 12px 16px;
            font-family: var(--font-sans);
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .input-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.15);
        }

        textarea.input-control {
            height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        .btn-submit {
            display: block;
            width: 100%;
            background: var(--accent);
            color: #ffffff;
            border: none;
            padding: 16px;
            font-family: var(--font-sans);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 30px;
        }

        .btn-submit:hover {
            background: var(--accent-hover);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .toaster-container { position: fixed; top: 30px; right: 30px; z-index: 2000; display: flex; flex-direction: column; gap: 12px; }
        .toast {
            background: var(--bg-elevated); border-left: 2px solid; color: var(--text-main);
            padding: 16px 24px; font-size: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            animation: slideIn 0.4s cubic-bezier(0.16,1,0.3,1) forwards, slideOut 0.4s 4s forwards;
            opacity: 0; transform: translateX(100%);
        }
        .toast.error { border-color: var(--danger); }
        .toast.success { border-color: var(--success); }
        @keyframes slideIn { to { opacity: 1; transform: translateX(0); } }
        @keyframes slideOut { to { opacity: 0; transform: translateX(100%); } }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .input-group.full-width { grid-column: span 1; }
        }
    </style>
</head>
<body>

<div class="ambient-grid"></div>
<div class="grain"></div>

<nav>
    <a href="/dashboard" class="brand">
        <div class="brand-mark"></div>
        <span class="brand-text">PitchFlow</span>
    </a>
    <div class="nav-right">
        <button class="chat-nav-btn" id="chatNavBtn" title="Messages" onclick="window.location.href='/dashboard'">
            💬
            <span class="chat-unread-badge" id="chatUnreadBadge">0</span>
        </button>
        <a href="/dashboard" class="btn-back">Return to Terminal</a>
    </div>
</nav>

<div class="toaster-container" id="toaster">
    @if(session('success'))
        <div class="toast success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="toast error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        @foreach($errors->all() as $error)
            <div class="toast error">{{ $error }}</div>
        @endforeach
    @endif
</div>

<div class="main-container">
    <div class="card">
        <h3 class="card-header">Deploy Capital Request</h3>
        <p class="card-subheader">Submit institutional-grade details to publish this deal memorandum to the PitchFlow pipeline.</p>
        
        <form action="/pitch/store" method="POST">
            @csrf
            
            <div class="form-section-title">1. Executive Overview</div>
            <div class="form-grid">
                <div class="input-group">
                    <label class="input-label">Project / Startup Title</label>
                    <input type="text" name="title" class="input-control" placeholder="e.g. Project Nova" value="{{ old('title') }}" required autocomplete="off">
                </div>
                <div class="input-group">
                    <label class="input-label">Sector / Industry</label>
                    <input type="text" name="industry" class="input-control" placeholder="e.g. DeepTech / AI" value="{{ old('industry') }}" required autocomplete="off">
                </div>
                <div class="input-group">
                    <label class="input-label">Capital Required (USD)</label>
                    <input type="number" name="funding_required" class="input-control" placeholder="e.g. 5000000" value="{{ old('funding_required') }}" required autocomplete="off">
                </div>
                <div class="input-group">
                    <label class="input-label">Target Valuation (USD)</label>
                    <input type="number" name="target_valuation" class="input-control" placeholder="e.g. 25000000" value="{{ old('target_valuation') }}" required autocomplete="off">
                </div>
                <div class="input-group full-width">
                    <label class="input-label">Corporate Website / Pitch Deck URL</label>
                    <input type="url" name="website_url" class="input-control" placeholder="https://example.com/pitch" value="{{ old('website_url') }}" autocomplete="off">
                </div>
                <div class="input-group full-width">
                    <label class="input-label">Executive Summary & Investment Thesis</label>
                    <textarea name="description" class="input-control" placeholder="Provide a concise statement on the problem, market opportunity, and target execution roadmap..." required>{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="form-section-title">2. Key highlights & Milestones</div>
            <div class="form-grid">
                <div class="input-group full-width">
                    <label class="input-label">Core Milestone #1</label>
                    <input type="text" name="highlight1" class="input-control" placeholder="e.g. Functional prototype live with 250 beta users" value="{{ old('highlight1') }}" autocomplete="off">
                </div>
                <div class="input-group full-width">
                    <label class="input-label">Core Milestone #2</label>
                    <input type="text" name="highlight2" class="input-control" placeholder="e.g. Signed Letter of Intent with 2 Fortune 500 companies" value="{{ old('highlight2') }}" autocomplete="off">
                </div>
                <div class="input-group full-width">
                    <label class="input-label">Core Milestone #3</label>
                    <input type="text" name="highlight3" class="input-control" placeholder="e.g. Founded by ex-Google DeepMind R&D researchers" value="{{ old('highlight3') }}" autocomplete="off">
                </div>
            </div>

            <div class="form-section-title">3. Planned Use of Funds</div>
            <div class="form-grid">
                <div class="input-group full-width">
                    <label class="input-label">Allocation Details</label>
                    <textarea name="use_of_funds" class="input-control" placeholder="Detail how the capital will be deployed (e.g. 40% Product R&D, 30% GTM & Marketing, 30% Scale Ops)...">{{ old('use_of_funds') }}</textarea>
                </div>
            </div>
            
            <button type="submit" class="btn-submit">Submit Deal to Network</button>
        </form>
    </div>
</div>

<script>
    function updateUnreadBadge() {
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

    setInterval(updateUnreadBadge, 5000);
    updateUnreadBadge();
</script>

</body>
</html>
