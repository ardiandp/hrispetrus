<x-guest-layout>
    {{-- CDN Fonts (online, tidak butuh file lokal) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #16181d;
            --ink-soft: #5b6170;
            --paper: #f4f2ee;
            --card: #ffffff;
            --line: #e4e1da;
            --accent: #16181d;
            --accent-ink: #ffffff;
            --violet: #6b5cff;
            --mint: #2fbf8f;
            --amber: #f2a33c;
            --danger: #d64545;
            --radius: 22px;
            --shadow: 0 24px 60px -24px rgba(22, 24, 29, 0.25);
        }

        * { box-sizing: border-box; }

        html,
        body.login {
            width: 100%;
            min-height: 100%;
            margin: 0;
        }

        body.login > div,
        body.login .login_wrapper,
        body.login .login_form,
        body.login .login_content {
            width: 100%;
            max-width: none;
            min-width: 0;
            margin: 0;
            padding: 0;
            position: static;
        }

        body.login .login_content {
            text-align: initial;
            text-shadow: none;
        }

        body.login .login_content > h1,
        body.login .login_content > .separator {
            display: none;
        }

        .relay-wrap {
            min-height: 100vh;
            min-height: 100dvh;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            background: var(--paper);
            font-family: 'Inter', system-ui, sans-serif;
            color: var(--ink);
        }

        .skip-link {
            position: absolute;
            left: -9999px;
            top: 0;
            background: var(--ink);
            color: #fff;
            padding: 10px 16px;
            border-radius: 0 0 10px 0;
            z-index: 50;
        }
        .skip-link:focus { left: 0; }

        /* ============ PANEL KIRI (VISUAL) ============ */
        .relay-visual {
            position: relative;
            overflow: hidden;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background:
                radial-gradient(900px 500px at 85% -10%, rgba(107, 92, 255, 0.35), transparent 60%),
                radial-gradient(700px 500px at -10% 110%, rgba(47, 191, 143, 0.25), transparent 55%),
                linear-gradient(160deg, #101218 0%, #1a1d29 55%, #232741 100%);
            color: #fff;
        }

        /* ilustrasi "ruang" CSS murni */
        .relay-visual::before,
        .relay-visual::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            filter: blur(0.5px);
        }
        .relay-visual::before {
            width: 340px; height: 340px;
            top: 18%; right: -90px;
            background: radial-gradient(circle at 30% 30%, #8f7dff, #4a3fb8 60%, transparent 70%);
            opacity: 0.55;
            animation: drift 14s ease-in-out infinite alternate;
        }
        .relay-visual::after {
            width: 180px; height: 180px;
            bottom: 12%; left: 8%;
            border: 1px solid rgba(255,255,255,0.25);
            box-shadow: 0 0 0 24px rgba(255,255,255,0.04), 0 0 0 48px rgba(255,255,255,0.03);
        }
        @keyframes drift { to { transform: translate(-24px, 26px) scale(1.05); } }

        .stars {
            position: absolute; inset: 0; pointer-events: none;
            background-image:
                radial-gradient(1.5px 1.5px at 20% 30%, #fff 50%, transparent 51%),
                radial-gradient(1.5px 1.5px at 70% 20%, #fff 50%, transparent 51%),
                radial-gradient(1px 1px at 40% 70%, rgba(255,255,255,.8) 50%, transparent 51%),
                radial-gradient(1px 1px at 85% 60%, rgba(255,255,255,.7) 50%, transparent 51%),
                radial-gradient(1.5px 1.5px at 60% 85%, #fff 50%, transparent 51%),
                radial-gradient(1px 1px at 15% 80%, rgba(255,255,255,.6) 50%, transparent 51%);
            opacity: 0.7;
        }

        .brand {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            letter-spacing: 0.02em;
            font-size: 15px;
        }
        .brand-dot {
            width: 26px; height: 26px; border-radius: 8px;
            background: linear-gradient(135deg, var(--violet), var(--mint));
            display: grid; place-items: center;
            font-size: 13px; color: #fff;
        }

        .visual-copy { position: relative; max-width: 480px; }
        .eyebrow {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 12px;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.65);
            margin-bottom: 18px;
        }
        .visual-copy h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(30px, 3.4vw, 44px);
            line-height: 1.08;
            font-weight: 700;
            margin: 0 0 16px;
        }
        .visual-copy h1 em {
            font-style: normal;
            background: linear-gradient(90deg, #b9aeff, #7fe3c4);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .visual-copy p {
            color: rgba(255,255,255,0.72);
            font-size: 15px;
            line-height: 1.65;
            margin: 0;
        }

        .perspective {
            position: relative;
            display: grid;
            gap: 14px;
            padding: 22px;
            border-radius: 18px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            backdrop-filter: blur(8px);
            max-width: 420px;
        }
        .perspective .tag {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.55);
        }
        .perspective ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; }
        .perspective li {
            display: flex; align-items: center; gap: 12px;
            font-size: 14.5px; color: rgba(255,255,255,0.9);
        }
        .perspective .glyph {
            width: 26px; height: 26px; border-radius: 8px;
            display: grid; place-items: center; font-size: 13px;
            background: rgba(255,255,255,0.1);
            color: #7fe3c4;
        }
        .perspective .glyph.v { color: #b9aeff; }

        .visual-foot {
            position: relative;
            display: flex; align-items: center; justify-content: space-between;
            font-size: 12.5px; color: rgba(255,255,255,0.55);
        }
        .visual-foot a {
            color: #fff; text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,0.35);
            padding-bottom: 2px;
        }
        .visual-foot a:hover { border-color: #fff; }

        /* ============ PANEL KANAN (FORM) ============ */
        .relay-form {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
        }
        .form-shell { width: 100%; max-width: 420px; }

        .step {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 12px;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: var(--ink-soft);
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 26px;
        }
        .step::after {
            content: ""; flex: 1; height: 1px; background: var(--line);
        }
        .step b { color: var(--ink); }

        .form-shell h2 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 30px;
            font-weight: 700;
            margin: 0 0 8px;
            letter-spacing: -0.01em;
        }
        .form-shell .lede {
            color: var(--ink-soft);
            font-size: 14.5px;
            line-height: 1.6;
            margin: 0 0 30px;
        }

        .field { margin-bottom: 18px; }
        .field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--ink);
        }
        .input-line { position: relative; }
        .input-line input {
            width: 100%;
            padding: 15px 16px;
            font: inherit;
            font-size: 15px;
            color: var(--ink);
            background: var(--card);
            border: 1.5px solid var(--line);
            border-radius: 14px;
            transition: border-color .2s, box-shadow .2s;
        }
        .input-line input::placeholder { color: #a6abb8; }
        .input-line input:focus {
            outline: none;
            border-color: var(--ink);
            box-shadow: 0 0 0 4px rgba(22,24,29,0.08);
        }
        .toggle-pass {
            position: absolute;
            right: 10px; top: 50%;
            transform: translateY(-50%);
            border: 0; background: transparent;
            font: inherit; font-size: 12.5px; font-weight: 600;
            color: var(--ink-soft);
            cursor: pointer;
            padding: 6px 10px; border-radius: 8px;
        }
        .toggle-pass:hover { color: var(--ink); background: var(--paper); }

        .field-error {
            margin-top: 7px;
            font-size: 12.5px;
            color: var(--danger);
            display: flex; align-items: center; gap: 6px;
        }
        .field-error::before { content: "✕"; font-size: 11px; }

        .row-between {
            display: flex; align-items: center; justify-content: space-between;
            margin: 4px 0 24px;
        }
        .remember {
            display: inline-flex; align-items: center; gap: 9px;
            font-size: 13.5px; color: var(--ink-soft); cursor: pointer;
        }
        .remember input {
            width: 17px; height: 17px; accent-color: var(--ink); cursor: pointer;
        }
        .forgot {
            font-size: 13.5px; font-weight: 600;
            color: var(--ink); text-decoration: none;
            border-bottom: 1.5px solid var(--line);
            padding-bottom: 1px;
        }
        .forgot:hover { border-color: var(--ink); }

        .btn-primary {
            width: 100%;
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            padding: 16px 20px;
            font: inherit; font-size: 15px; font-weight: 600;
            color: var(--accent-ink);
            background: var(--accent);
            border: 0; border-radius: 14px;
            cursor: pointer;
            transition: transform .15s, box-shadow .2s, opacity .2s;
            box-shadow: 0 12px 26px -12px rgba(22,24,29,0.5);
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 16px 30px -12px rgba(22,24,29,0.55); }
        .btn-primary:active { transform: translateY(0); }
        .btn-primary .arrow { transition: transform .2s; }
        .btn-primary:hover .arrow { transform: translate(3px, -3px); }
        .btn-primary[disabled] { opacity: .65; cursor: wait; }
        .btn-primary .spinner {
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,.35);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            display: none;
        }
        .btn-primary.loading .spinner { display: inline-block; }
        .btn-primary.loading .arrow { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .alt {
            margin-top: 26px;
            font-size: 13.5px;
            color: var(--ink-soft);
            text-align: center;
        }
        .alt a { color: var(--ink); font-weight: 600; text-decoration: none; }
        .alt a:hover { text-decoration: underline; }

        .status-msg {
            padding: 13px 15px;
            border-radius: 12px;
            font-size: 13.5px;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .status-msg.ok { background: rgba(47,191,143,.12); color: #1d7a5b; border: 1px solid rgba(47,191,143,.35); }
        .status-msg.err { background: rgba(214,69,69,.1); color: var(--danger); border: 1px solid rgba(214,69,69,.3); }

        .credit {
            margin-top: 34px;
            text-align: center;
            font-size: 12px;
            color: #9aa0ad;
        }
        .credit a { color: var(--ink-soft); text-decoration: none; }
        .credit a:hover { text-decoration: underline; }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 960px) {
            .relay-wrap {
                grid-template-columns: 1fr;
                grid-template-rows: auto 1fr;
            }
            .relay-visual {
                min-height: 0;
                flex-direction: row;
                align-items: center;
                padding: 16px 24px;
            }
            .visual-copy,
            .perspective,
            .visual-foot { display: none; }
            .relay-form { min-height: 0; padding: 24px; }
        }
        @media (max-width: 480px) {
            .relay-visual { padding: 14px 18px; }
            .relay-form { padding: 16px 18px 20px; }
            .form-shell h2 { font-size: 25px; }
        }

        @media (max-height: 700px) {
            .step { margin-bottom: 14px; }
            .form-shell .lede { margin-bottom: 18px; }
            .field { margin-bottom: 12px; }
            .input-line input { padding: 12px 14px; }
            .row-between { margin: 0 0 16px; }
            .btn-primary { padding: 13px 18px; }
            .alt { margin-top: 14px; }
            .credit { margin-top: 16px; }
        }
    </style>

    <div class="relay-wrap">
        <a href="#main" class="skip-link">Skip to form</a>

        {{-- ================= PANEL KIRI ================= --}}
        <section class="relay-visual" aria-hidden="true">
            <div class="stars"></div>

            <span class="brand">
                <span class="brand-dot">✳</span>
                hrispetrus<span style="opacity:.6">workspace</span>
            </span>

            <div class="visual-copy">
                <p class="eyebrow">Space to do your best work</p>
                <h1>Good things start with a <em>little space.</em></h1>
                <p>Bring your ideas together. Make the next move yours.</p>
            </div>

            <div class="perspective">
                <span class="tag">A fresh perspective</span>
                <ul>
                    <li><span class="glyph">✓</span> One thing at a time. <span style="margin-left:auto;opacity:.6">↗</span></li>
                    <li><span class="glyph v">✳</span> Room to grow</li>
                    <li><span class="glyph v">✳</span> A calmer way forward.</li>
                </ul>
            </div>

            <div class="visual-foot">
                <span>Interactive demo</span>
                <a href="#">Setup guide ↗</a>
            </div>
        </section>

        {{-- ================= PANEL KANAN ================= --}}
        <main id="main" class="relay-form">
            <div class="form-shell">
                <p class="step"><b>01</b> / Sign in</p>
                <h2>Welcome back.</h2>
                <p class="lede">A little focus. A fresh start. Sign in to your workspace.</p>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="status-msg ok">✓ {{ session('status') }}</div>
                @endif

                {{-- Error umum (mis. "These credentials do not match our records.") --}}
                @if ($errors->has('email') || $errors->has('password'))
                    @if ($errors->count() === 1 && $errors->first('email') === __('auth.failed'))
                        <div class="status-msg err">✕ {{ __('auth.failed') }}</div>
                    @endif
                @endif

                <form method="POST" action="{{ route('login') }}" id="relayForm" novalidate>
                    @csrf

                    {{-- Email --}}
                    <div class="field">
                        <x-input-label for="email" :value="__('Email address')" />
                        <div class="input-line">
                            <x-text-input id="email" type="email" name="email"
                                          :value="old('email')" placeholder="you@workspace.com"
                                          required autofocus autocomplete="username" />
                        </div>
                        @if ($errors->has('email') && $errors->first('email') !== __('auth.failed'))
                            <p class="field-error">{{ $errors->first('email') }}</p>
                        @endif
                    </div>

                    {{-- Password --}}
                    <div class="field">
                        <x-input-label for="password" :value="__('Password')" />
                        <div class="input-line">
                            <x-text-input id="password" type="password" name="password"
                                          placeholder="••••••••" required autocomplete="current-password" />
                            <button type="button" class="toggle-pass" id="togglePass" aria-label="Show password">Show</button>
                        </div>
                        @if ($errors->has('password') && $errors->first('password') !== __('auth.failed'))
                            <p class="field-error">{{ $errors->first('password') }}</p>
                        @endif
                    </div>

                    <div class="row-between">
                        <label class="remember" for="remember_me">
                            <input id="remember_me" type="checkbox" name="remember">
                            {{ __('Ingat saya') }}
                        </label>
                        @if (Route::has('password.request'))
                            <a class="forgot" href="{{ route('password.request') }}">{{ __('Lupa kata sandi?') }}</a>
                        @endif
                    </div>

                    <button type="submit" class="btn-primary" id="submitBtn">
                        <span class="spinner"></span>
                        {{ __('Masuk') }}
                        <span class="arrow">↗</span>
                    </button>
                </form>

                @if (Route::has('register'))
                    <p class="alt">New here? <a href="{{ route('register') }}">Create an account</a></p>
                @endif

                <p class="credit">Relay Auth · Made by <a href="https://colorlib.com/" target="_blank" rel="noopener">Colorlib</a></p>
            </div>
        </main>
    </div>

    <script>
        // Show / Hide password
        (function () {
            const pass = document.getElementById('password');
            const btn = document.getElementById('togglePass');
            if (!pass || !btn) return;
            btn.addEventListener('click', function () {
                const show = pass.type === 'password';
                pass.type = show ? 'text' : 'password';
                btn.textContent = show ? 'Hide' : 'Show';
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                pass.focus();
            });
        })();

        // Loading state saat submit (login tetap berjalan normal)
        (function () {
            const form = document.getElementById('relayForm');
            const btn = document.getElementById('submitBtn');
            if (!form || !btn) return;
            form.addEventListener('submit', function () {
                if (form.checkValidity()) {
                    btn.classList.add('loading');
                    btn.setAttribute('disabled', 'true');
                }
            });
        })();
    </script>
</x-guest-layout>