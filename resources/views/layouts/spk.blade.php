<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SPK Motor — TOPSIS')</title>
    <script>
        (function () {
            try {
                if (localStorage.getItem('spk_theme') === 'dark') {
                    document.documentElement.classList.add('dark-mode');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .field {
            width: 100%;
            border-radius: 0.375rem;
            border: 1px solid #d1d5db;
            background-color: #ffffff;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            color: #111827;
        }
        .field:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgb(37 99 235 / 0.15);
        }
        .field::placeholder {
            color: #9ca3af;
        }

        /* ========================================================= */
        /* DARK MODE (Slate 950/900 + Cyan/Emerald/Amber)            */
        /* ========================================================= */
        html.dark-mode body {
            background-color: #020617 !important; /* slate-950 */
            color: #f1f5f9 !important; /* slate-100 */
        }
        html.dark-mode aside,
        html.dark-mode header,
        html.dark-mode .surface-card {
            background-color: #0f172a !important; /* slate-900 */
            border-color: rgb(255 255 255 / 0.1) !important;
        }
        html.dark-mode .surface-muted {
            background-color: #1e293b !important; /* slate-800 */
            border-color: rgb(255 255 255 / 0.1) !important;
        }
        html.dark-mode .sticky-col {
            background-color: #0f172a !important;
        }
        html.dark-mode .sticky-head,
        html.dark-mode thead.bg-gray-50,
        html.dark-mode thead tr {
            background-color: #1e293b !important;
        }
        html.dark-mode .text-gray-900,
        html.dark-mode .text-gray-800 {
            color: #f8fafc !important;
        }
        html.dark-mode .text-gray-700 {
            color: #cbd5e1 !important; /* slate-300 */
        }
        html.dark-mode .text-gray-600,
        html.dark-mode .text-gray-500 {
            color: #94a3b8 !important; /* slate-400 */
        }
        html.dark-mode .border-gray-200,
        html.dark-mode .border-gray-300,
        html.dark-mode .divide-gray-200 > :not(:last-child) {
            border-color: rgb(255 255 255 / 0.1) !important;
        }
        html.dark-mode .bg-gray-50 {
            background-color: #1e293b !important;
        }
        html.dark-mode .bg-gray-100 {
            background-color: #1e293b !important;
            color: #cbd5e1 !important;
        }
        html.dark-mode .bg-gray-200 {
            background-color: #334155 !important;
            color: #e2e8f0 !important;
        }
        html.dark-mode .hover\:bg-gray-50:hover,
        html.dark-mode .hover\:bg-gray-100:hover {
            background-color: rgb(255 255 255 / 0.05) !important;
        }

        /* Active Nav & Cyan Accents */
        html.dark-mode .nav-btn-active {
            background-color: rgb(6 182 212 / 0.15) !important;
            color: #67e8f9 !important; /* cyan-300 */
        }
        html.dark-mode .bg-blue-600 {
            background-color: #06b6d4 !important; /* cyan-500 */
            color: #020617 !important; /* slate-950 */
        }
        html.dark-mode .bg-blue-600:hover,
        html.dark-mode .hover\:bg-blue-700:hover {
            background-color: #22d3ee !important; /* cyan-400 */
        }
        html.dark-mode .bg-blue-50 {
            background-color: rgb(6 182 212 / 0.08) !important;
            border-color: rgb(34 211 238 / 0.25) !important;
        }
        html.dark-mode .bg-blue-100 {
            background-color: rgb(6 182 212 / 0.15) !important;
        }
        html.dark-mode .text-blue-800,
        html.dark-mode .text-blue-700,
        html.dark-mode .text-blue-600 {
            color: #67e8f9 !important; /* cyan-300 */
        }

        /* Semantic Badges & Action Buttons in Dark Mode */
        html.dark-mode .bg-emerald-600 {
            background-color: #10b981 !important;
            color: #020617 !important;
        }
        html.dark-mode .bg-emerald-100 {
            background-color: rgb(16 185 129 / 0.15) !important;
        }
        html.dark-mode .bg-emerald-50 {
            background-color: rgb(16 185 129 / 0.12) !important;
            border-color: rgb(52 211 153 / 0.3) !important;
        }
        html.dark-mode .text-emerald-800,
        html.dark-mode .text-emerald-700 {
            color: #6ee7b7 !important; /* emerald-300 */
        }
        html.dark-mode .bg-amber-100 {
            background-color: rgb(245 158 11 / 0.15) !important;
        }
        html.dark-mode .bg-amber-50 {
            background-color: rgb(245 158 11 / 0.1) !important;
            border-color: rgb(251 191 36 / 0.3) !important;
        }
        html.dark-mode .text-amber-800 {
            color: #fcd34d !important; /* amber-300 */
        }
        html.dark-mode .bg-red-50 {
            background-color: rgb(244 63 94 / 0.12) !important;
            border-color: rgb(251 113 133 / 0.3) !important;
        }
        html.dark-mode .text-red-800,
        html.dark-mode .text-red-700 {
            color: #fda4af !important; /* rose-300 */
        }

        /* Form Inputs in Dark Mode */
        html.dark-mode .field,
        html.dark-mode input[type="number"],
        html.dark-mode select {
            background-color: #1e293b !important; /* slate-800 */
            border-color: rgb(255 255 255 / 0.12) !important;
            color: #f8fafc !important;
        }
        html.dark-mode .field:focus,
        html.dark-mode input[type="number"]:focus,
        html.dark-mode select:focus {
            border-color: #22d3ee !important;
            box-shadow: 0 0 0 2px rgb(34 211 238 / 0.18) !important;
        }

        @media print {
            body {
                background: #ffffff !important;
                color: #111827 !important;
            }
            .no-print {
                display: none !important;
            }
            .print-section {
                display: block !important;
                break-inside: avoid;
                margin-bottom: 1.25rem !important;
                background: #ffffff !important;
                color: #111827 !important;
                border: 1px solid #d1d5db !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-gray-100 text-gray-900 antialiased">

    @yield('content')

    @stack('scripts')
</body>
</html>
