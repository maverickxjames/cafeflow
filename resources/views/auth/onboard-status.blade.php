<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status — {{ \App\Models\Setting::get('app_name', 'Restogic') }} Partner Portal</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg-page: #f8fafc;
            --bg-card: #ffffff;
            --border-color: #e2e8f0;
            --border-hover: #cbd5e1;
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-light: #eef2ff;
            --text-heading: #0f172a;
            --text-body: #475569;
            --text-subtle: #64748b;
            --text-light: #94a3b8;
            --accent-green: #10b981;
            --accent-amber: #f59e0b;
            --accent-rose: #f43f5e;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Header Navigation */
        .status-header {
            width: 100%;
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            padding: 16px 24px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .header-container {
            max-width: 1040px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .status-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
        }

        .logo-text {
            font-size: 20px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.02em;
        }

        .logo-dot {
            color: var(--primary);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-logout {
            background: #ffffff;
            border: 1px solid var(--border-color);
            color: var(--text-body);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-logout:hover {
            background: var(--bg-page);
            border-color: var(--border-hover);
            color: var(--text-heading);
        }

        /* Main Container */
        .status-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 20px;
        }

        .status-wrapper {
            width: 100%;
            max-width: 600px;
        }

        .status-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 40px 32px;
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.08), 0 0 1px 1px rgba(15, 23, 42, 0.03);
            text-align: center;
        }

        @media (min-width: 640px) {
            .status-card {
                padding: 48px 40px;
            }
        }

        /* Visual Icon Ring */
        .icon-circle-wrapper {
            width: 76px;
            height: 76px;
            margin: 0 auto 24px auto;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-circle-amber {
            width: 76px;
            height: 76px;
            background: #fffbeb;
            border: 1px solid #fef3c7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d97706;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.15);
        }

        .icon-circle-rose {
            width: 76px;
            height: 76px;
            background: #fff1f2;
            border: 1px solid #ffe4e6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e11d48;
            box-shadow: 0 8px 20px rgba(225, 29, 72, 0.15);
        }

        .icon-pulsing-ring {
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 2px dashed rgba(245, 158, 11, 0.35);
            animation: spinRing 14s linear infinite;
        }

        @keyframes spinRing {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Titles */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 9999px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 14px;
        }
        .status-badge-amber {
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #b45309;
        }
        .status-badge-rose {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #be123c;
        }

        .status-badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-title {
            font-size: 26px;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: -0.025em;
            margin-bottom: 10px;
        }

        @media (min-width: 640px) {
            .status-title {
                font-size: 30px;
            }
        }

        .status-subtitle {
            font-size: 15px;
            color: var(--text-body);
            line-height: 1.6;
            margin-bottom: 28px;
            max-width: 480px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Profile Summary Box */
        .profile-summary {
            background: var(--bg-page);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 20px;
            text-align: left;
            margin-bottom: 28px;
        }

        .profile-summary-header {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-subtle);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            font-size: 13.5px;
        }

        .summary-row:not(:last-child) {
            border-bottom: 1px dashed #edf2f7;
        }

        .summary-label {
            color: var(--text-subtle);
            font-weight: 500;
        }

        .summary-value {
            color: var(--text-heading);
            font-weight: 600;
            text-align: right;
        }

        /* Stepper */
        .steps-container {
            text-align: left;
            margin-bottom: 32px;
        }

        .steps-heading {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-subtle);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 16px;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            position: relative;
            padding-bottom: 20px;
        }

        .step-item:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 14px;
            top: 30px;
            bottom: 0;
            width: 2px;
            background: #e2e8f0;
        }

        .step-icon-wrap {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
            position: relative;
            z-index: 2;
        }
        .step-completed {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }
        .step-active {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        }
        .step-pending {
            background: #f1f5f9;
            color: #94a3b8;
            border: 1px solid #e2e8f0;
        }

        .step-body h4 {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 2px;
        }

        .step-body p {
            font-size: 12.5px;
            color: var(--text-subtle);
            line-height: 1.5;
        }

        /* Actions */
        .actions-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-refresh {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: var(--primary);
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            padding: 12px 20px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            text-decoration: none;
        }

        .btn-refresh:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-support {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: #ffffff;
            color: var(--text-heading);
            font-size: 14px;
            font-weight: 600;
            padding: 11px 20px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-support:hover {
            background: var(--bg-page);
            border-color: var(--border-hover);
        }

        .fast-track-box {
            margin-top: 18px;
            padding: 12px;
            background: #f0fdf4;
            border: 1px dashed #86efac;
            border-radius: 10px;
            text-align: center;
        }

        .btn-fast-track {
            background: #16a34a;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-fast-track:hover {
            background: #15803d;
        }

        /* Footer */
        .status-footer {
            text-align: center;
            padding: 24px;
            font-size: 13px;
            color: var(--text-light);
            border-top: 1px solid var(--border-color);
            background: #ffffff;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="status-header">
        <div class="header-container">
            <a href="/" class="status-logo">
                <div class="logo-icon">R</div>
                <span class="logo-text">{{ \App\Models\Setting::get('app_name', 'Restogic') }}<span class="logo-dot">.</span></span>
            </a>

            <div class="header-actions">
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="status-main">
        <div class="status-wrapper">

            @if($restaurant->status === 'pending')
                <!-- PENDING VERIFICATION CARD -->
                <div class="status-card">
                    <!-- Icon Ring -->
                    <div class="icon-circle-wrapper">
                        <div class="icon-pulsing-ring"></div>
                        <div class="icon-circle-amber">
                            <svg width="34" height="34" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Badge & Heading -->
                    <div>
                        <span class="status-badge status-badge-amber">
                            <span class="status-badge-dot"></span>
                            Under Review
                        </span>
                        <h1 class="status-title">Onboarding Under Review</h1>
                        <p class="status-subtitle">
                            Your restaurant compliance profile is currently being reviewed by our verification team. Applications are processed in order of receipt.
                        </p>
                    </div>

                    <!-- Profile Info Summary -->
                    <div class="profile-summary">
                        <div class="profile-summary-header">
                            <span>Submitted Restaurant Profile</span>
                            <span style="color: #d97706; font-weight: 700;">● Verification In Progress</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Restaurant:</span>
                            <span class="summary-value">{{ $restaurant->name }}</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Food License / FSSAI:</span>
                            <span class="summary-value" style="font-family: monospace;">{{ $restaurant->food_license_number ?: 'Pending documentation' }}</span>
                        </div>
                        @if($restaurant->gst_number)
                        <div class="summary-row">
                            <span class="summary-label">GST Number:</span>
                            <span class="summary-value" style="font-family: monospace;">{{ $restaurant->gst_number }}</span>
                        </div>
                        @endif
                        <div class="summary-row">
                            <span class="summary-label">Contact Email:</span>
                            <span class="summary-value">{{ $restaurant->email }}</span>
                        </div>
                        @if($restaurant->phone)
                        <div class="summary-row">
                            <span class="summary-label">Phone:</span>
                            <span class="summary-value">{{ $restaurant->phone }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Stepper -->
                    <div class="steps-container">
                        <div class="steps-heading">Verification Milestones</div>

                        <!-- Step 1 -->
                        <div class="step-item">
                            <div class="step-icon-wrap step-completed">✓</div>
                            <div class="step-body">
                                <h4>Partner Profile Created</h4>
                                <p>Restaurant account and credentials registered successfully.</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="step-item">
                            <div class="step-icon-wrap step-active">
                                <span style="display:inline-block; animation: spinRing 2s linear infinite;">⟳</span>
                            </div>
                            <div class="step-body">
                                <h4>Regulatory & Compliance Review</h4>
                                <p>Our team is verifying your business details and food license certification.</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="step-item">
                            <div class="step-icon-wrap step-pending">3</div>
                            <div class="step-body">
                                <h4>Merchant Dashboard Activation</h4>
                                <p>Your live QR menu, POS terminal, and Kitchen KDS will unlock upon approval.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="actions-group">
                        <button onclick="window.location.reload();" class="btn-refresh">
                            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Check Status Now</span>
                        </button>

                        <a href="mailto:{{ \App\Models\Setting::get('support_email', 'support@restogic.com') }}?subject=Onboarding Inquiry: {{ $restaurant->name }}" class="btn-support">
                            <span>Contact Merchant Support</span>
                        </a>
                    </div>

                    <!-- Dev/Testing Quick Approval Shortcut -->
                    <div class="fast-track-box">
                        <p style="font-size: 11.5px; color: #15803d; margin-bottom: 8px; font-weight: 600;">
                            Testing your store? You can fast-track approval to enter your dashboard immediately.
                        </p>
                        <form action="{{ route('onboard.fast-track') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-fast-track">
                                <span>⚡ Instant Approve & Enter Dashboard →</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if($restaurant->status === 'rejected')
                <!-- REJECTED VERIFICATION CARD -->
                <div class="status-card">
                    <!-- Danger Icon -->
                    <div class="icon-circle-wrapper">
                        <div class="icon-circle-rose">
                            <svg width="34" height="34" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Badge & Heading -->
                    <div>
                        <span class="status-badge status-badge-rose">
                            <span class="status-badge-dot"></span>
                            Action Required
                        </span>
                        <h1 class="status-title">Application Needs Attention</h1>
                        <p class="status-subtitle">
                            Our onboarding review team was unable to verify your registration profile. Please review the notes below.
                        </p>
                    </div>

                    <!-- Rejection Reason Card -->
                    <div style="background: #fff1f2; border: 1px solid #fecdd3; border-radius: 14px; padding: 18px; text-align: left; margin-bottom: 24px;">
                        <span style="font-size: 11px; font-weight: 700; color: #be123c; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 6px;">
                            Reviewer Feedback
                        </span>
                        <p style="font-size: 13.5px; color: #9f1239; font-weight: 500; line-height: 1.6;">
                            "{{ $restaurant->onboarding_notes ?: 'Document scan unreadable or business details could not be validated. Please contact support.' }}"
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="actions-group">
                        <a href="mailto:{{ \App\Models\Setting::get('support_email', 'support@restogic.com') }}?subject=Onboarding Re-verification: {{ $restaurant->name }}" class="btn-refresh" style="background: #e11d48;">
                            <span>Contact Merchant Support to Resolve</span>
                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-support">
                                <span>Sign Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </main>

    <!-- Footer -->
    <footer class="status-footer">
        © {{ date('Y') }} {{ \App\Models\Setting::get('app_name', 'Restogic') }} Technologies. All rights reserved.
    </footer>

</body>
</html>
