<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PitchFlow — Institutional Access</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #0a1128; /* Premium deep blue-black */
            --bg-surface: #111d4a;
            --bg-elevated: #1c2541;
            --border: rgba(59, 130, 246, 0.25);
            --border-hover: rgba(59, 130, 246, 0.5);
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --accent: #3b82f6;
            --accent-hover: #1d4ed8;
            --danger: #ef4444;
            --success: #10b981;
            --font-sans: 'Inter', sans-serif;
            --font-serif: 'Syne', sans-serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--bg-base);
            color: var(--text-main);
            font-family: var(--font-sans);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Abstract ambient background */
        .ambient-light {
            position: absolute;
            width: 60vw;
            height: 60vw;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.06) 0%, transparent 60%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
            pointer-events: none;
        }

        .ambient-grid {
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(to right, rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 4vw 4vw;
            mask-image: radial-gradient(ellipse at center, black, transparent 80%);
            z-index: 0;
            pointer-events: none;
        }

        /* Navigation / Brand */
        .brand-nav {
            position: absolute;
            top: 40px;
            left: 50px;
            z-index: 10;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 24px;
            height: 24px;
            background: var(--text-main);
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
            position: relative;
        }
        
        .brand-mark::after {
            content: '';
            position: absolute;
            inset: 2px;
            background: var(--bg-base);
            clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);
        }

        .brand-text {
            font-family: var(--font-serif);
            font-size: 20px;
            color: var(--text-main);
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        /* Main Container */
        .auth-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 480px;
            padding: 20px;
            perspective: 1000px;
        }

        .auth-card {
            background: rgba(11, 13, 22, 0.65);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            padding: 48px;
            border-radius: 12px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.8), 0 0 40px rgba(59, 130, 246, 0.1) inset;
            animation: formEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        @keyframes formEntrance {
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-header {
            margin-bottom: 36px;
            text-align: left;
        }

        .auth-header h1 {
            font-family: var(--font-serif);
            font-size: 32px;
            font-weight: 400;
            color: var(--text-main);
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }

        .auth-header p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* Tabs */
        .tab-container {
            display: flex;
            gap: 24px;
            margin-bottom: 32px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 12px;
        }

        .tab-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-family: var(--font-sans);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            cursor: pointer;
            transition: color 0.3s ease;
            position: relative;
        }

        .tab-btn:hover {
            color: var(--text-main);
        }

        .tab-btn.active {
            color: var(--text-main);
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -13px;
            left: 0;
            width: 100%;
            height: 1px;
            background: var(--accent);
            box-shadow: 0 -2px 10px var(--accent);
        }

        /* Forms */
        .form-section {
            display: none;
            animation: fadeIn 0.4s ease forwards;
        }
        .form-section.active { display: block; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(10px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .input-group {
            margin-bottom: 24px;
            position: relative;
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
            background: transparent;
            border: none;
            border-bottom: 1px solid var(--border);
            color: var(--text-main);
            font-family: var(--font-sans);
            font-size: 15px;
            padding: 8px 0;
            transition: all 0.3s ease;
            border-radius: 0;
            -webkit-appearance: none;
        }

        .input-control:focus {
            outline: none;
            border-bottom-color: var(--text-main);
        }

        .input-control::placeholder {
            color: rgba(255,255,255,0.2);
        }

        select.input-control {
            cursor: pointer;
        }
        select.input-control option {
            background: var(--bg-elevated);
            color: var(--text-main);
        }

        /* Toggle Password */
        .toggle-pwd {
            position: absolute;
            right: 0;
            bottom: 8px;
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            cursor: pointer;
        }
        .toggle-pwd:hover { color: var(--text-main); }

        /* Meta Options */
        .meta-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 10px 0 32px 0;
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .checkbox-wrapper input {
            accent-color: var(--accent);
            cursor: pointer;
        }

        .checkbox-wrapper span {
            font-size: 13px;
            color: var(--text-muted);
        }

        .link-muted {
            font-size: 13px;
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .link-muted:hover { color: var(--text-main); }

        /* Button */
        .btn-submit {
            width: 100%;
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 16px;
            font-family: var(--font-sans);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border-radius: 6px;
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.3);
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: all 0.5s ease;
        }

        .btn-submit:hover {
            background: var(--accent-hover);
            box-shadow: 0 0 25px rgba(59, 130, 246, 0.5);
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        /* Toaster Notifications */
        .toaster-container {
            position: fixed;
            top: 30px;
            right: 30px;
            z-index: 1000;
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

        @media (max-width: 600px) {
            .brand-nav { top: 20px; left: 20px; }
            .auth-card { padding: 32px 24px; }
            .auth-header h1 { font-size: 28px; }
        }
        /* Grain / printed texture overlay */
        .grain {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
            opacity: 0.15;
            background-image: radial-gradient(circle at 50% 50%, rgba(59, 130, 246, 0.05), transparent 80%);
        }
    </style>
</head>
<body>

<div class="ambient-light"></div>
<div class="ambient-grid"></div>
<div class="grain"></div>

<a href="/" class="brand-nav">
    <div class="brand-mark"></div>
    <span class="brand-text">PitchFlow</span>
</a>

<div class="toaster-container" id="toaster">
    {{-- Laravel Flash Messages --}}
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

<div class="auth-wrapper">
    <div class="auth-card">
        
        <div class="auth-header">
            <h1>Institutional Access</h1>
            <p>Authenticate to access the private deal flow terminal and manage allocations.</p>
        </div>

        <div class="tab-container">
            <button class="tab-btn active" id="tab-login" onclick="switchTab('login')">Sign In</button>
            <button class="tab-btn" id="tab-register" onclick="switchTab('register')">Register</button>
        </div>

        <!-- Login Form -->
        <form id="form-login" class="form-section active" action="{{ route('auth.signin') }}" method="POST" autocomplete="off">
            @csrf
            <div class="input-group">
                <label class="input-label">Corporate Email</label>
                <input type="email" name="email" class="input-control" placeholder="name@institution.com" value="{{ old('email') }}" required>
            </div>
            
            <div class="input-group">
                <label class="input-label">Password</label>
                <input type="password" name="password" id="login-pwd" class="input-control" placeholder="Enter your password" required>
                <button type="button" class="toggle-pwd" onclick="togglePassword('login-pwd')">Show</button>
            </div>

            <div class="meta-options">
                <label class="checkbox-wrapper">
                    <input type="checkbox" name="remember" onclick="showToast('info', 'Remember me enabled for this device.')">
                    <span>Remember me</span>
                </label>
                <a href="#" class="link-muted" onclick="showToast('info', 'Password reset instructions dispatched to your email.'); return false;">Forgot password?</a>
            </div>

            <button type="submit" class="btn-submit">Authenticate Session</button>
        </form>

        <!-- Register Form -->
        <form id="form-register" class="form-section" action="{{ route('auth.signup') }}" method="POST" autocomplete="off">
            @csrf
            <div class="input-group">
                <label class="input-label">Full Name</label>
                <input type="text" name="registration_fullname" id="reg-fullname" class="input-control" placeholder="e.g. Johnathan Doe" value="" required autocomplete="off">
            </div>

            <div class="input-group">
                <label class="input-label">Corporate Email</label>
                <input type="email" name="email" class="input-control" placeholder="name@institution.com" value="{{ old('email') }}" required>
            </div>

            <div class="input-group">
                <label class="input-label">Password</label>
                <input type="password" name="password" id="reg-pwd" class="input-control" placeholder="Minimum 8 characters" required>
                <button type="button" class="toggle-pwd" onclick="togglePassword('reg-pwd')">Show</button>
            </div>

            <div class="input-group">
                <label class="input-label">Entity Classification</label>
                <select name="role" class="input-control" required>
                    <option value="" disabled selected hidden>Select identity type</option>
                    <option value="entrepreneur" {{ old('role') == 'entrepreneur' ? 'selected' : '' }}>Project Operator (Entrepreneur)</option>
                    <option value="investor" {{ old('role') == 'investor' ? 'selected' : '' }}>Authorized Funder (Investor)</option>
                </select>
            </div>

            <button type="submit" class="btn-submit" style="margin-top: 10px;">Initialize Profile</button>
        </form>

    </div>
</div>

<script>
    function switchTab(tab) {
        document.getElementById('tab-login').classList.remove('active');
        document.getElementById('tab-register').classList.remove('active');
        document.getElementById('form-login').classList.remove('active');
        document.getElementById('form-register').classList.remove('active');

        document.getElementById('tab-' + tab).classList.add('active');
        document.getElementById('form-' + tab).classList.add('active');
    }

    function togglePassword(id) {
        const input = document.getElementById(id);
        const btn = input.nextElementSibling;
        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = 'Hide';
        } else {
            input.type = 'password';
            btn.textContent = 'Show';
        }
    }

    function showToast(type, message) {
        const toaster = document.getElementById('toaster');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        toaster.appendChild(toast);
        
        // Remove after animation completes (4.4s)
        setTimeout(() => {
            if(toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 4500);
    }
    
    // Auto-switch to register tab if there are errors related to register fields
    @if($errors->has('name') || $errors->has('role'))
        switchTab('register');
    @endif
</script>

</body>
</html>