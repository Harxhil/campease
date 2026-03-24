<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ config('app.name', 'CampEase') }} - Register</title>
    
    <!-- Alpine.js (Required for Role Logic) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- RESET & BASE --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #9b7fd6 0%, #8b6ec9 100%);
            min-height: 100vh;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .main-wrapper {
            width: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px 16px; /* Vertical padding for scrolling on long form */
        }

        /* --- AVATAR --- */
        .avatar-section {
            text-align: center;
            margin-bottom: 20px;
            transform: scale(0.85);
            transition: transform 0.3s ease;
        }

        @media (min-width: 768px) {
            .avatar-section { transform: scale(1); margin-bottom: 30px; }
        }

        .avatar-circle {
            width: 140px; /* Slightly smaller for reg page */
            height: 140px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .avatar-image { width: 80px; height: 80px; margin-bottom: 5px; position: relative; }
        
        /* Avatar CSS Art */
        .avatar-head { width: 60px; height: 60px; background: #333; border-radius: 50%; position: relative; margin: 0 auto 5px; }
        .avatar-hair { position: absolute; top: -6px; left: 50%; transform: translateX(-50%); width: 55px; height: 45px; background: #222; border-radius: 50% 50% 0 0; }
        .avatar-hair::before, .avatar-hair::after { content: ''; position: absolute; width: 18px; height: 24px; background: #222; border-radius: 50%; top: 6px; }
        .avatar-hair::before { left: -8px; } .avatar-hair::after { right: -8px; }
        .avatar-face { position: absolute; top: 40%; left: 50%; transform: translateX(-50%); width: 42px; height: 36px; background: #f5d5c8; border-radius: 50%; }
        .avatar-eyes { position: absolute; top: 10px; width: 100%; display: flex; justify-content: center; gap: 10px; }
        .eye { width: 5px; height: 5px; background: #333; border-radius: 50%; }
        .avatar-mouth { position: absolute; bottom: 6px; left: 50%; transform: translateX(-50%); width: 10px; height: 3px; background: #333; border-radius: 2px; }
        .avatar-body { width: 50px; height: 30px; background: #9b7fd6; border-radius: 30px 30px 0 0; margin: 0 auto; }

        .brand-name {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 2px;
            text-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* --- GLASS CARD --- */
        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            width: 100%;
            padding: 24px 20px;
            transition: all 0.3s ease;
        }

        @media (min-width: 600px) { .glass-card { max-width: 500px; padding: 30px 40px; } }
        @media (min-width: 1024px) { .glass-card { max-width: 600px; padding: 40px 50px; } }

        /* --- FORM ELEMENTS --- */
        .section-title {
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
            text-align: center;
        }
        .section-subtitle {
            color: rgba(255,255,255,0.8);
            font-size: 0.85rem;
            text-align: center;
            margin-top: -10px;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            gap: 15px;
        }
        
        @media (min-width: 600px) {
            .form-grid { grid-template-columns: 1fr 1fr; }
            .col-full { grid-column: span 2; }
        }

        label {
            display: block;
            color: white;
            font-size: 13px;
            margin-bottom: 6px;
            font-weight: 500;
            margin-left: 4px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="password"],
        select,
        textarea {
            width: 100%;
            height: 46px;
            padding: 0 16px;
            border: none;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.95);
            font-size: 14px;
            color: #333;
            outline: none;
            font-family: 'Poppins', sans-serif;
            transition: all 0.2s;
        }

        textarea { height: auto; padding: 12px 16px; resize: vertical; }

        input:focus, select:focus, textarea:focus {
            background: white;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
        }

        /* --- ROLE SELECTOR --- */
        .role-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
            margin-bottom: 25px;
        }

        .role-btn {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 12px;
            padding: 12px 5px;
            cursor: pointer;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .role-btn:hover { background: rgba(255,255,255,0.3); }

        .role-btn.active {
            background: #333;
            border-color: #333;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .role-icon { font-size: 24px; margin-bottom: 4px; }
        .role-text { font-size: 11px; font-weight: 600; text-transform: uppercase; }

        /* --- SUBMIT & LINKS --- */
        .register-btn {
            width: 100%;
            height: 50px;
            background: #2d2d2d;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .register-btn:hover { background: #3d3d3d; transform: translateY(-2px); }

        .footer-links {
            text-align: center;
            margin-top: 20px;
            color: rgba(255,255,255,0.9);
            font-size: 13px;
        }
        .footer-links a { color: white; text-decoration: none; font-weight: 600; }
        .footer-links a:hover { text-decoration: underline; }

        /* --- DYNAMIC SECTION --- */
        .dynamic-section {
            border-top: 1px solid rgba(255,255,255,0.2);
            margin-top: 15px;
            padding-top: 15px;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-header {
            color: white;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            opacity: 0.8;
        }

        .error-msg { color: #ffcccc; font-size: 11px; margin-top: 4px; margin-left: 4px; }
        
        .terms-wrap {
            display: flex;
            align-items: center;
            margin-top: 20px;
            color: white;
            font-size: 12px;
        }
        .terms-wrap input { width: 16px; height: 16px; margin-right: 8px; accent-color: #6b5b95; }
    </style>
</head>
<body>

    <div class="main-wrapper">
        
        <!-- Avatar Section -->
        <div class="avatar-section">
            <div class="avatar-circle">
                <div class="avatar-image">
                    <div class="avatar-head">
                        <div class="avatar-hair"></div>
                        <div class="avatar-face">
                            <div class="avatar-eyes">
                                <div class="eye"></div><div class="eye"></div>
                            </div>
                            <div class="avatar-mouth"></div>
                        </div>
                    </div>
                    <div class="avatar-body"></div>
                </div>
            </div>
            <div class="brand-name">Create Account</div>
        </div>

        <!-- Glass Card -->
        <div class="glass-card">
            
            <p class="section-subtitle">Join the CampEase Community</p>

            <!-- Alpine Data Scope -->
            <div x-data="{ role: 'vendor' }">
                
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- 1. Role Selection -->
                    <label style="text-align:center; margin-bottom:10px;">I am a...</label>
                    <div class="role-grid">
                        <!-- Vendor -->
                        <div class="role-btn" :class="role === 'vendor' ? 'active' : ''" @click="role = 'vendor'">
                            <span class="role-icon">🛍️</span>
                            <span class="role-text">Vendor</span>
                        </div>
                        <!-- Organizer -->
                        <div class="role-btn" :class="role === 'organizer' ? 'active' : ''" @click="role = 'organizer'">
                            <span class="role-icon">👨‍💼</span>
                            <span class="role-text">Organizer</span>
                        </div>
                        <!-- College -->
                        <div class="role-btn" :class="role === 'college_admin' ? 'active' : ''" @click="role = 'college_admin'">
                            <span class="role-icon">🎓</span>
                            <span class="role-text">College</span>
                        </div>
                    </div>
                    
                    <!-- Hidden Input for Role -->
                    <input type="hidden" name="role" :value="role">

                    <!-- 2. Common Fields -->
                    <div class="form-grid">
                        <!-- Full Name -->
                        <div class="col-full">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="John Doe">
                            @error('name') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-full">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com">
                            @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>

                        <!-- Phone -->
                        <div class="col-full">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="1234567890">
                            @error('phone') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="••••••••">
                            @error('password') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="••••••••">
                        </div>
                    </div>

                    <!-- 3. VENDOR SPECIFIC -->
                    <div x-show="role === 'vendor'" class="dynamic-section" style="display: none;">
                        <div class="section-header">Vendor Details</div>
                        <div class="form-grid">
                            <div class="col-full">
                                <label for="business_name">Business Name</label>
                                <input type="text" id="business_name" name="business_name" value="{{ old('business_name') }}" :required="role === 'vendor'" placeholder="My Shop">
                            </div>
                            
                            <div>
                                <label for="business_type">Business Type</label>
                                <select id="business_type" name="business_type" :required="role === 'vendor'">
                                    <option value="">Select Type</option>
                                    <option value="food">Food & Beverages</option>
                                    <option value="merchandise">Merchandise</option>
                                    <option value="services">Services</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div>
                                <label for="gst_number">GST No. (Optional)</label>
                                <input type="text" id="gst_number" name="gst_number" value="{{ old('gst_number') }}" placeholder="GST123...">
                            </div>
                        </div>
                    </div>

                    <!-- 4. COLLEGE SPECIFIC -->
                    <div x-show="role === 'college_admin'" class="dynamic-section" style="display: none;">
                        <div class="section-header">College Details</div>
                        <div class="form-grid">
                            <div class="col-full">
                                <label for="college_name">College Name</label>
                                <input type="text" id="college_name" name="college_name" value="{{ old('college_name') }}" :required="role === 'college_admin'" placeholder="Institute Name">
                            </div>
                            
                            <div class="col-full">
                                <label for="location">Location / City</label>
                                <input type="text" id="location" name="location" value="{{ old('location') }}" :required="role === 'college_admin'" placeholder="e.g. Vadodara">
                            </div>
                        </div>
                    </div>

                    <!-- 5. SHARED ADDRESS (Vendor or College) -->
                    <div x-show="role === 'vendor' || role === 'college_admin'" class="form-group" style="margin-top: 15px; display: none;">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="2" :required="role === 'vendor' || role === 'college_admin'" placeholder="Full Address...">{{ old('address') }}</textarea>
                    </div>

                    <!-- Terms -->
                    <div class="terms-wrap">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms" style="display:inline; margin:0;">I agree to the <a href="#" style="color:white; text-decoration:underline;">Terms & Conditions</a></label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="register-btn">Register</button>

                    <!-- Footer -->
                    <div class="footer-links">
                        Already have an account? <a href="{{ route('login') }}">Login here</a>
                    </div>

                </form>
            </div>
        </div>

    </div>

</body>
</html>