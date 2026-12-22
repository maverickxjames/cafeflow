<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Onboard Partner — ' . \App\Models\Setting::get('app_name', 'Restogic') }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #f8fafc;
            --surface: #ffffff;
            --surface2: #f1f5f9;
            --border: #e2e8f0;
            --border2: #cbd5e1;
            --accent: #4f46e5;
            --accent-hover: #4338ca;
            --accent2: #6366f1;
            --accent-glow: rgba(79, 70, 229, 0.2);
            --text: #0f172a;
            --text-muted: #64748b;
            --text-dim: #475569;
            --green: #10b981;
            --green-light: #ecfdf5;
            --blue: #3b82f6;
            --radius: 20px;
            --radius-sm: 10px;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text-dim);
            overflow-x: hidden;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            -webkit-font-smoothing: antialiased;
        }

        /* CUSTOM ONBOARDING WIZARD STYLES */
        .onboard-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 48px 16px;
            background: var(--bg);
            position: relative;
            overflow: hidden;
            width: 100%;
        }

        .glow-1 {
            position: absolute;
            top: -10%;
            left: 20%;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.05) 0%, transparent 70%);
            pointer-events: none;
        }

        .glow-2 {
            position: absolute;
            bottom: -10%;
            right: 20%;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.05) 0%, transparent 70%);
            pointer-events: none;
        }

        .wizard-wrapper {
            width: 100%;
            max-width: 640px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        .wizard-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .wizard-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            text-decoration: none;
        }

        .wizard-logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #fff;
            font-size: 1.15rem;
            box-shadow: 0 4px 12px var(--accent-glow);
        }

        .wizard-logo-text {
            font-weight: 800;
            font-size: 1.45rem;
            letter-spacing: -0.025em;
            color: var(--text);
        }

        .wizard-logo-dot {
            color: var(--accent);
        }

        .wizard-title {
            font-weight: 800;
            font-size: 1.85rem;
            color: var(--text);
            margin-bottom: 8px;
            letter-spacing: -0.025em;
        }

        .wizard-subtitle {
            font-size: 0.95rem;
            color: var(--text-muted);
            line-height: 1.5;
            max-width: 500px;
            margin: 0 auto;
        }

        /* PROGRESS TRACKER */
        .progress-tracker {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
            padding: 0 24px;
        }

        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            position: relative;
        }

        .progress-step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 18px;
            left: 55%;
            width: 90%;
            height: 2px;
            background: var(--border);
            z-index: 1;
        }

        .progress-step.completed:not(:last-child)::after {
            background: var(--accent);
        }

        .step-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.88rem;
            background: #ffffff;
            border: 2px solid var(--border);
            color: var(--text-muted);
            transition: all 0.25s ease;
            position: relative;
            z-index: 2;
        }

        .progress-step.active .step-circle {
            background: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
            box-shadow: 0 4px 14px var(--accent-glow);
        }

        .progress-step.completed .step-circle {
            background: #ecfdf5;
            color: #059669;
            border-color: #a7f3d0;
        }

        .step-label {
            font-size: 0.78rem;
            margin-top: 8px;
            font-weight: 600;
            color: var(--text-muted);
            transition: color 0.25s ease;
        }

        .progress-step.active .step-label {
            color: var(--accent);
            font-weight: 700;
        }

        .progress-step.completed .step-label {
            color: var(--text);
        }

        /* WIZARD CARD */
        .wizard-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 36px 32px;
            box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.08), 0 0 1px 1px rgba(15, 23, 42, 0.02);
            width: 100%;
        }

        @media (min-width: 640px) {
            .wizard-card {
                padding: 44px 40px;
            }
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        @media (max-width: 600px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            background: #ffffff;
            border: 1px solid var(--border2);
            border-radius: var(--radius-sm);
            padding: 12px 14px;
            color: var(--text);
            font-family: inherit;
            font-size: 0.92rem;
            outline: none;
            transition: all 0.15s ease;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .form-help {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 5px;
        }

        .form-help span {
            color: var(--accent);
            font-weight: 600;
        }

        .error-message {
            color: #e11d48;
            font-size: 0.78rem;
            margin-top: 5px;
            font-weight: 600;
            display: block;
        }

        /* UPLOAD FIELD */
        .upload-area {
            width: 100%;
            background: var(--surface2);
            border: 2px dashed var(--border2);
            border-radius: var(--radius-sm);
            padding: 26px 20px;
            text-align: center;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }

        .upload-area:hover {
            border-color: var(--accent);
            background: #eef2ff;
        }

        .upload-area input[type="file"] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .upload-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .upload-icon {
            width: 36px;
            height: 36px;
            color: var(--text-muted);
            transition: color 0.2s;
        }

        .upload-area:hover .upload-icon {
            color: var(--accent);
        }

        .upload-success-text {
            color: var(--green);
            font-weight: 600;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .upload-loading {
            margin-top: 10px;
            font-size: 0.8rem;
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 600;
        }

        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid var(--accent);
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ACTIONS */
        .action-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            margin-top: 24px;
        }

        .btn-back {
            background: #ffffff;
            border: 1px solid var(--border2);
            color: var(--text-dim);
            padding: 11px 22px;
            border-radius: var(--radius-sm);
            font-size: 0.88rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-back:hover {
            background: var(--surface2);
            color: var(--text);
        }

        .btn-continue {
            background: var(--accent);
            border: none;
            color: #ffffff;
            padding: 12px 28px;
            border-radius: var(--radius-sm);
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px var(--accent-glow);
            transition: all 0.2s ease;
        }

        .btn-continue:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
        }

        .btn-continue:active {
            transform: translateY(0);
        }

        .btn-loader {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid #fff;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        /* SUCCESS CARD */
        .success-icon-wrap {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.15);
        }

        .info-panel {
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 22px;
            text-align: left;
            margin: 24px auto;
            max-width: 480px;
        }

        .info-panel h3 {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text);
            margin-bottom: 14px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 8px;
        }

        .info-step {
            display: flex;
            gap: 12px;
            margin-bottom: 14px;
        }

        .info-step:last-child {
            margin-bottom: 0;
        }

        .info-num {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid var(--border2);
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .info-text {
            font-size: 0.85rem;
            color: var(--text-dim);
            line-height: 1.5;
        }

        .info-text strong {
            color: var(--text);
        }

        .success-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 28px;
        }

        .btn-outline {
            background: #ffffff;
            border: 1px solid var(--border2);
            color: var(--text-dim);
            padding: 11px 22px;
            border-radius: var(--radius-sm);
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .btn-outline:hover {
            border-color: #94a3b8;
            color: var(--text);
        }

        .btn-solid {
            background: var(--accent);
            border: none;
            color: #ffffff;
            padding: 11px 24px;
            border-radius: var(--radius-sm);
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 4px 12px var(--accent-glow);
            transition: all 0.15s ease;
        }

        .btn-solid:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
        }
    </style>
    @livewireStyles
</head>
<body>
    
    {{ $slot }}

    @livewireScripts
</body>
</html>