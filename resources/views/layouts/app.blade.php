<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'SmartHR') }}</title>

    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- Custom Premium Styles -->
    <style>
        :root {
            --smarthr-primary: #4f46e5;
            --smarthr-primary-dark: #4338ca;
            --smarthr-primary-light: #e0e7ff;
            --smarthr-secondary: #0ea5e9;
            --smarthr-success: #10b981;
            --smarthr-warning: #f59e0b;
            --smarthr-danger: #ef4444;
            --smarthr-dark: #0f172a;
            --smarthr-text: #334155;
            --smarthr-text-muted: #64748b;
            --smarthr-bg: #f8fafc;
            --smarthr-card-bg: #ffffff;
            --smarthr-border: #e2e8f0;
            --smarthr-sidebar-width: 260px;
            --smarthr-topbar-height: 70px;
            --smarthr-radius-sm: 8px;
            --smarthr-radius-md: 12px;
            --smarthr-radius-lg: 16px;
            --smarthr-shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --smarthr-shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --smarthr-shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
            --smarthr-shadow-hover: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.08);
            --smarthr-transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        h1, h2, h3, h4, h5, h6, .display-font {
            font-family: 'Outfit', sans-serif;
            color: var(--smarthr-dark);
            font-weight: 700;
        }

        body {
            background-color: var(--smarthr-bg);
            color: var(--smarthr-text);
            overflow-x: hidden;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* ========== Sidebar Layer ========== */
        .smarthr-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
            z-index: 1040;
            transition: var(--smarthr-transition);
            overflow-y: auto;
            overflow-x: hidden;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.15);
        }

        .smarthr-sidebar::-webkit-scrollbar {
            width: 3px;
        }
        .smarthr-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
        }

        .sidebar-brand {
            padding: 24px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            background: #0f172a;
            z-index: 10;
        }

        .sidebar-brand-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--smarthr-primary) 0%, #6366f1 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.35);
        }

        .sidebar-brand-text {
            color: #ffffff;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: -0.5px;
            font-family: 'Outfit', sans-serif;
            line-height: 1.1;
        }

        .sidebar-brand-text small {
            display: block;
            font-size: 11px;
            font-weight: 500;
            color: #a5b4fc;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .sidebar-nav {
            padding: 16px 8px;
        }

        .sidebar-nav-label {
            padding: 14px 16px 6px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(165, 180, 252, 0.45);
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border-radius: 10px;
            margin: 2px 8px;
            transition: var(--smarthr-transition);
        }

        .sidebar-nav-link i {
            font-size: 18px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
            transition: var(--smarthr-transition);
        }

        .sidebar-nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }

        .sidebar-nav-link:hover i {
            transform: translateX(2px);
            color: #ffffff;
        }

        .sidebar-nav-link.active {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.15), 0 4px 12px rgba(15, 23, 42, 0.15);
        }

        .sidebar-nav-link.active i {
            color: #a5b4fc;
        }

        /* ========== Topbar Layer ========== */
        .smarthr-topbar {
            position: fixed;
            top: 0;
            left: 260px;
            right: 0;
            height: 70px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px) saturate(180%);
            -webkit-backdrop-filter: blur(12px) saturate(180%);
            border-bottom: 1px solid var(--smarthr-border);
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            transition: var(--smarthr-transition);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .topbar-search {
            position: relative;
            width: 320px;
        }

        .topbar-search input {
            background: #f1f5f9;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 9px 12px 9px 40px;
            font-size: 13px;
            width: 100%;
            transition: var(--smarthr-transition);
            color: var(--smarthr-dark);
        }

        .topbar-search input::placeholder {
            color: #94a3b8;
        }

        .topbar-search input:focus {
            background: #ffffff;
            outline: none;
            border-color: var(--smarthr-primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .topbar-search i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
            pointer-events: none;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-btn {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            border: 1px solid var(--smarthr-border);
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--smarthr-text);
            cursor: pointer;
            transition: var(--smarthr-transition);
            position: relative;
        }

        .topbar-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: var(--smarthr-primary);
            transform: translateY(-1px);
            box-shadow: var(--smarthr-shadow-sm);
        }

        .topbar-btn .notification-dot {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 8px;
            height: 8px;
            background: var(--smarthr-danger);
            border-radius: 50%;
            border: 2px solid #ffffff;
            animation: pulse-dot 2s infinite;
        }

        @keyframes pulse-dot {
            0% { transform: scale(0.9); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.6; }
            100% { transform: scale(0.9); opacity: 1; }
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 14px 6px 6px;
            border: 1px solid var(--smarthr-border);
            background: #ffffff;
            border-radius: 12px;
            cursor: pointer;
            transition: var(--smarthr-transition);
        }

        .topbar-user:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            transform: translateY(-1px);
            box-shadow: var(--smarthr-shadow-sm);
        }

        .topbar-user img {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            object-fit: cover;
            box-shadow: var(--smarthr-shadow-sm);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .topbar-user-info {
            line-height: 1.25;
        }

        .topbar-user-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--smarthr-dark);
        }

        .topbar-user-role {
            font-size: 11px;
            color: var(--smarthr-text-muted);
            font-weight: 500;
        }

        /* ========== Main Workspace ========== */
        .smarthr-main {
            margin-left: 260px;
            margin-top: 70px;
            padding: 32px;
            min-height: calc(100vh - 70px);
            transition: var(--smarthr-transition);
            overflow-x: hidden;
        }

        /* ========== Page Titles & Breadcrumbs ========== */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            gap: 16px;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin: 0 0 6px 0;
        }

        .breadcrumb-custom {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 500;
            color: var(--smarthr-text-muted);
        }

        .breadcrumb-custom i {
            font-size: 14px;
        }

        .breadcrumb-custom a {
            color: var(--smarthr-primary);
            text-decoration: none;
            transition: var(--smarthr-transition);
        }

        .breadcrumb-custom a:hover {
            color: var(--smarthr-primary-dark);
            text-decoration: underline;
        }

        .breadcrumb-separator {
            color: #cbd5e1;
            font-size: 10px;
        }

        /* ========== Cards Design ========== */
        .smarthr-card {
            background: var(--smarthr-card-bg);
            border: 1px solid var(--smarthr-border);
            border-radius: var(--smarthr-radius-lg);
            padding: 24px;
            box-shadow: var(--smarthr-shadow-md);
            transition: var(--smarthr-transition);
            position: relative;
        }

        .smarthr-card:hover {
            box-shadow: var(--smarthr-shadow-hover);
        }

        /* Stat Cards */
        .stat-card {
            position: relative;
            overflow: hidden;
            border-left: 4px solid transparent;
        }

        .stat-card.primary { border-left-color: var(--smarthr-primary); }
        .stat-card.success { border-left-color: var(--smarthr-success); }
        .stat-card.warning { border-left-color: var(--smarthr-warning); }
        .stat-card.danger { border-left-color: var(--smarthr-danger); }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -24px;
            right: -24px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            opacity: 0.04;
            transition: var(--smarthr-transition);
        }

        .stat-card:hover::after {
            transform: scale(1.15);
            opacity: 0.07;
        }

        .stat-card.primary::after { background: var(--smarthr-primary); }
        .stat-card.success::after { background: var(--smarthr-success); }
        .stat-card.warning::after { background: var(--smarthr-warning); }
        .stat-card.danger::after { background: var(--smarthr-danger); }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: var(--smarthr-radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: var(--smarthr-shadow-sm);
        }

        .stat-icon.primary { background: #e0e7ff; color: var(--smarthr-primary); }
        .stat-icon.success { background: #d1fae5; color: var(--smarthr-success); }
        .stat-icon.warning { background: #fef3c7; color: var(--smarthr-warning); }
        .stat-icon.danger { background: #fee2e2; color: var(--smarthr-danger); }
        .stat-icon.info { background: #e0f2fe; color: var(--smarthr-secondary); }

        .stat-value {
            font-family: 'Outfit', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: var(--smarthr-dark);
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .stat-label {
            font-size: 13px;
            color: var(--smarthr-text-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        /* ========== Interactive Forms ========== */
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--smarthr-dark);
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border: 1px solid var(--smarthr-border);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            color: var(--smarthr-dark);
            transition: var(--smarthr-transition);
            background-color: #ffffff;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--smarthr-primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        /* Input Group Icons */
        .input-group {
            border-radius: 10px;
        }
        .input-group-text {
            background-color: #f8fafc;
            border-color: var(--smarthr-border);
            color: var(--smarthr-text-muted);
            padding: 10px 14px;
            font-size: 14px;
        }

        /* ========== Premium Buttons ========== */
        .btn {
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            transition: var(--smarthr-transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-smarthr {
            background: var(--smarthr-primary);
            color: #ffffff;
            border: 1px solid var(--smarthr-primary);
            box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
        }

        .btn-smarthr:hover {
            background: var(--smarthr-primary-dark);
            border-color: var(--smarthr-primary-dark);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .btn-smarthr-outline {
            background: transparent;
            color: var(--smarthr-primary);
            border: 1.5px solid var(--smarthr-primary);
        }

        .btn-smarthr-outline:hover {
            background: var(--smarthr-primary);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);
        }

        .btn-secondary {
            background-color: #f1f5f9;
            border-color: #f1f5f9;
            color: #334155;
        }

        .btn-secondary:hover {
            background-color: #e2e8f0;
            border-color: #e2e8f0;
            color: #0f172a;
        }

        /* ========== Tables Restructure ========== */
        .table-container {
            background: var(--smarthr-card-bg);
            border: 1px solid var(--smarthr-border);
            border-radius: var(--smarthr-radius-md);
            overflow: hidden;
            box-shadow: var(--smarthr-shadow-sm);
        }

        .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table th {
            background: #f8fafc !important;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--smarthr-text-muted);
            border-bottom: 2px solid var(--smarthr-border);
            border-top: none;
            padding: 16px 20px;
        }

        .table td {
            padding: 16px 20px;
            vertical-align: middle;
            font-size: 13.5px;
            border-bottom: 1px solid var(--smarthr-border);
            color: var(--smarthr-text);
        }

        .table tbody tr {
            transition: var(--smarthr-transition);
        }

        .table tbody tr:hover {
            background-color: rgba(79, 70, 229, 0.02) !important;
        }

        /* ========== Custom Badges ========== */
        .badge {
            font-size: 11px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 6px;
            letter-spacing: 0.3px;
        }
        
        .badge-success-subtle { background: #d1fae5; color: #065f46; }
        .badge-danger-subtle { background: #fee2e2; color: #991b1b; }
        .badge-warning-subtle { background: #fef3c7; color: #92400e; }
        .badge-info-subtle { background: #e0f2fe; color: #075985; }
        .badge-primary-subtle { background: #e0e7ff; color: #3730a3; }
        .badge-secondary-subtle { background: #f1f5f9; color: #475569; }
        .badge-dark-subtle { background: #cbd5e1; color: #1e293b; }

        /* ========== Empty State Illustrations ========== */
        .empty-state {
            padding: 48px 24px;
            text-align: center;
        }

        .empty-state-icon {
            font-size: 48px;
            color: #cbd5e1;
            margin-bottom: 16px;
            display: inline-flex;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #f1f5f9;
            align-items: center;
            justify-content: center;
        }

        .empty-state h5 {
            font-weight: 600;
            color: var(--smarthr-dark);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--smarthr-text-muted);
            max-width: 320px;
            margin: 0 auto 20px auto;
            font-size: 13px;
        }

        /* ========== Premium Toast Layer ========== */
        .smarthr-toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 360px;
            width: 100%;
        }

        .smarthr-toast {
            background: #ffffff;
            border-radius: var(--smarthr-radius-md);
            padding: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
            border-left: 4px solid var(--smarthr-primary);
            display: flex;
            align-items: flex-start;
            gap: 12px;
            animation: slide-in 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            transition: var(--smarthr-transition);
        }

        .smarthr-toast.success { border-left-color: var(--smarthr-success); }
        .smarthr-toast.danger { border-left-color: var(--smarthr-danger); }
        .smarthr-toast.warning { border-left-color: var(--smarthr-warning); }

        .toast-icon-wrapper {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
        }

        .success .toast-icon-wrapper { background: #d1fae5; color: var(--smarthr-success); }
        .danger .toast-icon-wrapper { background: #fee2e2; color: var(--smarthr-danger); }
        .warning .toast-icon-wrapper { background: #fef3c7; color: var(--smarthr-warning); }

        .toast-content {
            flex-grow: 1;
        }

        .toast-title {
            font-weight: 700;
            font-size: 13px;
            color: var(--smarthr-dark);
            margin-bottom: 2px;
        }

        .toast-message {
            font-size: 12px;
            color: var(--smarthr-text);
        }

        .toast-close {
            background: none;
            border: none;
            color: #cbd5e1;
            cursor: pointer;
            padding: 0;
            font-size: 16px;
            transition: var(--smarthr-transition);
        }

        .toast-close:hover {
            color: #94a3b8;
        }

        @keyframes slide-in {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fade-out {
            to { opacity: 0; transform: translateY(-10px); }
        }

        /* ========== Modal Styling ========== */
        .modal-content {
            border-radius: var(--smarthr-radius-lg);
            border: none;
            box-shadow: var(--smarthr-shadow-lg);
            overflow: hidden;
        }

        .modal-header {
            border-bottom: 1px solid var(--smarthr-border);
            padding: 20px 24px;
            background-color: #f8fafc;
        }

        .modal-title {
            font-weight: 700;
            font-size: 18px;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            border-top: 1px solid var(--smarthr-border);
            padding: 16px 24px;
            background-color: #f8fafc;
        }

        /* ========== Animations ========== */
        .fade-in {
            animation: fade-in-animation 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes fade-in-animation {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Tabs styling */
        .nav-tabs {
            border-bottom: 1px solid var(--smarthr-border);
            gap: 4px;
        }

        .nav-tabs .nav-link {
            border: none;
            border-radius: 8px 8px 0 0;
            color: var(--smarthr-text-muted);
            font-weight: 600;
            padding: 12px 18px;
            font-size: 13.5px;
            transition: var(--smarthr-transition);
            position: relative;
        }

        .nav-tabs .nav-link:hover {
            color: var(--smarthr-primary);
            background-color: #f8fafc;
        }

        .nav-tabs .nav-link.active {
            color: var(--smarthr-primary);
            background-color: transparent;
            font-weight: 700;
        }

        .nav-tabs .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background-color: var(--smarthr-primary);
            border-radius: 10px 10px 0 0;
        }

        /* ========== Responsive Collapse ========== */
        @media (max-width: 768px) {
            .smarthr-sidebar {
                left: -260px;
            }
            .smarthr-topbar {
                left: 0;
            }
            .smarthr-main {
                margin-left: 0;
                padding: 20px;
            }
            .smarthr-sidebar.show {
                left: 0;
            }
            .smarthr-sidebar.show ~ .smarthr-topbar {
                left: 260px;
            }
            .smarthr-sidebar.show ~ .smarthr-main {
                margin-left: 260px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Sidebar component -->
    <aside class="smarthr-sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon"><i class="bi bi-grid-3x3-gap-fill"></i></div>
            <div class="sidebar-brand-text">
                SmartHR
                <small>Troe System</small>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-nav-label">Main</div>
            <a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            @can('manage-departments')
            <div class="sidebar-nav-label">Organization</div>
            <a href="{{ route('departments.index') }}" class="sidebar-nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Departments
            </a>
            <a href="{{ route('designations.index') }}" class="sidebar-nav-link {{ request()->routeIs('designations.*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3"></i> Designations
            </a>
            @endcan

            @can('view-employees')
            <div class="sidebar-nav-label">People</div>
            <a href="{{ route('employees.index') }}" class="sidebar-nav-link {{ request()->routeIs('employees.index') || request()->routeIs('employees.show') || request()->routeIs('employees.create') || request()->routeIs('employees.edit') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Employees
            </a>
            <a href="{{ route('employees.id-cards.index') }}" class="sidebar-nav-link {{ request()->routeIs('employees.id-cards.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> ID Cards
            </a>
            @endcan

            @can('view-attendance')
            <div class="sidebar-nav-label">Attendance</div>
            <a href="{{ route('attendance.index') }}" class="sidebar-nav-link {{ request()->routeIs('attendance.index') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Attendance
            </a>
            <a href="{{ route('attendance.qr-scanner') }}" class="sidebar-nav-link {{ request()->routeIs('attendance.qr-scanner') ? 'active' : '' }}">
                <i class="bi bi-qr-code-scan"></i> QR Scanner
            </a>
            @endcan

            @can('apply-leave')
            <div class="sidebar-nav-label">Time Off</div>
            <a href="{{ route('leaves.index') }}" class="sidebar-nav-link {{ request()->routeIs('leaves.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-x"></i> Leave Requests
            </a>
            @endcan

            @can('view-payroll')
            <div class="sidebar-nav-label">Finance</div>
            <a href="{{ route('payroll.index') }}" class="sidebar-nav-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}">
                <i class="bi bi-cash-stack"></i> Payroll
            </a>
            @endcan

            @can('view-reports')
            <div class="sidebar-nav-label">Analytics</div>
            <a href="{{ route('reports.index') }}" class="sidebar-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i> Reports
            </a>
            @endcan
        </nav>
    </aside>

    <!-- Topbar component -->
    <header class="smarthr-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="topbar-btn d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-search d-none d-md-block">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search employee code, department, features...">
            </div>
        </div>

        <div class="topbar-actions">
            <button class="topbar-btn" title="Notifications">
                <i class="bi bi-bell"></i>
                <span class="notification-dot"></span>
            </button>

            <div class="dropdown">
                <div class="topbar-user" data-bs-toggle="dropdown">
                    <img src="{{ auth()->user()->avatar_url }}" alt="avatar">
                    <div class="topbar-user-info d-none d-md-block">
                        <div class="topbar-user-name">{{ auth()->user()->name }}</div>
                        <div class="topbar-user-role">{{ auth()->user()->roles->first()?->name ?? 'User' }}</div>
                    </div>
                    <i class="bi bi-chevron-down ms-1" style="font-size: 11px; color: var(--smarthr-text-muted)"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-light">
                    <li>
                        <div class="px-3 py-2 border-bottom">
                            <div class="fw-bold text-dark" style="font-size: 13.5px;">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size: 11.5px;">{{ auth()->user()->email }}</div>
                        </div>
                    </li>
                    <li><a class="dropdown-item" href="{{ route('password.change') }}"><i class="bi bi-shield-lock me-2"></i>Change Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Main Content Workspace -->
    <main class="smarthr-main fade-in">
        <!-- Toast and Alerts Container -->
        <div class="smarthr-toast-container" id="toastContainer"></div>

        @if(session('success'))
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    showPremiumToast("{{ session('success') }}", "success");
                });
            </script>
        @endif

        @if(session('error'))
            <script>
                window.addEventListener('DOMContentLoaded', () => {
                    showPremiumToast("{{ session('error') }}", "danger");
                });
            </script>
        @endif

        @yield('content')
    </main>

    <!-- Essential Javascript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js"></script>

    <script>
        // Setup JQuery AJAX CSRF
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // Premium Toast Notification System
        function showPremiumToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            if (!container) return;

            const title = type === 'success' ? 'Success' : (type === 'danger' ? 'Error' : 'Notification');
            const icon = type === 'success' ? 'bi-check-lg' : (type === 'danger' ? 'bi-x-lg' : 'bi-info-lg');

            const toast = document.createElement('div');
            toast.className = `smarthr-toast ${type}`;
            toast.innerHTML = `
                <div class="toast-icon-wrapper">
                    <i class="bi ${icon}"></i>
                </div>
                <div class="toast-content">
                    <div class="toast-title">${title}</div>
                    <div class="toast-message">${message}</div>
                </div>
                <button class="toast-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            `;

            container.appendChild(toast);

            // Auto dismiss toast after 4.5 seconds
            setTimeout(() => {
                toast.style.animation = 'fade-out 0.3s forwards';
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 4500);
        }

        // Global Toast Hook
        window.showToast = showPremiumToast;
    </script>

    @stack('scripts')
</body>
</html>
