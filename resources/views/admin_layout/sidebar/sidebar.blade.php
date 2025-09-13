    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FMCC Dashboard</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background-color: var(--bg-light);
                color: var(--text-dark);
                line-height: 1.6;
            }

            .dashboard-container {
                display: flex;
                min-height: 100vh;
            }

            /* Sidebar Styles */
            .sidebar {
                width: 280px;
                /* Fallback solid color */
                background-color: #435ebe;

                /* Gradient theme */
                background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
                /* background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%); */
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

            /* Submenu Styles */
            .has-sub>.sidebar-link::after {
                content: '\f107';
                font-family: 'Font Awesome 6 Free';
                font-weight: 900;
                margin-left: auto;
                transition: transform 0.3s ease;
            }

            .has-sub.show>.sidebar-link::after {
                transform: rotate(-180deg);
            }

            .submenu {
                list-style: none;
                padding: 0;
                margin: 0;
                background: rgba(0, 0, 0, 0.1);
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
            }

            .has-sub.show .submenu {
                max-height: 200px;
            }

            .submenu-link {
                display: block;
                padding: 0.6rem 1.5rem 0.6rem 3.5rem;
                color: rgba(255, 255, 255, 0.8);
                text-decoration: none;
                font-size: 0.9rem;
                transition: all 0.3s ease;
                position: relative;
            }

            .submenu-link::before {
                content: '';
                position: absolute;
                left: 2.5rem;
                top: 50%;
                transform: translateY(-50%);
                width: 4px;
                height: 4px;
                background: rgba(255, 255, 255, 0.5);
                border-radius: 50%;
            }

            .submenu-link:hover {
                background: rgba(255, 255, 255, 0.1);
                color: var(--white);
                padding-left: 3.75rem;
            }

            /* Main Content */
            .main-content {
                margin-left: 280px;
                flex: 1;
                padding: 0;
                transition: margin-left 0.3s ease;
            }

            .main-header {
                background: var(--white);
                padding: 1rem 2rem;
                border-bottom: 1px solid var(--border-color);
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }

            .burger-btn {
                display: none;
                font-size: 1.5rem;
                color: var(--text-dark);
                text-decoration: none;
            }

            .content-area {
                padding: 2rem;
            }

            .welcome-card {
                background: linear-gradient(135deg, var(--light-blue) 0%, var(--white) 100%);
                border: 1px solid var(--border-color);
                border-radius: 12px;
                padding: 2rem;
                margin-bottom: 2rem;
                box-shadow: var(--shadow);
            }

            .welcome-card h2 {
                color: var(--primary-blue);
                font-weight: 600;
                margin-bottom: 0.5rem;
            }

            .welcome-card p {
                color: var(--text-muted);
                margin: 0;
            }

            /* Mobile Responsiveness */
            @media (max-width: 768px) {
                .sidebar {
                    transform: translateX(-100%);
                }

                .sidebar.active {
                    transform: translateX(0);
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

            [data-theme="dark"] .welcome-card {
                background: linear-gradient(135deg, #1e3a8a 0%, #1e293b 100%);
                border-color: #334155;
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
        </style>
    </head>

    <body>
        <div class="dashboard-container">
            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <div class="logo">
                        <h1>FMCC</h1>
                    </div>
                    <div class="theme-toggle">
                        <svg width="20" height="20" viewBox="0 0 21 21">
                            <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2"
                                    opacity=".3"></path>
                                <g transform="translate(-210 -1)">
                                    <path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path>
                                    <circle cx="220.5" cy="11.5" r="4"></circle>
                                    <path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2">
                                    </path>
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
                    </div>
                </div>

                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link active">
                                <i class="fas fa-chart-pie"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="{{ url('add-students') }}" class="sidebar-link">
                                <i class="fas fa-user-plus"></i>
                                <span>Registration Form</span>
                            </a>

                        </li>

                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fas fa-graduation-cap"></i>
                                <span>Student Records</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fas fa-upload"></i>
                                <span>Advertisement Upload</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fas fa-tools"></i>
                                <span>Instruments Usage Logs</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            {{-- <div class="main-content">
            <header class="main-header">
                <a href="#" class="burger-btn" id="burgerBtn">
                    <i class="fas fa-bars"></i>
                </a>
            </header>

            <div class="content-area">
                <div class="welcome-card">
                    <h2>Welcome to FMCC Dashboard</h2>
                    <p>Manage your academic institution efficiently with our comprehensive dashboard system.</p>
                </div>

                <!-- Your main content will go here -->
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Total Students</h5>
                                <h2 class="text-primary">1,234</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-clipboard-list fa-3x text-success mb-3"></i>
                                <h5 class="card-title">Active Courses</h5>
                                <h2 class="text-success">45</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-cogs fa-3x text-warning mb-3"></i>
                                <h5 class="card-title">Equipment</h5>
                                <h2 class="text-warning">89</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

            {{-- Main Content --}}
            <main class="p-4">

                <div class="main-content">


                    <div class="content-area">

                        @yield('content')

                    </div>
                </div>
            </main>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <script>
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

            // Mobile sidebar toggle
            const burgerBtn = document.getElementById('burgerBtn');
            const sidebar = document.getElementById('sidebar');

            burgerBtn.addEventListener('click', (e) => {
                e.preventDefault();
                sidebar.classList.toggle('active');
            });

            // Submenu toggle
            const hasSubItems = document.querySelectorAll('.has-sub');
            hasSubItems.forEach(item => {
                const link = item.querySelector('.sidebar-link');
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    item.classList.toggle('show');

                    // Close other submenus
                    hasSubItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('show');
                        }
                    });
                });
            });

            // Active link management
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    if (!link.parentElement.classList.contains('has-sub')) {
                        sidebarLinks.forEach(l => l.classList.remove('active'));
                        link.classList.add('active');
                    }
                });
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', (e) => {
                if (window.innerWidth <= 768) {
                    if (!sidebar.contains(e.target) && !burgerBtn.contains(e.target)) {
                        sidebar.classList.remove('active');
                    }
                }
            });

            // Handle window resize
            window.addEventListener('resize', () => {
                if (window.innerWidth > 768) {
                    sidebar.classList.remove('active');
                }
            });
        </script>
    </body>

    </html>
