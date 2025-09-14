<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FMCC Dashboard - @yield('title', 'Dashboard')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">


    <style>
        :root {
            --primary-blue: #3b82f6;
            --light-blue: #dbeafe;
            --dark-blue: #435ebe;
            --accent-blue: #81b4f3;
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --white: #ffffff;
            --border-color: #e2e8f0;
            --hover-bg: #f1f5f9;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --sidebar-width: 280px;
            --header-height: 80px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
            background-color: white;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            color: var(--white);
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            overflow-y: auto;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .logo h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--white);
            text-decoration: none;
            letter-spacing: -0.025em;
        }

        .theme-toggle {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            padding: 0.5rem;
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }

        .theme-toggle svg {
            color: rgba(255, 255, 255, 0.8);
            transition: color 0.3s ease;
        }

        .form-check-input {
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .form-check-input:checked {
            background-color: var(--accent-blue);
            border-color: var(--accent-blue);
        }

        /* Menu Styles */
        .sidebar-menu {
            padding: 1rem 0;
        }

        .menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-item {
            margin: 0.25rem 0;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            position: relative;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--white);
            border-left-color: var(--accent-blue);
            transform: translateX(5px);
        }

        .sidebar-link.active {
            background: rgba(255, 255, 255, 0.15);
            border-left-color: var(--white);
            color: var(--white);
        }

        .sidebar-link i {
            width: 20px;
            height: 20px;
            margin-right: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .sidebar-link span {
            font-weight: 500;
            font-size: 0.95rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            min-height: 100vh;
            background-color: var(--bg-light);
            transition: margin-left 0.3s ease;
        }

        .main-header {
            background: var(--white);
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            height: var(--header-height);
            display: flex;
            align-items: center;
        }

        .burger-btn {
            display: none;
            font-size: 1.5rem;
            color: var(--text-dark);
            text-decoration: none;
            margin-right: 1rem;
            padding: 0.5rem;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        .burger-btn:hover {
            background-color: var(--hover-bg);
            color: var(--primary-blue);
        }

        .content-area {
            padding: 2rem;
            min-height: calc(100vh - var(--header-height));
            background-color: var(--bg-light);
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
                box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
            }

            .main-content {
                margin-left: 0;
            }

            .burger-btn {
                display: block;
            }

            .content-area {
                padding: 1rem;
            }

            .main-header {
                padding: 1rem;
            }

            .main-header h4 {
                font-size: 1.2rem;
            }

            .main-header .d-flex>div:last-child {
                display: none;
            }
        }

        /* Dark theme support */
        [data-theme="dark"] {
            --bg-light: #0f172a;
            --text-dark: #e2e8f0;
            --text-muted: #94a3b8;
            --white: #1e293b;
            --border-color: #334155;
            --hover-bg: #334155;
        }

        [data-theme="dark"] .main-header {
            background: #1e293b;
            border-bottom-color: #334155;
        }

        [data-theme="dark"] .content-area {
            background-color: #0f172a;
        }

        [data-theme="dark"] .main-content {
            background-color: #0f172a;
        }

        /* Animation for smooth interactions */
        .sidebar-item {
            animation: slideInLeft 0.3s ease forwards;
            opacity: 0;
        }

        .sidebar-item:nth-child(1) {
            animation-delay: 0.1s;
        }

        .sidebar-item:nth-child(2) {
            animation-delay: 0.2s;
        }

        .sidebar-item:nth-child(3) {
            animation-delay: 0.3s;
        }

        .sidebar-item:nth-child(4) {
            animation-delay: 0.4s;
        }

        .sidebar-item:nth-child(5) {
            animation-delay: 0.5s;
        }

        .sidebar-item:nth-child(6) {
            animation-delay: 0.6s;
        }

        @keyframes slideInLeft {
            to {
                opacity: 1;
                transform: translateX(0);
            }

            from {
                opacity: 0;
                transform: translateX(-20px);
            }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        .tooltip-inner {
            background-color: #dc3545 !important;
            /* Bootstrap danger */
            color: #fff !important;
            /* white text */
        }

        .tooltip.bs-tooltip-bottom .tooltip-arrow::before {
            border-bottom-color: #dc3545 !important;
        }

        .tooltip.bs-tooltip-top .tooltip-arrow::before {
            border-top-color: #dc3545 !important;
        }

        .tooltip.bs-tooltip-start .tooltip-arrow::before {
            border-left-color: #dc3545 !important;
        }

        .tooltip.bs-tooltip-end .tooltip-arrow::before {
            border-right-color: #dc3545 !important;
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                {{-- <div class="logo">
                    <h1>FMCC</h1>
                </div> --}}

                <div style="display:flex; flex-direction:column; align-items:center; gap:10px;">

                    <!-- Logo with circular decorative border -->
                    <div
                        style="position: relative; width:120px; height:120px; display:flex; align-items:center; justify-content:center;
                border-radius:50%; background: conic-gradient(from 0deg, #007bff, #00d4ff, #007bff);
                padding:5px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); transition: transform 0.3s;">

                        <img src="https://scontent-pnq1-1.xx.fbcdn.net/v/t39.30808-6/275486544_3162836187298301_2113586316270324716_n.jpg?_nc_cat=108&ccb=1-7&_nc_sid=6ee11a&_nc_ohc=QeB6xvxlBEwQ7kNvwHb_2Sa&_nc_oc=AdnGl5zlMarN-5eBAgfpbcAbnKiE9UZ64iYt5yBdTf6fm6zczRSP3WnJIdflDf5gKL0&_nc_zt=23&_nc_ht=scontent-pnq1-1.xx&_nc_gid=LGxEHKEySaYWoebPxZVpfA&oh=00_AfZ4lvJj4u8AuSqU_GLIwWHXC2PeUYpoP10EEGxGaY0Yew&oe=68CC4763"
                            alt="FMCC Logo"
                            style="width:100px; height:100px; border-radius:50%; object-fit:cover;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.3), 0 0 10px rgba(0,123,255,0.5); transition: transform 0.3s, box-shadow 0.3s;">
                    </div>

                    <span
                        style="font-size:24px; font-weight:bold; color:#white; text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">
                        FMCC
                    </span>
                </div>



                {{-- <div class="theme-toggle">
                    <svg width="20" height="20" viewBox="0 0 21 21">
                        <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2"
                                opacity=".3"></path>
                            <g transform="translate(-210 -1)">
                                <path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path>
                                <circle cx="220.5" cy="11.5" r="4"></circle>
                                <path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2"></path>
                            </g>
                        </g>
                    </svg>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="toggle-dark" style="cursor: pointer">
                    </div>
                    <svg width="20" height="20" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z">
                        </path>
                    </svg>
                </div> --}}
            </div>

            <div class="sidebar-menu">
                <ul class="menu">
                    <li class="sidebar-item">
                        <a href="{{ url('/dashboard') }}"
                            class="sidebar-link {{ Request::is('dashboard') ? 'active' : '' }}">
                            <i class="fas fa-chart-pie"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a href="{{ url('/add-students') }}"
                            class="sidebar-link {{ Request::is('add-students') ? 'active' : '' }}">
                            <i class="fas fa-user-plus"></i>
                            <span>Registration Form</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a href="{{ url('/students-details') }}"
                            class="sidebar-link {{ Request::is('student-records') ? 'active' : '' }}">
                            <i class="fas fa-graduation-cap"></i>
                            <span>Student Records</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a href="{{ url('/upload-advertiesment') }}"
                            class="sidebar-link {{ Request::is('advertisement-upload') ? 'active' : '' }}">
                            <i class="fas fa-upload"></i>
                            <span>Advertisement Upload</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a href="{{ url('/instruments-logs') }}"
                            class="sidebar-link {{ Request::is('instruments-logs') ? 'active' : '' }}">
                            <i class="fas fa-tools"></i>
                            <span>Instruments Usage Logs</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a href="{{ url('/logout') }}" class="sidebar-link">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <header class="main-header">
                <a href="#" class="burger-btn" id="burgerBtn">
                    <i class="fas fa-bars"></i>
                </a>
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div class="header-left">
                        @yield('header-content')
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted small">
                            <i class="fas fa-calendar-alt me-2"></i>{{ date('M d, Y') }}
                        </span>
                        <span class="text-muted small">
                            <i class="fas fa-clock me-2"></i><span id="currentTime"></span>
                        </span>
                        <!-- Logout Button -->
                        <form action="#" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center"
                                style="border-radius: 20px; padding: 10px 12px;" data-bs-toggle="tooltip"
                                data-bs-placement="bottom" title="Logout">
                                <i class="fas fa-power-off me-1"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <div class="content-area">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        function updateTime() {
            const now = new Date();
            // Format for IST timezone
            const currentTime = now.toLocaleTimeString('en-IN', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: true,
                timeZone: 'Asia/Kolkata'
            });
            document.getElementById('currentTime').textContent = currentTime;
        }

        // Update immediately
        updateTime();

        // Update every second
        setInterval(updateTime, 1000);


        document.addEventListener('DOMContentLoaded', function() {

            const logo = document.querySelector('img');
            logo.addEventListener('mouseenter', () => {
                logo.style.transform = 'scale(1.1)';
                logo.style.boxShadow = '0 10px 20px rgba(0,0,0,0.4), 0 0 15px rgba(0,123,255,0.7)';
            });
            logo.addEventListener('mouseleave', () => {
                logo.style.transform = 'scale(1)';
                logo.style.boxShadow = '0 5px 15px rgba(0,0,0,0.3), 0 0 10px rgba(0,123,255,0.5)';
            });

            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            flatpickr(".date-picker", {
                dateFormat: "d/m/Y",
                allowInput: true
            });

            // Theme toggle functionality
            const themeToggle = document.getElementById('toggle-dark');
            const body = document.body;

            // Load saved theme
            const savedTheme = localStorage.getItem('theme') || 'light';
            body.setAttribute('data-theme', savedTheme);
            themeToggle.checked = savedTheme === 'dark';

            themeToggle.addEventListener('change', () => {
                const theme = themeToggle.checked ? 'dark' : 'light';
                body.setAttribute('data-theme', theme);
                localStorage.setItem('theme', theme);
            });

            // Update current time
            function updateTime() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('en-US', {
                    hour12: false,
                    hour: '2-digit',
                    minute: '2-digit'
                });
                const timeElement = document.getElementById('currentTime');
                if (timeElement) {
                    timeElement.textContent = timeString;
                }
            }

            updateTime();
            setInterval(updateTime, 1000);

            // Mobile sidebar toggle with improved functionality
            const burgerBtn = document.getElementById('burgerBtn');
            const sidebar = document.getElementById('sidebar');

            if (burgerBtn && sidebar) {
                burgerBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    sidebar.classList.toggle('active');
                    document.body.classList.toggle('sidebar-open');
                });

                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', (e) => {
                    if (window.innerWidth <= 768 && sidebar.classList.contains('active')) {
                        if (!sidebar.contains(e.target) && !burgerBtn.contains(e.target)) {
                            sidebar.classList.remove('active');
                            document.body.classList.remove('sidebar-open');
                        }
                    }
                });

                // Close sidebar when pressing Escape key
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && window.innerWidth <= 768 && sidebar.classList.contains(
                            'active')) {
                        sidebar.classList.remove('active');
                        document.body.classList.remove('sidebar-open');
                    }
                });

                // Handle window resize
                window.addEventListener('resize', () => {
                    if (window.innerWidth > 768) {
                        sidebar.classList.remove('active');
                        document.body.classList.remove('sidebar-open');
                    }
                });
            }

            // Active link management
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    // Remove active class from all links
                    sidebarLinks.forEach(l => l.classList.remove('active'));
                    // Add active class to clicked link
                    this.classList.add('active');
                });
            });
        });

        // Add any additional custom scripts here
        @stack('scripts')
    </script>
</body>

</html>
