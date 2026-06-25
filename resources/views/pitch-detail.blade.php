<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PitchFlow — Deal Memorandum</title>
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
            max-width: 900px; margin: 40px auto; padding: 0 20px;
            position: relative; z-index: 10;
        }

        .memo-document {
            background: var(--bg-surface); border: 1px solid var(--border);
            box-shadow: 0 4px 30px rgba(0,0,0,0.05); padding: 60px; position: relative;
        }

        .memo-watermark {
            position: absolute; top: 20px; right: 20px; font-size: 10px;
            text-transform: uppercase; letter-spacing: 0.15em; color: var(--text-muted);
            opacity: 0.5; border: 1px solid var(--border); padding: 4px 8px;
        }

        .memo-header { border-bottom: 2px solid var(--text-main); padding-bottom: 30px; margin-bottom: 40px; }
        .memo-tag {
            font-size: 11px; text-transform: uppercase; letter-spacing: 0.15em;
            color: var(--accent); font-weight: 600; margin-bottom: 12px; display: inline-block;
        }
        .memo-title { font-family: var(--font-serif); font-size: 38px; line-height: 1.2; margin-bottom: 8px; font-weight: 700; }
        .memo-industry { font-size: 14px; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted); }

        .memo-meta-grid {
            display: grid; grid-template-columns: repeat(3,1fr); gap: 30px;
            margin-bottom: 40px; background: var(--bg-elevated); padding: 24px;
            border: 1px solid var(--border);
        }
        .meta-item-label { font-size: 10px; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted); margin-bottom: 6px; }
        .meta-item-value { font-family: var(--font-serif); font-size: 20px; font-weight: 600; }

        .memo-body { font-size: 16px; line-height: 1.8; color: var(--text-main); margin-bottom: 40px; }
        .memo-section-title {
            font-family: var(--font-serif); font-size: 20px; font-weight: 600;
            margin-bottom: 16px; border-bottom: 1px solid var(--border); padding-bottom: 8px;
            text-transform: uppercase; letter-spacing: 0.05em;
        }

        .actions-bar {
            display: flex; align-items: center; gap: 20px;
            border-top: 1px solid var(--border); padding-top: 30px; flex-wrap: wrap;
        }

        /* Smooth watchlist toggle button */
        .btn-watchlist-toggle {
            display: flex; align-items: center; gap: 8px;
            background: var(--accent); color: #ffffff; border: none;
            padding: 12px 24px; font-family: var(--font-sans); font-size: 12px;
            font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em;
            cursor: pointer; transition: all 0.3s ease; border-radius: 0;
        }
        .btn-watchlist-toggle:hover { background: var(--accent-hover); }
        .btn-watchlist-toggle.saved {
            background: transparent; color: var(--text-main); border: 1px solid var(--text-main);
        }
        .btn-watchlist-toggle.saved:hover { background: rgba(255,255,255,0.1); }
        .btn-watchlist-toggle .star-icon {
            font-size: 16px;
            transition: transform 0.4s cubic-bezier(0.34,1.56,0.64,1);
        }
        .btn-watchlist-toggle:active .star-icon { transform: scale(1.5) rotate(360deg); }
        .btn-watchlist-toggle.spinning .star-icon {
            animation: starSpin 0.5s ease forwards;
        }
        @keyframes starSpin {
            0%   { transform: scale(1) rotate(0deg); }
            50%  { transform: scale(1.5) rotate(180deg); }
            100% { transform: scale(1) rotate(360deg); }
        }

        .btn-chat-operator {
            background: none; color: var(--text-muted); border: 1px solid var(--border);
            padding: 12px 24px; font-family: var(--font-sans); font-size: 12px;
            text-transform: uppercase; letter-spacing: 0.1em; cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-chat-operator:hover { color: var(--text-main); border-color: var(--text-main); }

        /* Toaster */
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

        /* ── Chat Drawer ───────────────────────────────────── */
        .chat-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 899;
            opacity: 0; pointer-events: none; transition: opacity 0.3s ease;
        }
        .chat-overlay.open { opacity: 1; pointer-events: all; }

        .chat-drawer {
            position: fixed; top: 0; right: -440px; width: 420px; height: 100vh;
            background: var(--bg-surface); border-left: 1px solid var(--border);
            z-index: 900; display: flex; flex-direction: column;
            box-shadow: -10px 0 40px rgba(0,0,0,0.6);
            transition: right 0.4s cubic-bezier(0.16,1,0.3,1);
        }
        .chat-drawer.open { right: 0; }

        .chat-header {
            padding: 20px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            background: var(--bg-elevated); flex-shrink: 0;
        }
        .chat-close-btn {
            background: none; border: none; color: var(--text-muted);
            font-size: 24px; cursor: pointer; transition: color 0.3s ease; line-height: 1;
        }
        .chat-close-btn:hover { color: var(--text-main); }
        .chat-body {
            flex: 1; padding: 20px; overflow-y: auto;
            display: flex; flex-direction: column; gap: 14px;
        }
        .chat-bubble {
            max-width: 82%; padding: 10px 14px; border-radius: 10px;
            font-size: 13px; line-height: 1.6;
        }
        .chat-bubble.them {
            background: var(--bg-elevated); color: var(--text-main);
            border: 1px solid var(--border); align-self: flex-start; border-bottom-left-radius: 2px;
        }
        .chat-bubble.me {
            background: var(--accent); color: #fff;
            align-self: flex-end; border-bottom-right-radius: 2px;
        }
        .chat-bubble.typing {
            background: var(--bg-elevated); color: var(--text-muted); font-style: italic;
            border: 1px solid var(--border); align-self: flex-start;
        }
        .chat-footer {
            padding: 16px 20px; border-top: 1px solid var(--border); background: var(--bg-elevated); flex-shrink: 0;
        }
        .chat-input-row { display: flex; gap: 10px; }
        .chat-input {
            flex: 1; background: var(--bg-surface); border: 1px solid var(--border);
            border-radius: 6px; padding: 10px 14px; font-size: 13px;
            color: var(--text-main); font-family: var(--font-sans);
            transition: border-color 0.2s;
        }
        .chat-input:focus { outline: none; border-color: var(--accent); }
        .chat-send-btn {
            background: var(--accent); color: #fff; border: none;
            border-radius: 6px; padding: 10px 18px; font-size: 13px;
            font-weight: 600; cursor: pointer; transition: background 0.2s;
        }
        .chat-send-btn:hover { background: var(--accent-hover); }

        input.input-control { font-family: var(--font-sans); }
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
        <button class="chat-nav-btn" id="chatNavBtn" title="Messages" onclick="openGlobalChat()">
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
</div>

<div class="main-container">
    <div class="memo-document">
        <div class="memo-watermark">Confidential Memorandum</div>
        
        <div class="memo-header">
            <span class="memo-tag">Investment Opportunity Summary</span>
            <h1 class="memo-title">{{ $pitch->title }}</h1>
            <div class="memo-industry">{{ $pitch->industry }}</div>
        </div>

        <div class="memo-meta-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 24px;">
            <div>
                <div class="meta-item-label">Operator / Founder</div>
                <div class="meta-item-value">{{ $pitch->user_name ?? 'Confidential' }}</div>
            </div>
            <div>
                <div class="meta-item-label">Capital Required</div>
                <div class="meta-item-value" style="color: var(--accent);">${{ number_format($pitch->funding_required ?? 0) }}</div>
            </div>
            <div>
                <div class="meta-item-label">Target Valuation</div>
                <div class="meta-item-value">
                    @if(($pitch->target_valuation ?? 0) > 0)
                        ${{ number_format($pitch->target_valuation) }}
                    @else
                        Confidential / TBD
                    @endif
                </div>
            </div>
            <div>
                <div class="meta-item-label">Website / Deck</div>
                <div class="meta-item-value" style="font-size: 14px; padding-top: 4px;">
                    @if(!empty($pitch->website_url))
                        <a href="{{ $pitch->website_url }}" target="_blank" style="color: var(--accent); text-decoration: none; font-weight: 500;">Visit Portal ↗</a>
                    @else
                        Not Provided
                    @endif
                </div>
            </div>
        </div>

        <div class="memo-section-title">Executive Summary</div>
        <div class="memo-body">
            <p>{{ $pitch->description }}</p>
        </div>

        @php
            $highlights = [];
            if (!empty($pitch->key_highlights)) {
                $highlights = json_decode($pitch->key_highlights, true);
            }
        @endphp
        
        @if(is_array($highlights) && count($highlights) > 0)
            <div class="memo-section-title">Key Highlights & Execution Milestones</div>
            <div class="memo-body">
                <ul style="padding-left: 20px; list-style-type: square; color: var(--text-main); font-size: 15px; margin-bottom: 24px;">
                    @foreach($highlights as $hl)
                        @if(!empty(trim($hl)))
                            <li style="margin-bottom: 8px;">{{ $hl }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!empty($pitch->use_of_funds))
            <div class="memo-section-title">Planned Use of Funds</div>
            <div class="memo-body" style="background: var(--bg-elevated); padding: 20px; border-left: 3px solid var(--accent); font-size: 14px; color: var(--text-muted); line-height: 1.6; margin-bottom: 30px;">
                <p>{{ $pitch->use_of_funds }}</p>
            </div>
        @endif

        <div class="memo-section-title">Investment Thesis & Risk Analysis</div>
        <div class="memo-body" style="font-size: 14px; color: var(--text-muted);">
            <p>This memorandum represents a proprietary deal listed on the PitchFlow network. Operators guarantee that the information provided is accurate and complies with standard disclosure policies. Accredited funders are advised to complete their custom due diligence workflows prior to drafting term sheets or executing capital allocation procedures.</p>
        </div>

        <div class="memo-section-title">Interactive Allocation Simulator</div>
        <div style="background: var(--bg-surface); border: 1px solid var(--border); padding: 30px; margin-bottom: 40px;">
            <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 24px; line-height: 1.6;">
                Select or type your simulated capital commitment below to calculate your projected equity share in the company and simulate your exit returns based on the target valuation.
            </p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; align-items: start;">
                <div>
                    <label style="margin-bottom: 10px; display: block; font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 600; letter-spacing: 0.05em;">Your Simulated Commitment ($)</label>
                    <input type="number" id="alloc-amount" value="{{ round(($pitch->funding_required ?? 0) * 0.1) }}" style="background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 4px; padding: 12px 16px; font-size: 18px; color: var(--text-main); width: 100%; font-family: var(--font-sans); font-weight: 500;" min="{{ max(1000, round(($pitch->funding_required ?? 0) * 0.01)) }}" max="{{ $pitch->funding_required ?? 0 }}" step="{{ max(1000, round(($pitch->funding_required ?? 0) * 0.01)) }}">
                    
                    <div style="margin-top: 20px; position: relative;">
                        <input type="range" id="alloc-range" min="{{ max(1000, round(($pitch->funding_required ?? 0) * 0.01)) }}" max="{{ $pitch->funding_required ?? 0 }}" step="{{ max(1000, round(($pitch->funding_required ?? 0) * 0.01)) }}" value="{{ round(($pitch->funding_required ?? 0) * 0.1) }}" style="width: 100%; accent-color: var(--accent); cursor: pointer; height: 6px; background: var(--bg-elevated); border-radius: 4px; outline: none;">
                        <div style="display: flex; justify-content: space-between; font-size: 10px; color: var(--text-muted); margin-top: 8px; text-transform: uppercase;">
                            <span>Min: ${{ number_format(max(1000, round(($pitch->funding_required ?? 0) * 0.01))) }}</span>
                            <span>Max: ${{ number_format($pitch->funding_required ?? 0) }}</span>
                        </div>
                    </div>
                </div>

                <div style="background: var(--bg-elevated); padding: 20px; border: 1px solid var(--border); border-radius: 4px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 13px; color: var(--text-muted); border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 8px;">
                        <span>Projected Equity Share:</span>
                        <span id="calc-equity" style="font-weight: 600; color: var(--text-main); font-family: var(--font-serif); font-size: 15px;">0.00%</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 13px; color: var(--text-muted); border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 8px;">
                        <span>Target Valuation:</span>
                        <span id="calc-val" style="font-weight: 600; color: var(--text-main); font-family: var(--font-serif); font-size: 15px;">$0</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 13px; color: var(--text-muted); border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 8px;">
                        <span>Round Percentage:</span>
                        <span id="calc-round-pct" style="font-weight: 600; color: var(--accent); font-size: 14px;">0%</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 13px; color: var(--text-muted);">
                        <span>Simulated Exit (at 3x growth):</span>
                        <span id="calc-roi" style="font-weight: 600; color: var(--success); font-family: var(--font-serif); font-size: 15px;">$0</span>
                    </div>

                    {{-- Visual allocation progress indicator --}}
                    <div style="margin-top: 20px; background: rgba(255,255,255,0.05); height: 8px; border-radius: 10px; overflow: hidden; border: 1px solid var(--border);">
                        <div id="alloc-progress-fill" style="width: 10%; height: 100%; background: var(--accent); transition: width 0.15s ease;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="actions-bar">
            @if(session('user_role') === 'investor')
                {{-- Smooth AJAX Watchlist Toggle --}}
                <button
                    id="watchlistBtn"
                    class="btn-watchlist-toggle {{ $is_saved ? 'saved' : '' }}"
                    onclick="toggleWatchlist({{ $pitch->id }}, this)"
                    data-saved="{{ $is_saved ? 'true' : 'false' }}"
                >
                    <span class="star-icon">{{ $is_saved ? '★' : '☆' }}</span>
                    <span class="btn-label">{{ $is_saved ? 'Saved in Watchlist' : 'Bookmark for Watchlist' }}</span>
                </button>
            @endif

            @if(session('user_role') === 'investor' && $pitchOwnerId)
                <button class="btn-chat-operator" onclick="openChat()" id="chatOperatorBtn">
                    💬 Message Operator
                </button>
            @endif
        </div>
    </div>
</div>

{{-- Chat Overlay + Drawer --}}
<div class="chat-overlay" id="chatOverlay" onclick="closeChat()"></div>
<div id="chat-drawer" class="chat-drawer">
    <div class="chat-header">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 8px; height: 8px; background: var(--success); border-radius: 50%; box-shadow: 0 0 8px var(--success);"></div>
            <div>
                <h4 style="margin: 0; font-size: 13px; font-family: var(--font-serif); letter-spacing: 0.05em; text-transform: uppercase;">
                    Operator: {{ $pitch->user_name ?? 'Confidential' }}
                </h4>
                <div style="font-size: 9px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Secure Deal Comms · Re: {{ $pitch->title }}</div>
            </div>
        </div>
        <button class="chat-close-btn" onclick="closeChat()">&times;</button>
    </div>
    
    <div class="chat-body" id="chat-messages"></div>
    
    <div class="chat-footer">
        <div class="chat-input-row">
            <input type="text" id="chat-input" class="chat-input" placeholder="Type a secure message…" onkeydown="if(event.key==='Enter') sendMessage()">
            <button class="chat-send-btn" onclick="sendMessage()">Send</button>
        </div>
    </div>
</div>

<script>
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    const PITCH_ID = {{ $pitch->id }};
    const PITCH_OWNER_ID = {{ $pitchOwnerId ?? 'null' }};
    const USER_ROLE = '{{ session("user_role") }}';

    // ── Toast helper ───────────────────────────────────────────
    function showToast(type, message) {
        const toaster = document.getElementById('toaster');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        toaster.appendChild(toast);
        setTimeout(() => { if (toast.parentNode) toast.parentNode.removeChild(toast); }, 4500);
    }

    // ── Allocation Simulator ──────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        const allocAmount = document.getElementById('alloc-amount');
        const allocRange = document.getElementById('alloc-range');
        const calcEquity = document.getElementById('calc-equity');
        const calcVal = document.getElementById('calc-val');
        const calcRoundPct = document.getElementById('calc-round-pct');
        const calcRoi = document.getElementById('calc-roi');
        const progressFill = document.getElementById('alloc-progress-fill');
        const fundingRequired = {{ $pitch->funding_required ?? 0 }};
        const valuation = {{ ($pitch->target_valuation ?? 0) > 0 ? $pitch->target_valuation : 'fundingRequired * 5' }};

        function formatCurrency(val) {
            return '$' + Number(val).toLocaleString(undefined, { maximumFractionDigits: 0 });
        }

        function calculate() {
            let amount = parseFloat(allocAmount.value);
            if (isNaN(amount)) amount = 0;
            if (amount > fundingRequired) amount = fundingRequired;
            
            allocRange.value = amount;
            
            // Round percentage (commitment / total raise)
            const roundPct = fundingRequired > 0 ? (amount / fundingRequired) * 100 : 0;
            calcRoundPct.textContent = roundPct.toFixed(1) + '%';
            progressFill.style.width = roundPct + '%';

            // Projected equity share (commitment / valuation)
            const equity = valuation > 0 ? (amount / valuation) * 100 : 0;
            calcEquity.textContent = equity.toFixed(3) + '%';
            
            calcVal.textContent = formatCurrency(valuation);
            
            // Exit value at 3x valuation
            const exitValue = amount * 3;
            calcRoi.textContent = formatCurrency(exitValue);
        }

        if (allocAmount && allocRange) {
            allocAmount.addEventListener('input', function() { 
                let val = parseFloat(allocAmount.value);
                if (val < parseFloat(allocAmount.min)) val = parseFloat(allocAmount.min);
                if (val > parseFloat(allocAmount.max)) val = parseFloat(allocAmount.max);
                allocRange.value = val;
                calculate(); 
            });
            allocRange.addEventListener('input', function() { 
                allocAmount.value = allocRange.value; 
                calculate(); 
            });
            calculate();
        }
    });

    // ── AJAX Watchlist Toggle ─────────────────────────────────
    function toggleWatchlist(pitchId, btn) {
        btn.classList.add('spinning');
        btn.disabled = true;

        fetch(`/pitch/${pitchId}/watchlist`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
            const isSaved = data.status === 'added';
            const starEl = btn.querySelector('.star-icon');
            const labelEl = btn.querySelector('.btn-label');

            btn.classList.toggle('saved', isSaved);
            starEl.textContent = isSaved ? '★' : '☆';
            labelEl.textContent = isSaved ? 'Saved in Watchlist' : 'Bookmark for Watchlist';
            btn.dataset.saved = isSaved ? 'true' : 'false';

            showToast('success', data.message);
        })
        .catch(() => showToast('error', 'Something went wrong.'))
        .finally(() => {
            btn.classList.remove('spinning');
            btn.disabled = false;
        });
    }

    // ── Chat Drawer Logic (Real-time polling) ─────────────────
    let chatPollInterval = null;
    let lastMsgId = 0;

    function openChat() {
        document.getElementById('chat-drawer').classList.add('open');
        document.getElementById('chatOverlay').classList.add('open');
        loadMessages();
        startChatPolling();
    }

    function closeChat() {
        document.getElementById('chat-drawer').classList.remove('open');
        document.getElementById('chatOverlay').classList.remove('open');
        stopChatPolling();
    }

    function openGlobalChat() {
        window.location.href = '/dashboard';
    }

    function loadMessages() {
        if (!PITCH_OWNER_ID) return;
        const otherId = PITCH_OWNER_ID;

        fetch(`/chat/messages/${PITCH_ID}/${otherId}`, { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(msgs => {
            if (!Array.isArray(msgs)) return;
            const container = document.getElementById('chat-messages');
            container.innerHTML = '';
            lastMsgId = 0;
            if (msgs.length === 0) {
                const welcome = document.createElement('div');
                welcome.className = 'chat-bubble them';
                welcome.textContent = `Welcome to the PitchFlow secure channel. I'm the operator for ${{{ json_encode($pitch->title) }}}. Let me know if you'd like to discuss our financials or arrange a briefing call!`;
                container.appendChild(welcome);
            } else {
                msgs.forEach(msg => {
                    appendBubble(msg.message, msg.is_mine, msg.id);
                    if (msg.id > lastMsgId) lastMsgId = msg.id;
                });
            }
            container.scrollTop = container.scrollHeight;
        })
        .catch(() => {});
    }

    function pollMessages() {
        if (!PITCH_OWNER_ID) return;
        fetch(`/chat/messages/${PITCH_ID}/${PITCH_OWNER_ID}`, { headers: { 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(msgs => {
            if (!Array.isArray(msgs)) return;
            const newMsgs = msgs.filter(m => m.id > lastMsgId);
            newMsgs.forEach(msg => {
                appendBubble(msg.message, msg.is_mine, msg.id);
                if (msg.id > lastMsgId) lastMsgId = msg.id;
            });
            if (newMsgs.length > 0) {
                document.getElementById('chat-messages').scrollTop = document.getElementById('chat-messages').scrollHeight;
            }
            updateUnreadBadge();
        })
        .catch(() => {});
    }

    function appendBubble(text, isMine, id) {
        const container = document.getElementById('chat-messages');
        const bubble = document.createElement('div');
        bubble.className = `chat-bubble ${isMine ? 'me' : 'them'}`;
        bubble.dataset.msgId = id;
        bubble.textContent = text;
        container.appendChild(bubble);
    }

    function sendMessage() {
        const input = document.getElementById('chat-input');
        const text = input.value.trim();
        if (!text || !PITCH_OWNER_ID) return;
        input.value = '';

        fetch('/chat/send', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify({ pitch_id: PITCH_ID, receiver_id: PITCH_OWNER_ID, message: text })
        })
        .then(r => r.json())
        .then(msg => {
            if (msg.id) {
                appendBubble(msg.message, true, msg.id);
                if (msg.id > lastMsgId) lastMsgId = msg.id;
                document.getElementById('chat-messages').scrollTop = document.getElementById('chat-messages').scrollHeight;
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

    // ── Global unread badge ───────────────────────────────────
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

    // If investor, auto-open the chat panel if PITCH_OWNER_ID exists
    // (only if a query param is present like ?chat=1 for future use)
</script>

</body>
</html>
