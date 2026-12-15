<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') — {{ $brand['name'] }} Admin</title>

    <link rel="icon" href="{{ $brand['favicon'] }}">
    <link rel="icon" type="image/svg+xml" href="{{ $brand['favicon'] }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="shortcut icon" href="{{ $brand['favicon'] }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#0b0f19">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    
    @stack('styles')

    <style>
        #product-form-content > .tab-pane:not(.active) { display: none !important; }
        #product-form-content > .tab-pane.active { display: block !important; }

        :root {
            --admin-accent: {{ $brand['accent_color'] }};
            --admin-primary: {{ $brand['primary_color'] }};
            --admin-primary-hover: {{ $brand['primary_color'] }};
            --dark-bg: #0b0f19;
            --dark-surface: #111827;
            --dark-card: #151d2e;
            --dark-border: rgba(148, 163, 184, 0.14);
            --light-bg: #f1f5f9;
            --light-surface: #ffffff;
            --light-card: #ffffff;
            --light-border: #e2e8f0;
            --sidebar-width: 264px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--dark-bg);
            color: #e2e8f0;
            overflow-x: hidden;
            font-size: 0.9rem;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        [data-bs-theme="light"] body {
            background-color: var(--light-bg);
            color: #0f172a;
        }

        h1, h2, h3, h4, h5, h6, .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.015em;
        }

        .font-monospace { font-family: 'JetBrains Mono', monospace !important; }

        .wrapper {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--dark-surface);
            border-right: 1px solid var(--dark-border);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        [data-bs-theme="light"] .sidebar {
            background-color: var(--light-surface);
            border-right: 1px solid var(--light-border);
        }

        .sidebar .logo-area {
            height: 68px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--dark-border);
            flex-shrink: 0;
        }

        [data-bs-theme="light"] .sidebar .logo-area {
            border-bottom: 1px solid var(--light-border);
        }

        .brand-mark {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-mark-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: linear-gradient(135deg, #2563eb 0%, #38bdf8 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
            flex-shrink: 0;
        }

        .brand-mark-text {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: 0.06em;
            color: #f8fafc;
        }

        [data-bs-theme="light"] .brand-mark-text {
            color: #0f172a;
        }

        .brand-badge {
            font-size: 0.6rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            background: rgba(56, 189, 248, 0.14);
            color: var(--admin-accent);
            border: 1px solid rgba(56, 189, 248, 0.3);
            letter-spacing: 0.08em;
        }

        .sidebar-nav-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 12px 0 24px;
        }

        .sidebar-nav-scroll::-webkit-scrollbar { width: 5px; }
        .sidebar-nav-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.2); border-radius: 4px; }

        .sidebar-header {
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 16px 20px 6px;
            display: block;
            white-space: nowrap;
        }

        .sidebar .nav-item {
            padding: 2px 12px;
        }

        .sidebar .nav-link {
            color: #94a3b8;
            padding: 9px 14px;
            border-radius: 8px;
            transition: all 0.18s ease;
            display: flex;
            align-items: center;
            font-weight: 500;
            font-size: 0.86rem;
            white-space: nowrap;
            position: relative;
        }

        [data-bs-theme="light"] .sidebar .nav-link {
            color: #475569;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(56, 189, 248, 0.08);
            color: #f8fafc;
        }

        [data-bs-theme="light"] .sidebar .nav-link:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }

        .sidebar .nav-link.active {
            background: linear-gradient(90deg, rgba(37, 99, 235, 0.2) 0%, rgba(56, 189, 248, 0.08) 100%);
            color: #38bdf8;
            font-weight: 600;
            border: 1px solid rgba(56, 189, 248, 0.22);
        }

        [data-bs-theme="light"] .sidebar .nav-link.active {
            background: #eff6ff;
            color: #2563eb;
            border-color: #bfdbfe;
        }

        .sidebar .nav-link i {
            margin-right: 11px;
            font-size: 0.92rem;
            width: 18px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-footer {
            padding: 12px 14px;
            border-top: 1px solid var(--dark-border);
            flex-shrink: 0;
        }

        [data-bs-theme="light"] .sidebar-footer {
            border-top: 1px solid var(--light-border);
        }

        /* ── Main Content & Header ── */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .header {
            height: 68px;
            background-color: rgba(17, 24, 39, 0.88);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--dark-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 999;
            flex-shrink: 0;
        }

        [data-bs-theme="light"] .header {
            background-color: rgba(255, 255, 255, 0.92);
            border-bottom: 1px solid var(--light-border);
        }

        .content-area {
            padding: 26px 28px;
            flex: 1;
        }

        /* ── Cards & Surfaces ── */
        .card {
            background-color: var(--dark-card) !important;
            border: 1px solid var(--dark-border) !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.18) !important;
            margin-bottom: 24px;
        }

        [data-bs-theme="light"] .card {
            background-color: var(--light-card) !important;
            border: 1px solid var(--light-border) !important;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.05) !important;
        }

        .card.bg-dark {
            background-color: var(--dark-card) !important;
        }
        [data-bs-theme="light"] .card.bg-dark,
        [data-bs-theme="light"] .card.bg-dark.text-white {
            background-color: var(--light-card) !important;
            color: #0f172a !important;
        }
        [data-bs-theme="light"] .card.bg-dark .text-white-50 {
            color: #64748b !important;
        }

        .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid var(--dark-border) !important;
            padding: 16px 22px;
            font-weight: 600;
        }

        [data-bs-theme="light"] .card-header {
            border-bottom: 1px solid var(--light-border) !important;
        }

        .card-body { padding: 22px; }

        /* ── Accent & Semantic Helpers ── */
        .text-gold { color: #38bdf8 !important; }
        .text-gold-light { color: #e2e8f0 !important; }
        [data-bs-theme="light"] .text-gold { color: #2563eb !important; }
        [data-bs-theme="light"] .text-gold-light { color: #1e293b !important; }

        .btn-primary {
            background-color: var(--admin-primary);
            border-color: var(--admin-primary);
            color: #ffffff;
            font-weight: 600;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--admin-primary-hover);
            border-color: var(--admin-primary-hover);
            color: #ffffff;
        }

        .btn-outline-sky {
            border: 1px solid rgba(56, 189, 248, 0.4);
            color: #38bdf8;
            background: transparent;
            font-weight: 600;
        }
        .btn-outline-sky:hover {
            background: rgba(56, 189, 248, 0.14);
            border-color: #38bdf8;
            color: #f8fafc;
        }
        [data-bs-theme="light"] .btn-outline-sky {
            border-color: #2563eb;
            color: #2563eb;
        }
        [data-bs-theme="light"] .btn-outline-sky:hover {
            background: #2563eb;
            color: #ffffff;
        }

        .theme-toggle-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: 1px solid var(--dark-border);
            background: rgba(148, 163, 184, 0.08);
            color: #cbd5e1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .theme-toggle-btn:hover {
            border-color: var(--admin-accent);
            color: var(--admin-accent);
        }
        [data-bs-theme="light"] .theme-toggle-btn {
            border-color: var(--light-border);
            background: #f8fafc;
            color: #475569;
        }

        /* ── Tables & DataTables Polish ── */
        .table {
            --bs-table-bg: transparent;
            --bs-table-hover-bg: rgba(56, 189, 248, 0.04);
            font-size: 0.86rem;
        }
        .table thead th {
            font-size: 0.73rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 700;
            color: #94a3b8;
            border-bottom: 1px solid var(--dark-border) !important;
            padding: 12px 14px;
            background-color: rgba(15, 23, 42, 0.65) !important;
        }
        [data-bs-theme="light"] .table thead th {
            color: #475569;
            background-color: #f8fafc !important;
            border-bottom: 1px solid var(--light-border) !important;
        }
        .table tbody td {
            padding: 13px 14px;
            border-bottom: 1px solid var(--dark-border);
            vertical-align: middle;
        }
        [data-bs-theme="light"] .table tbody td {
            border-bottom: 1px solid var(--light-border);
        }

        .dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
            background-color: var(--admin-primary);
            border-color: var(--admin-primary);
            color: #ffffff;
        }
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border-radius: 8px;
            border: 1px solid var(--dark-border);
            padding: 5px 10px;
        }

        /* ── Forms, Contrast Tokens & SaaS Subpanels ── */
        :root, [data-bs-theme="dark"] {
            --jyc-subpanel-bg: rgba(15, 23, 42, 0.78);
            --jyc-subpanel-border: rgba(148, 163, 184, 0.24);
            --jyc-heading: #f8fafc;
            --jyc-label: #e2e8f0;
            --jyc-hint: #cbd5e1;
            --jyc-accent-text: #38bdf8;
            --jyc-input-bg: #0b1220;
            --jyc-input-border: rgba(148, 163, 184, 0.30);
            --jyc-input-text: #f8fafc;
            --jyc-placeholder: #94a3b8;
            --jyc-chip-bg: #1e293b;
            --jyc-chip-border: rgba(148, 163, 184, 0.36);
            --jyc-chip-text: #f1f5f9;
        }
        [data-bs-theme="light"] {
            --jyc-subpanel-bg: #f8fafc;
            --jyc-subpanel-border: #cbd5e1;
            --jyc-heading: #0f172a;
            --jyc-label: #1e293b;
            --jyc-hint: #475569;
            --jyc-accent-text: #0284c7;
            --jyc-input-bg: #ffffff;
            --jyc-input-border: #cbd5e1;
            --jyc-input-text: #0f172a;
            --jyc-placeholder: #64748b;
            --jyc-chip-bg: #ffffff;
            --jyc-chip-border: #cbd5e1;
            --jyc-chip-text: #1e293b;
        }

        .content-area h1, .content-area h2, .content-area h3,
        .content-area h4, .content-area h5, .content-area h6 {
            color: var(--jyc-heading);
        }
        .form-label, .form-check-label {
            color: var(--jyc-label);
        }
        .content-area .text-muted,
        .admin-hint {
            color: var(--jyc-hint) !important;
        }
        .admin-accent-icon,
        .admin-accent-text {
            color: var(--jyc-accent-text) !important;
        }
        .content-area .btn-outline-secondary {
            color: var(--jyc-chip-text);
            border-color: var(--jyc-chip-border);
            background-color: transparent;
        }
        .content-area .btn-outline-secondary:hover {
            background-color: var(--jyc-chip-bg);
            border-color: var(--admin-accent);
            color: var(--jyc-heading);
        }

        .form-control, .form-select {
            border-radius: 8px;
            background-color: var(--jyc-input-bg) !important;
            color: var(--jyc-input-text) !important;
            border: 1px solid var(--jyc-input-border) !important;
            font-size: 0.88rem;
        }
        .form-control::placeholder {
            color: var(--jyc-placeholder) !important;
            opacity: 1;
        }
        .input-group-text {
            background-color: var(--jyc-chip-bg) !important;
            color: var(--jyc-label) !important;
            border: 1px solid var(--jyc-input-border) !important;
            font-weight: 600;
        }
        .form-control:focus, .form-select:focus {
            border-color: #38bdf8 !important;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18);
        }

        /* ── SaaS Product Editor UI ── */
        .admin-editor-tabs {
            display: flex;
            flex-wrap: nowrap;
            gap: 6px;
            padding: 12px 16px;
            background: var(--jyc-subpanel-bg);
            border-bottom: 1px solid var(--jyc-subpanel-border);
        }
        .admin-editor-tabs .nav-link {
            border: 1px solid transparent !important;
            border-radius: 9px !important;
            color: var(--jyc-hint) !important;
            background: transparent;
            padding: 9px 15px !important;
            font-size: 0.84rem;
            font-weight: 600;
            transition: all 0.18s ease;
        }
        .admin-editor-tabs .nav-link:hover {
            color: var(--jyc-heading) !important;
            background: rgba(148, 163, 184, 0.12);
        }
        .admin-editor-tabs .nav-link.active {
            background: #2563eb !important;
            color: #ffffff !important;
            border-color: #2563eb !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28);
        }

        .admin-subpanel {
            background: var(--jyc-subpanel-bg);
            border: 1px solid var(--jyc-subpanel-border);
            border-radius: 12px;
            padding: 18px 20px;
        }
        .admin-subpanel-title {
            color: var(--jyc-heading);
            font-weight: 700;
            font-size: 0.92rem;
            margin-bottom: 0;
        }

        .size-chip-label {
            background-color: var(--jyc-chip-bg);
            color: var(--jyc-chip-text);
            border: 1px solid var(--jyc-chip-border);
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.15s ease;
        }
        .size-chip-label:hover {
            border-color: #38bdf8;
            color: var(--jyc-heading);
        }
        .btn-check:checked + .size-chip-label {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.32);
        }

        .quick-fill-chip {
            background-color: var(--jyc-chip-bg) !important;
            color: var(--jyc-chip-text) !important;
            border: 1px solid var(--jyc-chip-border) !important;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 500;
            padding: 2px 10px;
        }
        .quick-fill-chip:hover {
            border-color: #38bdf8 !important;
            color: var(--jyc-heading) !important;
        }

        .admin-media-card {
            background: var(--jyc-subpanel-bg) !important;
            border: 1px solid var(--jyc-subpanel-border) !important;
            border-radius: 12px !important;
            color: var(--jyc-label) !important;
        }
        .admin-switch-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 7px 10px;
            border-radius: 8px;
            transition: background-color 0.15s ease;
        }
        .admin-switch-row:hover {
            background: rgba(148, 163, 184, 0.08);
        }

        .admin-alert-danger {
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fecaca;
            border-radius: 12px;
        }
        [data-bs-theme="light"] .admin-alert-danger {
            background: #fef2f2;
            border-color: #fca5a5;
            color: #991b1b;
        }

        /* ── Shopify-Grade Product Studio Components ── */
        .jyc-studio-topbar {
            background: var(--jyc-subpanel-bg);
            border: 1px solid var(--jyc-subpanel-border);
            border-radius: 14px;
            padding: 16px 20px;
        }
        .jyc-jump-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .jyc-jump-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            background: var(--jyc-chip-bg);
            color: var(--jyc-label);
            border: 1px solid var(--jyc-chip-border);
            transition: all 0.16s ease;
        }
        .jyc-jump-pill:hover, .jyc-jump-pill.active {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }
        .jyc-studio-card-title {
            font-size: 0.96rem;
            font-weight: 700;
            color: var(--jyc-heading);
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 0;
        }
        .jyc-studio-icon-badge {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(37, 99, 235, 0.14);
            color: var(--jyc-accent-text);
            font-size: 0.84rem;
            flex-shrink: 0;
        }
        .jyc-dropzone {
            border: 2px dashed var(--jyc-chip-border);
            border-radius: 14px;
            background: var(--jyc-subpanel-bg);
            padding: 28px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }
        .jyc-dropzone:hover, .jyc-dropzone.is-dragover {
            border-color: #2563eb;
            background: rgba(37, 99, 235, 0.08);
        }
        .jyc-dropzone-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(37, 99, 235, 0.14);
            color: var(--jyc-accent-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
        .jyc-gender-switch {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            padding: 4px;
            background: var(--jyc-subpanel-bg);
            border: 1px solid var(--jyc-subpanel-border);
            border-radius: 10px;
        }
        .jyc-gender-btn {
            border: 0;
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 0.82rem;
            font-weight: 700;
            background: transparent;
            color: var(--jyc-hint);
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .jyc-gender-btn.active-men {
            background: #2563eb;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
        }
        .jyc-gender-btn.active-women {
            background: #e11d48;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(225, 29, 72, 0.3);
        }
        .jyc-serp-preview {
            background: var(--jyc-input-bg);
            border: 1px solid var(--jyc-subpanel-border);
            border-radius: 12px;
            padding: 14px 16px;
        }
        .jyc-serp-url {
            font-size: 0.76rem;
            color: #10b981;
            margin-bottom: 2px;
            word-break: break-all;
        }
        .jyc-serp-title {
            font-size: 1.02rem;
            font-weight: 600;
            color: #60a5fa;
            margin-bottom: 4px;
            line-height: 1.3;
        }
        [data-bs-theme="light"] .jyc-serp-title {
            color: #1d4ed8;
        }
        .jyc-serp-desc {
            font-size: 0.81rem;
            color: var(--jyc-hint);
            line-height: 1.45;
            margin-bottom: 0;
        }
        .jyc-live-preview-img {
            height: 195px;
            width: 100%;
            object-fit: cover;
            object-position: top center;
            background: #0f172a;
            border-radius: 10px;
        }
        .jyc-check-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            padding: 5px 0;
            color: var(--jyc-hint);
        }
        .jyc-check-item.is-ready {
            color: var(--jyc-heading);
        }

        .modal-content {
            background-color: var(--dark-card);
            color: var(--jyc-heading);
            border: 1px solid var(--jyc-subpanel-border);
            border-radius: 14px;
        }
        [data-bs-theme="light"] .modal-content {
            background-color: var(--light-card);
        }
        .modal-header, .modal-footer {
            border-color: var(--jyc-subpanel-border) !important;
        }

        /* ── Global Zero-Yellow & Light/Dark Readability Guards ── */
        .content-area .text-warning,
        .modal-content .text-warning {
            color: var(--jyc-accent-text) !important;
        }
        .content-area .btn-light .text-warning,
        .modal-content .btn-light .text-warning {
            color: #0284c7 !important;
        }
        .content-area .bg-warning,
        .modal-content .bg-warning {
            background-color: #2563eb !important;
            color: #ffffff !important;
        }
        .content-area .bg-warning[class*="bg-opacity-"],
        .modal-content .bg-warning[class*="bg-opacity-"] {
            background-color: rgba(37, 99, 235, 0.14) !important;
            color: var(--jyc-accent-text) !important;
        }
        [data-bs-theme="light"] .content-area .btn-light {
            background-color: #f1f5f9 !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
        }
        .content-area .bg-warning.text-dark,
        .modal-content .bg-warning.text-dark {
            color: #ffffff !important;
        }
        .content-area .btn-warning {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
        }
        .content-area .btn-outline-warning {
            color: var(--jyc-accent-text) !important;
            border-color: var(--jyc-accent-text) !important;
        }
        .content-area .btn-outline-warning:hover {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
        }

        .content-area .text-white-50,
        .modal-content .text-white-50 {
            color: var(--jyc-hint) !important;
        }
        [data-bs-theme="light"] .content-area .text-info,
        [data-bs-theme="light"] .modal-content .text-info {
            color: var(--jyc-accent-text) !important;
        }
        [data-bs-theme="light"] .content-area .card .text-light:not(.badge):not(.btn),
        [data-bs-theme="light"] .content-area .card .text-white:not(.badge):not(.btn):not(.bg-primary):not(.bg-success):not(.bg-danger):not(.bg-dark):not(.btn-primary):not(.btn-success):not(.btn-danger):not(.btn-dark),
        [data-bs-theme="light"] .content-area a.text-white:not(.btn):not(.badge),
        [data-bs-theme="light"] .content-area button.btn-outline-secondary.text-white,
        [data-bs-theme="light"] .modal-content .text-white:not(.badge):not(.btn) {
            color: var(--jyc-label) !important;
        }
        [data-bs-theme="light"] .content-area .btn-primary .text-white,
        [data-bs-theme="light"] .content-area .btn-success .text-white,
        [data-bs-theme="light"] .content-area .btn-danger .text-white,
        [data-bs-theme="light"] .content-area .btn-dark .text-white,
        [data-bs-theme="light"] .content-area .badge .text-white {
            color: #ffffff !important;
        }
        [data-bs-theme="light"] .content-area .bg-dark:not(.badge):not(.btn):not(table):not(thead),
        [data-bs-theme="light"] .modal-content.bg-dark {
            background-color: var(--light-card) !important;
            color: var(--jyc-label) !important;
        }
        [data-bs-theme="light"] .content-area .bg-dark.bg-opacity-25,
        [data-bs-theme="light"] .content-area .bg-dark.bg-opacity-50,
        [data-bs-theme="light"] .content-area .bg-dark.bg-opacity-75 {
            background-color: #f8fafc !important;
            color: var(--jyc-label) !important;
        }
        [data-bs-theme="light"] .content-area .table thead.table-dark th {
            background-color: #f8fafc !important;
            color: #475569 !important;
            border-bottom: 1px solid var(--light-border) !important;
        }
        [data-bs-theme="light"] .content-area .alert-danger.bg-danger.text-white {
            background-color: #fef2f2 !important;
            color: #991b1b !important;
            border: 1px solid #fca5a5 !important;
        }

        .form-direction-hint, .form-text {
            color: var(--jyc-hint) !important;
            font-size: 0.8rem;
            line-height: 1.4;
        }
        .form-direction-hint i, .form-text i { color: var(--jyc-accent-text) !important; }
        .form-direction-hint strong, .form-text strong { color: var(--jyc-accent-text) !important; font-weight: 600; }

        /* ── Desktop Collapsed Sidebar ── */
        @media (min-width: 992px) {
            body.sidebar-collapsed .sidebar { width: 76px; }
            body.sidebar-collapsed .sidebar .brand-mark-text,
            body.sidebar-collapsed .sidebar .brand-badge,
            body.sidebar-collapsed .sidebar .sidebar-header,
            body.sidebar-collapsed .sidebar .nav-link-text,
            body.sidebar-collapsed .sidebar .sidebar-footer-text { display: none !important; }
            body.sidebar-collapsed .sidebar .logo-area { justify-content: center; padding: 0; }
            body.sidebar-collapsed .sidebar .nav-link { justify-content: center; padding: 11px 0; }
            body.sidebar-collapsed .sidebar .nav-link i { margin-right: 0; font-size: 1rem; }
            body.sidebar-collapsed .main-content { margin-left: 76px !important; }
        }

        /* ── Mobile Drawer ── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(2, 6, 23, 0.72);
            z-index: 1040;
            backdrop-filter: blur(4px);
        }

        @media (max-width: 991.98px) {
            .sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            .sidebar.show { margin-left: 0; box-shadow: 0 0 35px rgba(0, 0, 0, 0.85); }
            .sidebar-overlay.show { display: block; }
            .main-content { margin-left: 0 !important; }
            .content-area { padding: 14px; }
            .header { padding: 0 14px; height: 60px; }
            .card-body { padding: 14px; }
            .card-header { padding: 12px 14px; }
        }

        /* Admin Men / Women Segmented Switcher */
        .admin-section-track {
            display: inline-grid;
            grid-template-columns: repeat(3, 1fr);
            background: rgba(148, 163, 184, 0.12);
            border: 1px solid rgba(148, 163, 184, 0.22);
            border-radius: 999px;
            padding: 3px;
        }
        .admin-section-pill {
            text-align: center;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            color: #94a3b8;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .admin-section-pill:hover { color: #f8fafc; }
        .admin-section-pill.active-all { background: #38bdf8; color: #0b0f19; }
        .admin-section-pill.active-women { background: #e11d48; color: #ffffff; }
        .admin-section-pill.active-men { background: #2563eb; color: #ffffff; }
        [data-bs-theme="light"] .admin-section-track { background: #f1f5f9; border-color: #cbd5e1; }
        [data-bs-theme="light"] .admin-section-pill { color: #475569; }
        [data-bs-theme="light"] .admin-section-pill:hover { color: #0f172a; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Sidebar Navigation -->
        <aside class="sidebar" id="adminSidebar">
            <div class="logo-area">
                <a href="{{ route('admin.dashboard') }}" class="brand-mark">
                    <img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }}" style="width: 36px; height: 36px; object-fit: contain; flex-shrink: 0; border-radius: 50%;">
                    <span class="brand-mark-text">{{ $brand['name'] }}</span>
                    <span class="brand-badge">ADMIN</span>
                </a>
                <button class="btn btn-sm text-secondary d-lg-none p-0 border-0" id="sidebarCloseBtn"><i class="fas fa-times fs-5"></i></button>
            </div>

            <div class="sidebar-nav-scroll">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" title="Dashboard">
                            <i class="fas fa-chart-line"></i> <span class="nav-link-text">Dashboard</span>
                        </a>
                    </li>

                    <li class="sidebar-header">Streetwear Catalog</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}" title="Products Catalog">
                            <i class="fas fa-shirt"></i> <span class="nav-link-text">Products Catalog</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}" title="Categories">
                            <i class="fas fa-layer-group"></i> <span class="nav-link-text">Categories</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}" href="{{ route('admin.banners.index') }}" title="Banner Management">
                            <i class="fas fa-panorama"></i> <span class="nav-link-text">Hero Banners</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reels.*') ? 'active' : '' }}" href="{{ route('admin.reels.index') }}" title="Homepage Video Reels">
                            <i class="fas fa-clapperboard"></i> <span class="nav-link-text">Video Reels</span>
                        </a>
                    </li>

                    <li class="sidebar-header">Sales &amp; Fulfillment</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}" title="Orders Management">
                            <i class="fas fa-bag-shopping"></i> <span class="nav-link-text">Orders</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}" title="Coupons & Promos">
                            <i class="fas fa-ticket"></i> <span class="nav-link-text">Coupons &amp; Promos</span>
                        </a>
                    </li>

                    <li class="sidebar-header">Customers</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}" title="Customers">
                            <i class="fas fa-users"></i> <span class="nav-link-text">Customers</span>
                        </a>
                    </li>

                    <li class="sidebar-header">Drops &amp; Studio</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.drop-packs.*') ? 'active' : '' }}" href="{{ route('admin.drop-packs.index') }}" title="Drop Packs">
                            <i class="fas fa-box-open"></i> <span class="nav-link-text">Drop Packs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}" href="{{ route('admin.appointments.index') }}" title="Studio Visits">
                            <i class="fas fa-calendar-check"></i> <span class="nav-link-text">Studio Visits</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.measurements.*') ? 'active' : '' }}" href="{{ route('admin.measurements.index') }}" title="Fit Measurements">
                            <i class="fas fa-ruler-combined"></i> <span class="nav-link-text">Fit Specs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}" href="{{ route('admin.gallery.index') }}" title="Street Lookbook">
                            <i class="fas fa-images"></i> <span class="nav-link-text">Street Lookbook</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.contact-inquiries.*') ? 'active' : '' }}" href="{{ route('admin.contact-inquiries.index') }}" title="Contact Inquiries">
                            <i class="fas fa-inbox"></i> <span class="nav-link-text">Inquiries</span>
                        </a>
                    </li>

                    <li class="sidebar-header">System</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}" title="Admin Users">
                            <i class="fas fa-user-shield"></i> <span class="nav-link-text">Admin Users</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}" title="Store Settings">
                            <i class="fas fa-sliders"></i> <span class="nav-link-text">Store Settings</span>
                        </a>
                    </li>
                </ul>
            </div>

            @php $currAdminGender = $adminGender ?? \App\Support\StoreGender::adminCurrent(); @endphp
            <div class="sidebar-footer">
                <a href="{{ route('home', $currAdminGender !== 'all' ? ['gender' => $currAdminGender] : []) }}" target="_blank" class="btn btn-outline-sky btn-sm w-100 d-flex align-items-center justify-content-center gap-2 rounded-3 py-2">
                    <i class="fas fa-arrow-up-right-from-square"></i>
                    <span class="sidebar-footer-text">{{ $currAdminGender === 'all' ? 'View Live Store' : 'View ' . ucfirst($currAdminGender) . ' Store' }}</span>
                </a>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <main class="main-content">
            <header class="header">
                <div class="d-flex align-items-center gap-3">
                    <button class="theme-toggle-btn" id="sidebarToggleBtn" title="Toggle Sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div>
                        <h5 class="mb-0 fw-bold font-display" style="font-size: 1.05rem;">@yield('title', 'Dashboard')</h5>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <!-- Desktop Men / Women / All Section Switcher -->
                    <div class="admin-section-track d-none d-md-inline-grid" title="Filter Admin Panel by Store Section">
                        <a href="{{ route('admin.section.switch', 'all') }}" class="admin-section-pill {{ $currAdminGender === 'all' ? 'active-all' : '' }}">All</a>
                        <a href="{{ route('admin.section.switch', 'women') }}" class="admin-section-pill {{ $currAdminGender === 'women' ? 'active-women' : '' }}">Women</a>
                        <a href="{{ route('admin.section.switch', 'men') }}" class="admin-section-pill {{ $currAdminGender === 'men' ? 'active-men' : '' }}">Men</a>
                    </div>

                    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm rounded-3 px-3 d-none d-md-inline-flex align-items-center gap-2">
                        <i class="fas fa-plus"></i> <span>New Product</span>
                    </a>

                    <button class="theme-toggle-btn" id="themeToggleBtn" title="Toggle Light/Dark Theme">
                        <i class="fas fa-sun"></i>
                    </button>
                    
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle text-reset ps-2" id="userDropdown" data-bs-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=2563eb&color=fff&bold=true" alt="Avatar" class="rounded-circle" width="34" height="34">
                            <div class="d-none d-sm-block text-start lh-1">
                                <div class="fw-semibold" style="font-size: 0.85rem;">{{ auth()->user()->name ?? 'Admin' }}</div>
                                <small class="text-muted" style="font-size: 0.7rem;">Administrator</small>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border border-secondary border-opacity-25 mt-2">
                            <li><a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}"><i class="fas fa-chart-line me-2 text-info"></i> Dashboard</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('admin.settings.index') }}"><i class="fas fa-sliders me-2 text-info"></i> Store Settings</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('home') }}" target="_blank"><i class="fas fa-store me-2 text-info"></i> Live Storefront</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Sign Out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <div class="content-area">
                <!-- Mobile Men / Women / All Section Switcher -->
                <div class="d-flex d-md-none justify-content-between align-items-center mb-3 pb-2 border-bottom border-secondary border-opacity-25">
                    <span class="small fw-semibold text-muted">Section:</span>
                    <div class="admin-section-track">
                        <a href="{{ route('admin.section.switch', 'all') }}" class="admin-section-pill {{ $currAdminGender === 'all' ? 'active-all' : '' }}">All</a>
                        <a href="{{ route('admin.section.switch', 'women') }}" class="admin-section-pill {{ $currAdminGender === 'women' ? 'active-women' : '' }}">Women</a>
                        <a href="{{ route('admin.section.switch', 'men') }}" class="admin-section-pill {{ $currAdminGender === 'men' ? 'active-men' : '' }}">Men</a>
                    </div>
                </div>
                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        if (window.innerWidth >= 992 && localStorage.getItem('admin_sidebar_collapsed') === '1') {
            document.body.classList.add('sidebar-collapsed');
        }

        const themeToggleBtn = document.getElementById('themeToggleBtn');
        const htmlElement = document.documentElement;
        
        const savedTheme = localStorage.getItem('theme') || 'dark';
        htmlElement.setAttribute('data-bs-theme', savedTheme);
        updateIcon(savedTheme);

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', () => {
                const newTheme = htmlElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                htmlElement.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateIcon(newTheme);
            });
        }

        function updateIcon(theme) {
            if (themeToggleBtn) {
                themeToggleBtn.innerHTML = theme === 'dark' ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
            }
        }

        const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
        const adminSidebar = document.getElementById('adminSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            if (window.innerWidth >= 992) {
                document.body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('admin_sidebar_collapsed', document.body.classList.contains('sidebar-collapsed') ? '1' : '0');
            } else {
                adminSidebar.classList.toggle('show');
                sidebarOverlay.classList.toggle('show');
            }
        }

        if (sidebarToggleBtn) sidebarToggleBtn.addEventListener('click', toggleSidebar);
        if (sidebarCloseBtn) sidebarCloseBtn.addEventListener('click', toggleSidebar);
        if (sidebarOverlay) sidebarOverlay.addEventListener('click', toggleSidebar);
    </script>
    @stack('scripts')
</body>
</html>
