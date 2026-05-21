<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') — SmartHR</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --smarthr-primary: #4f46e5;
            --smarthr-primary-dark: #4338ca;
            --smarthr-dark: #0f172a;
            --smarthr-text: #334155;
            --smarthr-text-muted: #64748b;
            --smarthr-border: #e2e8f0;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 10% 20%, #1e1b4b 0%, #0f172a 100%);
            position: relative;
            overflow: hidden;
            padding: 24px;
        }

        /* High-End Ambient Blur Background Elements */
        .ambient-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.15;
            z-index: 1;
            pointer-events: none;
        }

        .orb-1 {
            top: -10%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: #4f46e5;
        }

        .orb-2 {
            bottom: -10%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: #7c3aed;
        }

        .orb-3 {
            top: 40%;
            left: 50%;
            width: 300px;
            height: 300px;
            background: #0ea5e9;
            opacity: 0.08;
        }

        /* Glassmorphic Login Container */
        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(16px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            width: 440px;
            padding: 40px;
            z-index: 2;
            position: relative;
            animation: card-appear 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes card-appear {
            from { opacity: 0; transform: translateY(20px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .auth-brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .auth-brand-icon {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            box-shadow: 0 8px 16px rgba(79, 70, 229, 0.3);
        }

        .auth-brand-icon i {
            color: #ffffff;
            font-size: 24px;
        }

        .auth-brand h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--smarthr-dark);
            margin: 0;
            letter-spacing: -0.5px;
        }

        .auth-brand p {
            font-size: 13.5px;
            color: var(--smarthr-text-muted);
            margin: 6px 0 0;
            font-weight: 500;
        }

        .form-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--smarthr-dark);
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            border: 1px solid var(--smarthr-border);
            color: var(--smarthr-dark);
            background-color: #ffffff;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--smarthr-primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        .input-group-text {
            background-color: #f8fafc;
            border-color: var(--smarthr-border);
            color: var(--smarthr-text-muted);
            border-radius: 10px;
            padding: 10px 14px;
        }

        .btn-login {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            width: 100%;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .btn-login:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: var(--smarthr-text-muted);
            font-weight: 500;
        }

        /* Alert formatting */
        .alert {
            border-radius: 10px;
            border: none;
            font-size: 13px;
            padding: 10px 14px;
        }
    </style>
</head>
<body>

    <!-- Blurred Ambient Spots -->
    <div class="ambient-orb orb-1"></div>
    <div class="ambient-orb orb-2"></div>
    <div class="ambient-orb orb-3"></div>

    <!-- Centered Card -->
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
