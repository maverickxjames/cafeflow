<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);padding:24px;position:relative;overflow:hidden;font-family:'Inter','Segoe UI',sans-serif;">

    <style>
        input[type="text"], input[type="email"], input[type="password"], input[type="number"], input[type="search"], input[type="tel"], input[type="url"], input[type="date"], input[type="time"], input[type="datetime-local"], select, textarea{
            padding: 14px 4px 14px 44px !important;
        }
    </style>

    {{-- Animated Background Elements --}}
    <div style="position:absolute;inset:0;overflow:hidden;pointer-events:none;">
        <div style="position:absolute;top:-120px;right:-120px;width:400px;height:400px;background:radial-gradient(circle,rgba(249,115,22,0.15),transparent 70%);border-radius:50%;"></div>
        <div style="position:absolute;bottom:-80px;left:-80px;width:300px;height:300px;background:radial-gradient(circle,rgba(168,85,247,0.12),transparent 70%);border-radius:50%;"></div>
        <div style="position:absolute;top:40%;left:50%;width:500px;height:500px;background:radial-gradient(circle,rgba(59,130,246,0.08),transparent 70%);border-radius:50%;transform:translate(-50%,-50%);"></div>
        {{-- Grid pattern --}}
        <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.03) 1px, transparent 1px);background-size:60px 60px;"></div>
    </div>

    {{-- Login Card --}}
    <div style="position:relative;width:100%;max-width:440px;z-index:10;">

        {{-- Logo & Branding --}}
        <div style="text-align:center;margin-bottom:36px;">
            <div style="display:inline-flex;align-items:center;justify-content:center;width:64px;height:64px;background:linear-gradient(135deg,#f97316,#ea580c);border-radius:18px;margin-bottom:20px;box-shadow:0 8px 32px rgba(249,115,22,0.3);">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 8h1a4 4 0 1 1 0 8h-1"/>
                    <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/>
                    <line x1="6" y1="2" x2="6" y2="4"/>
                    <line x1="10" y1="2" x2="10" y2="4"/>
                    <line x1="14" y1="2" x2="14" y2="4"/>
                </svg>
            </div>
            <h1 style="font-size:28px;font-weight:800;color:#f8fafc;letter-spacing:-0.5px;margin:0 0 8px 0;">Welcome Back</h1>
            <p style="font-size:15px;color:#94a3b8;font-weight:400;margin:0;">Sign in to your {{ \App\Models\Setting::get('app_name', 'Restogic') }} dashboard</p>
        </div>

        {{-- Card --}}
        <div style="background:rgba(30,41,59,0.7);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border:1px solid rgba(148,163,184,0.1);border-radius:24px;padding:36px;box-shadow:0 25px 50px rgba(0,0,0,0.25);">
            <form wire:submit.prevent="login">

                {{-- Email Field --}}
                <div style="margin-bottom:20px;">
                    <label for="email" style="display:block;font-size:13px;font-weight:600;color:#cbd5e1;margin-bottom:8px;letter-spacing:0.3px;">Email Address</label>
                    <div style="position:relative;">
                        <div style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#64748b;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        </div>
                        <input wire:model="email" id="email" type="email" autocomplete="email" required placeholder="you@example.com"
                            style="width:100%;padding:14px 4px 14px 44px;background:rgba(15,23,42,0.6);border:1.5px solid rgba(148,163,184,0.15);border-radius:14px;color:#f1f5f9;font-size:15px;font-family:inherit;outline:none;transition:all 0.2s;box-sizing:border-box;"
                            onfocus="this.style.borderColor='rgba(249,115,22,0.6)';this.style.boxShadow='0 0 0 3px rgba(249,115,22,0.1)'"
                            onblur="this.style.borderColor='rgba(148,163,184,0.15)';this.style.boxShadow='none'">
                    </div>
                    @error('email') <div style="color:#f87171;font-size:13px;margin-top:6px;font-weight:500;display:flex;align-items:center;gap:4px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </div> @enderror
                </div>

                {{-- Password Field --}}
                <div style="margin-bottom:24px;">
                    <label for="password" style="display:block;font-size:13px;font-weight:600;color:#cbd5e1;margin-bottom:8px;letter-spacing:0.3px;">Password</label>
                    <div style="position:relative;">
                        <div style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#64748b;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <input wire:model="password" id="password" type="password" autocomplete="current-password" required placeholder="Enter your password"
                            style="width:100%;padding:14px 14px 14px 44px;background:rgba(15,23,42,0.6);border:1.5px solid rgba(148,163,184,0.15);border-radius:14px;color:#f1f5f9;font-size:15px;font-family:inherit;outline:none;transition:all 0.2s;box-sizing:border-box;"
                            onfocus="this.style.borderColor='rgba(249,115,22,0.6)';this.style.boxShadow='0 0 0 3px rgba(249,115,22,0.1)'"
                            onblur="this.style.borderColor='rgba(148,163,184,0.15)';this.style.boxShadow='none'">
                    </div>
                    @error('password') <div style="color:#f87171;font-size:13px;margin-top:6px;font-weight:500;">{{ $message }}</div> @enderror
                </div>

                {{-- Remember Me --}}
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;user-select:none;">
                        <input wire:model="remember" id="remember-me" type="checkbox"
                            style="width:18px;height:18px;accent-color:#f97316;border-radius:4px;cursor:pointer;">
                        <span style="font-size:14px;color:#94a3b8;font-weight:500;">Remember me</span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <button type="submit"
                    style="width:100%;padding:16px;background:linear-gradient(135deg,#f97316,#ea580c);color:white;border:none;border-radius:14px;font-size:16px;font-weight:700;cursor:pointer;font-family:inherit;transition:all 0.2s;box-shadow:0 4px 16px rgba(249,115,22,0.3);letter-spacing:0.2px;position:relative;overflow:hidden;"
                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(249,115,22,0.4)'"
                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px rgba(249,115,22,0.3)'">
                    <span wire:loading.remove>
                        →  Sign In
                    </span>
                    <span wire:loading>
                        ⟳ Signing in...
                    </span>
                </button>
            </form>
        </div>

        {{-- Footer --}}
        <div style="text-align:center;margin-top:28px;">
            <p style="font-size:13px;color:#475569;">
                Powered by <span style="font-weight:700;color:#f97316;">{{ \App\Models\Setting::get('app_name', 'Restogic') }}</span> · Restaurant Management
            </p>
        </div>
    </div>

    <style>
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        input::placeholder {
            color: #475569 !important;
        }
    </style>
</div>
