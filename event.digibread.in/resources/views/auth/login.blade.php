<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>CampEase - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- RESET & BASE --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #9b7fd6 0%, #8b6ec9 100%);
            min-height: 100vh;
            color: #333;
            /* Flexbox for vertical centering */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Wrapper handles the scroll and main alignment */
        .main-wrapper {
            width: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 16px; /* Small padding for mobile edges */
        }

        /* --- AVATAR (CSS ART) --- */
        .avatar-section {
            text-align: center;
            margin-bottom: 20px;
            /* Scale down slightly for mobile by default */
            transform: scale(0.85);
            transition: transform 0.3s ease;
        }

        /* Tablet & Desktop: Restore full size */
        @media (min-width: 768px) {
            .avatar-section {
                margin-bottom: 30px;
                transform: scale(1);
            }
        }

        .avatar-circle {
            width: 160px;
            height: 160px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .avatar-image {
            width: 90px;
            height: 90px;
            margin-bottom: 8px;
            position: relative;
        }

        .avatar-head {
            width: 70px;
            height: 70px;
            background: #333;
            border-radius: 50%;
            position: relative;
            margin: 0 auto 5px;
        }

        .avatar-hair {
            position: absolute;
            top: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 65px;
            height: 50px;
            background: #222;
            border-radius: 50% 50% 0 0;
        }

        .avatar-hair::before,
        .avatar-hair::after {
            content: '';
            position: absolute;
            width: 22px;
            height: 28px;
            background: #222;
            border-radius: 50%;
        }
        .avatar-hair::before { left: -12px; top: 8px; }
        .avatar-hair::after { right: -12px; top: 8px; }

        .avatar-face {
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 42px;
            background: #f5d5c8;
            border-radius: 50%;
        }

        .avatar-eyes {
            position: absolute;
            top: 12px;
            width: 100%;
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .eye {
            width: 6px;
            height: 6px;
            background: #333;
            border-radius: 50%;
        }

        .avatar-mouth {
            position: absolute;
            bottom: 8px;
            left: 50%;
            transform: translateX(-50%);
            width: 14px;
            height: 4px;
            background: #333;
            border-radius: 2px;
        }

        .avatar-body {
            width: 60px;
            height: 35px;
            background: #9b7fd6;
            border-radius: 30px 30px 0 0;
            margin: 3px auto 0;
        }

        .brand-name {
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 2px;
            text-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-top: 10px;
        }

        /* --- RESPONSIVE CARD --- */
        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            
            /* Mobile Default Dimensions */
            width: 100%;
            padding: 24px 20px;
            margin-bottom: 20px;
            transition: padding 0.3s ease, max-width 0.3s ease;
        }

        /* Tablet (iPad, large phones landscape) */
        @media (min-width: 600px) {
            .glass-card {
                max-width: 400px;
                padding: 30px 40px;
                border-radius: 25px;
            }
        }

        /* Desktop (Laptops, large screens) */
        @media (min-width: 1024px) {
            .glass-card {
                max-width: 440px;
                padding: 40px 50px;
            }
        }

        /* --- FORM ELEMENTS --- */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: white;
            font-size: 14px;
            margin-bottom: 8px;
            font-weight: 500;
            padding-left: 4px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            height: 48px; /* Taller touch target for mobile */
            padding: 0 18px;
            border: none;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.95);
            font-size: 15px;
            color: #333;
            outline: none;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        input:focus {
            background: white;
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.3);
            transform: translateY(-1px);
        }

        /* Action Row (Remember me / Forgot) */
        .action-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 13px;
        }

        /* Break to new lines on very small phones */
        @media (max-width: 340px) {
            .action-row {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            cursor: pointer;
            user-select: none;
        }

        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            accent-color: #6b5b95;
            cursor: pointer;
        }

        .checkbox-label {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 400;
        }

        .forgot-link {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.2s;
            font-weight: 500;
        }
        .forgot-link:hover {
            color: white;
            text-decoration: underline;
        }

        /* Submit Button */
        .login-button {
            width: 100%;
            height: 50px;
            background: #2d2d2d;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .login-button:hover {
            background: #3d3d3d;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        }

        .login-button:active {
            transform: translateY(0);
        }

        /* Footer */
        .footer-links {
            text-align: center;
            margin-top: 25px;
            color: rgba(255,255,255,0.9);
            font-size: 14px;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
        }
        .footer-links a:hover { text-decoration: underline; }

        /* Messages */
        .error-msg {
            color: #ffcccc;
            font-size: 12px;
            margin-top: 6px;
            margin-left: 5px;
            display: block;
            font-weight: 500;
        }
        
        .status-msg {
            background: rgba(255,255,255,0.25);
            color: white;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .admin-link-outer {
            margin-top: 10px;
            text-align: center;
            padding-bottom: 20px; /* Safe space at bottom */
        }
        .admin-link-outer a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 13px;
            transition: color 0.2s;
        }
        .admin-link-outer a:hover { color: white; }

    </style>
</head>
<body>

    <div class="main-wrapper">
        
        <!-- Avatar Section (Responsive scaling) -->
        <div class="avatar-section">
            <div class="avatar-circle">
                <div class="avatar-image">
                    <div class="avatar-head">
                        <div class="avatar-hair"></div>
                        <div class="avatar-face">
                            <div class="avatar-eyes">
                                <div class="eye"></div>
                                <div class="eye"></div>
                            </div>
                            <div class="avatar-mouth"></div>
                        </div>
                    </div>
                    <div class="avatar-body"></div>
                </div>
            </div>
            <div class="brand-name">CAMPEASE</div>
        </div>

        <!-- Glass Card Form -->
        <div class="glass-card">
            
            <!-- Laravel Session Status -->
            @if (session('status'))
                <div class="status-msg">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="student@campus.edu">
                    @error('email')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                    @error('password')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="action-row">
                    <label class="checkbox-group" for="remember_me">
                        <input id="remember_me" type="checkbox" name="remember">
                        <span class="checkbox-label">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                    @endif
                </div>

                <!-- Login Button -->
                <button type="submit" class="login-button">Login</button>

                <!-- Footer Links -->
                <div class="footer-links">
                    Don't have an account? <a href="{{ route('register') }}">Register</a>
                </div>
            </form>
        </div>

        <div class="admin-link-outer">
            <a href="#">College Admin Login →</a>
        </div>

    </div>

</body>
</html>