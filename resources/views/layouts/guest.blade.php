<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'TaskAI Manager') }} — @yield('title', 'Login')</title>
    <meta name="description" content="AI-powered task management system.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #111827 50%, #1a1f2e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .auth-container {
            width: 100%;
            max-width: 440px;
        }

        .auth-logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .auth-logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #4f7bff 0%, #7c3aed 100%);
            border-radius: 18px;
            margin-bottom: 16px;
            font-size: 1.8rem;
            box-shadow: 0 8px 32px rgba(79, 123, 255, 0.35);
        }

        .auth-logo-text {
            font-size: 1.6rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .auth-logo-sub {
            font-size: 0.85rem;
            color: #9ca3af;
            margin-top: 4px;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 36px;
            backdrop-filter: blur(20px);
        }

        .auth-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
        }

        .auth-subtitle {
            font-size: 0.85rem;
            color: #9ca3af;
            margin-bottom: 28px;
        }

        .form-group { margin-bottom: 18px; }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #d1d5db;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-input {
            width: 100%;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            color: #ffffff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input:focus {
            border-color: #4f7bff;
            box-shadow: 0 0 0 3px rgba(79, 123, 255, 0.2);
        }
        .form-input::placeholder { color: #6b7280; }

        .form-error {
            font-size: 0.78rem;
            color: #f87171;
            margin-top: 4px;
        }

        .form-checkbox-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .form-checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #d1d5db;
            cursor: pointer;
        }

        .form-checkbox-label input[type="checkbox"] {
            accent-color: #4f7bff;
            width: 15px;
            height: 15px;
        }

        .form-link {
            font-size: 0.85rem;
            color: #4f7bff;
            text-decoration: none;
            font-weight: 500;
        }
        .form-link:hover { color: #7ba3ff; text-decoration: underline; }

        .btn-auth {
            width: 100%;
            background: linear-gradient(135deg, #4f7bff 0%, #7c3aed 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 13px 24px;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: opacity 0.2s, transform 0.1s;
            letter-spacing: 0.02em;
        }
        .btn-auth:hover { opacity: 0.92; transform: translateY(-1px); }
        .btn-auth:active { transform: translateY(0); }

        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 0.85rem;
            color: #9ca3af;
        }

        .auth-footer a {
            color: #4f7bff;
            text-decoration: none;
            font-weight: 600;
        }
        .auth-footer a:hover { text-decoration: underline; }

        .demo-credentials {
            background: rgba(79, 123, 255, 0.08);
            border: 1px solid rgba(79, 123, 255, 0.2);
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 20px;
        }
        .demo-credentials p {
            font-size: 0.78rem;
            color: #93c5fd;
            line-height: 1.6;
        }
        .demo-credentials strong { color: #bfdbfe; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-logo">
            <div class="auth-logo-icon">🤖</div>
            <div class="auth-logo-text">TaskAI Manager</div>
            <div class="auth-logo-sub">AI-Powered Task Management</div>
        </div>

        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
