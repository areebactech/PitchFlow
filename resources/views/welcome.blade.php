<!DOCTYPE html>
<html lang="en" style="scroll-behavior: smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PitchFlow — Premium Institutional Deal Flow</title>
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
            --font-sans: 'Inter', sans-serif;
            --font-serif: 'Syne', sans-serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--bg-base);
            color: var(--text-main);
            font-family: var(--font-sans);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* Ambient effects */
        .ambient-light {
            position: absolute;
            width: 80vw;
            height: 80vw;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.08) 0%, transparent 60%);
            top: 0;
            left: 50%;
            transform: translate(-50%, -30%);
            z-index: 0;
            pointer-events: none;
        }

        .ambient-grid {
            position: fixed;
            inset: 0;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
            pointer-events: none;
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

        /* Navigation */
        nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 60px;
            background: rgba(6, 7, 9, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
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

        .nav-links {
            display: flex;
            gap: 40px;
        }

        .nav-links a {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--text-main);
            border-bottom: 1px solid var(--text-main);
        }

        .nav-cta {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .btn-outline {
            color: var(--text-main);
            text-decoration: none;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 12px 24px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            border-color: var(--accent);
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.2);
        }

        .btn-solid {
            background: var(--accent);
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 12px 24px;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.3);
        }

        .btn-solid:hover {
            background: var(--accent-hover);
            box-shadow: 0 0 25px rgba(59, 130, 246, 0.5);
        }

        /* Hero */
        .hero {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 24px;
            padding-top: 68px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            border: 1px solid var(--accent);
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            margin-bottom: 40px;
            background: rgba(59, 130, 246, 0.05);
            animation: fadeInDown 1s ease forwards;
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.2);
        }

        .hero h1 {
            font-family: var(--font-serif);
            font-size: clamp(48px, 6vw, 84px);
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 32px;
            max-width: 900px;
            letter-spacing: -0.02em;
            text-shadow: 0 0 30px rgba(59, 130, 246, 0.2);
        }

        .hero h1 span {
            background: linear-gradient(135deg, var(--text-muted), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: none;
        }

        /* Typewriter Cursor */
        .type-cursor {
            display: inline-block;
            width: 4px;
            height: 0.9em;
            background-color: var(--accent);
            margin-left: 4px;
            animation: blink 1s infinite;
            vertical-align: middle;
        }

        @keyframes blink {
            0%, 49% { opacity: 1; box-shadow: 0 0 10px var(--accent); }
            50%, 100% { opacity: 0; box-shadow: none; }
        }

        .hero p {
            font-size: clamp(16px, 1.5vw, 20px);
            color: var(--text-muted);
            max-width: 600px;
            line-height: 1.6;
            margin-bottom: 50px;
            animation: fadeInUp 1s ease forwards;
            animation-delay: 0.4s;
            opacity: 0;
        }

        .hero-actions {
            display: flex;
            gap: 24px;
            animation: fadeInUp 1s ease forwards;
            animation-delay: 0.6s;
            opacity: 0;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Features */
        .features {
            position: relative;
            z-index: 10;
            padding: 120px 60px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-header h2 {
            font-family: var(--font-serif);
            font-size: 42px;
            font-weight: 700;
            color: var(--text-main);
            text-shadow: 0 0 20px rgba(59, 130, 246, 0.2);
        }

        .feat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .feat-card {
            border-top: 1px solid var(--border);
            padding-top: 32px;
            transition: all 0.4s ease;
        }

        .feat-card:hover {
            border-top-color: var(--accent);
            transform: translateY(-5px);
        }

        .feat-num {
            font-family: var(--font-serif);
            font-size: 24px;
            color: var(--accent);
            margin-bottom: 24px;
            text-shadow: 0 0 15px rgba(59, 130, 246, 0.4);
        }

        .feat-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            letter-spacing: 0.05em;
        }

        .feat-desc {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.7;
        }

        /* Footer */
        footer {
            border-top: 1px solid var(--border);
            padding: 40px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--bg-surface);
            position: relative;
            z-index: 10;
        }

        .footer-copy {
            font-size: 13px;
            color: var(--text-muted);
            letter-spacing: 0.05em;
        }

        .footer-links {
            display: flex;
            gap: 32px;
        }

        .footer-links a {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--text-main);
            text-shadow: 0 0 10px var(--accent);
        }

        /* Toaster Notifications */
        .toaster-container {
            position: fixed;
            top: 100px;
            right: 30px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .toast {
            background: var(--bg-elevated);
            border-left: 2px solid var(--accent);
            color: var(--text-main);
            padding: 16px 24px;
            font-size: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            animation: slideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards, slideOut 0.4s 4s forwards;
            opacity: 0;
            transform: translateX(100%);
        }

        @keyframes slideIn {
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideOut {
            to { opacity: 0; transform: translateX(100%); }
        }

        @media (max-width: 900px) {
            .nav-links { display: none; }
            .feat-grid { grid-template-columns: 1fr; }
            nav { padding: 20px; }
            .features { padding: 80px 20px; }
            footer { flex-direction: column; gap: 24px; text-align: center; }
        }
    </style>
</head>
<body>

<div class="ambient-light"></div>
<div class="ambient-grid"></div>
<div class="grain"></div>

<div class="toaster-container" id="toaster"></div>

<nav>
    <a href="/" class="brand">
        <div class="brand-mark"></div>
        <span class="brand-text">PitchFlow</span>
    </a>
    <div class="nav-links">
        <a href="#features">Platform</a>
        <a href="#" onclick="showToast('Investors directory access requires authentication.'); return false;">Investors</a>
        <a href="#" onclick="showToast('Startup profiles require authentication.'); return false;">Startups</a>
        <a href="#" onclick="showToast('Security whitepaper dispatched to your email.'); return false;">Security</a>
    </div>
    <div class="nav-cta">
        <a href="/portal-auth" class="btn-outline">Sign In</a>
        <a href="/portal-auth" class="btn-solid">Request Access</a>
    </div>
</nav>

<section class="hero">
    <div class="hero-badge">Institutional Capital Network</div>
    <h1 id="typewriter-text"></h1>
    <p>PitchFlow provides an ultra-secure, highly curated environment for top-tier investors to discover, vet, and fund generational companies.</p>
    <div class="hero-actions">
        <a href="/portal-auth" class="btn-solid">Enter Portal</a>
        <a href="#features" class="btn-outline">Explore Features</a>
    </div>
</section>

<section class="features" id="features">
    <div class="section-header">
        <h2>Unparalleled Deal Flow Architecture</h2>
    </div>
    <div class="feat-grid">
        <div class="feat-card">
            <div class="feat-num">01.</div>
            <div class="feat-title">Curated Deal Flow</div>
            <div class="feat-desc">Every operator is rigorously vetted. We maintain a zero-noise environment, ensuring investors only interface with high-signal, institutional-grade opportunities.</div>
        </div>
        <div class="feat-card">
            <div class="feat-num">02.</div>
            <div class="feat-title">Secure Allocation</div>
            <div class="feat-desc">Execute capital deployments with confidence. Our cryptographic architecture ensures absolute privacy and compliance for every transaction and interaction.</div>
        </div>
        <div class="feat-card">
            <div class="feat-num">03.</div>
            <div class="feat-title">Asymmetric Information</div>
            <div class="feat-desc">Gain access to executive summaries, cap tables, and funding requirements before the broader market. Intelligence that drives extraordinary returns.</div>
        </div>
    </div>
</section>

<footer>
    <div class="footer-copy">
        &copy; {{ date('Y') }} PitchFlow Institutional Network. All rights reserved.
    </div>
    <div class="footer-links">
        <a href="#" onclick="showToast('Privacy Policy downloaded.'); return false;">Privacy</a>
        <a href="#" onclick="showToast('Terms of Service opened.'); return false;">Terms</a>
        <a href="#" onclick="showToast('Contact form launched.'); return false;">Contact</a>
    </div>
</footer>

<script>
    // Printed Typewriter Effect
    document.addEventListener("DOMContentLoaded", function() {
        const textElement = document.getElementById('typewriter-text');
        const textToType = "Where elite capital meets exceptional founders.";
        const highlightText = "exceptional founders.";
        let i = 0;
        textElement.innerHTML = '<span class="type-cursor"></span>';
        
        function typeWriter() {
            if (i < textToType.length) {
                // Get the current typed portion
                let typed = textToType.substring(0, i + 1);
                
                // Check if we reached the highlighted portion to wrap it in a span
                if (typed.includes(highlightText)) {
                    let beforeHighlight = typed.replace(highlightText, '');
                    let currentHighlight = typed.substring(typed.indexOf(highlightText));
                    textElement.innerHTML = beforeHighlight + '<span>' + currentHighlight + '</span>' + '<span class="type-cursor"></span>';
                } else if (textToType.substring(0, textToType.length).includes(highlightText) && typed.length > textToType.indexOf(highlightText)) {
                    let beforeHighlight = textToType.substring(0, textToType.indexOf(highlightText));
                    let currentHighlight = typed.substring(beforeHighlight.length);
                    textElement.innerHTML = beforeHighlight + '<span>' + currentHighlight + '</span>' + '<span class="type-cursor"></span>';
                } else {
                    textElement.innerHTML = typed + '<span class="type-cursor"></span>';
                }
                
                i++;
                setTimeout(typeWriter, 50); // Typing speed
            }
        }
        
        // Start typing after a short delay
        setTimeout(typeWriter, 500);
    });

    function showToast(message) {
        const toaster = document.getElementById('toaster');
        const toast = document.createElement('div');
        toast.className = `toast`;
        toast.textContent = message;
        toaster.appendChild(toast);
        
        setTimeout(() => {
            if(toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 4500);
    }
</script>

</body>
</html>