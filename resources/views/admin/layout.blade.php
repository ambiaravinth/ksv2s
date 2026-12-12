<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2c201a">
    <title>@yield('title') | Kavin's V2 Samayal Admin</title>
    <link rel="icon" href="{{ asset('styles/images/favicon_io/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('styles/bootstrap/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/fonts/Domine.css') }}">
    <link rel="stylesheet" href="{{ asset('styles/admin.css') }}">
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar" aria-label="Admin sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('styles/images/logo-tr.png') }}" alt="">
                <span>Kavin's <strong>V2 Samayal</strong><small>Store administration</small></span>
            </a>

            <p class="admin-nav-label">Workspace</p>
            <nav class="admin-nav" aria-label="Admin pages">
                <a class="admin-nav-link{{ request()->routeIs('admin.dashboard') ? ' active' : '' }}" href="{{ route('admin.dashboard') }}"{{ request()->routeIs('admin.dashboard') ? ' aria-current=page' : '' }}>
                    <i class="bi bi-grid-1x2" aria-hidden="true"></i><span>Dashboard</span>
                </a>
                <a class="admin-nav-link{{ request()->routeIs('admin.users') ? ' active' : '' }}" href="{{ route('admin.users') }}"{{ request()->routeIs('admin.users') ? ' aria-current=page' : '' }}>
                    <i class="bi bi-people" aria-hidden="true"></i><span>Users management</span>
                </a>
                <a class="admin-nav-link{{ request()->routeIs('admin.products') ? ' active' : '' }}" href="{{ route('admin.products') }}"{{ request()->routeIs('admin.products') ? ' aria-current=page' : '' }}>
                    <i class="bi bi-box-seam" aria-hidden="true"></i><span>Products management</span>
                </a>
                <a class="admin-nav-link{{ request()->routeIs('admin.orders') ? ' active' : '' }}" href="{{ route('admin.orders') }}"{{ request()->routeIs('admin.orders') ? ' aria-current=page' : '' }}>
                    <i class="bi bi-receipt" aria-hidden="true"></i><span>Orders</span>
                </a>
                <a class="admin-nav-link{{ request()->routeIs('admin.stocks') ? ' active' : '' }}" href="{{ route('admin.stocks') }}"{{ request()->routeIs('admin.stocks') ? ' aria-current=page' : '' }}>
                    <i class="bi bi-boxes" aria-hidden="true"></i><span>Stocks</span>
                </a>
                <a class="admin-nav-link{{ request()->routeIs('admin.website') ? ' active' : '' }}" href="{{ route('admin.website') }}"{{ request()->routeIs('admin.website') ? ' aria-current=page' : '' }}>
                    <i class="bi bi-window" aria-hidden="true"></i><span>Website management</span>
                </a>
            </nav>

            <div class="admin-sidebar-bottom">
                <a class="admin-view-site" href="{{ route('home') }}">
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    <span>View public website</span>
                </a>
                <div class="admin-profile">
                    <span class="admin-avatar"><i class="bi bi-person" aria-hidden="true"></i></span>
                    <span><strong>Admin preview</strong><small>UI prototype</small></span>
                </div>
            </div>
        </aside>

        <button class="admin-sidebar-overlay" id="admin-sidebar-overlay" type="button" aria-label="Close admin navigation" hidden></button>

        <div class="admin-main-column">
            <header class="admin-topbar">
                <button class="admin-menu-toggle" id="admin-menu-toggle" type="button" aria-label="Open admin navigation" aria-controls="admin-sidebar" aria-expanded="false">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
                <div class="admin-breadcrumb">
                    <span>Admin</span><i class="bi bi-chevron-right" aria-hidden="true"></i><strong>@yield('title')</strong>
                </div>
                <a class="admin-topbar-site" href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span>View website</span></a>
            </header>

            <main class="admin-main">
                <div class="admin-preview-notice" role="note">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    <span><strong>Preview only.</strong> Admin access control and data-changing actions are not connected yet.</span>
                </div>

                <div class="admin-page-heading">
                    <div>
                        <p class="admin-eyebrow">Store workspace</p>
                        <h1>@yield('title')</h1>
                        <p class="admin-page-description">@yield('description')</p>
                    </div>
                    <div class="admin-page-actions">@yield('page_actions')</div>
                </div>

                @yield('content')

                <footer class="admin-footer">
                    <span>© {{ date('Y') }} Kavin's V2 Samayal</span>
                    <span>Store administration preview</span>
                </footer>
            </main>
        </div>
    </div>

    <script>
        const adminSidebar = document.getElementById('admin-sidebar');
        const adminMenuToggle = document.getElementById('admin-menu-toggle');
        const adminSidebarOverlay = document.getElementById('admin-sidebar-overlay');

        function setAdminSidebarOpen(isOpen) {
            document.body.classList.toggle('admin-sidebar-open', isOpen);
            adminMenuToggle.setAttribute('aria-expanded', String(isOpen));
            adminMenuToggle.setAttribute('aria-label', isOpen ? 'Close admin navigation' : 'Open admin navigation');
            adminMenuToggle.querySelector('i').className = isOpen ? 'bi bi-x-lg' : 'bi bi-list';
            adminSidebarOverlay.hidden = !isOpen;
        }

        adminMenuToggle.addEventListener('click', () => {
            setAdminSidebarOpen(adminMenuToggle.getAttribute('aria-expanded') !== 'true');
        });
        adminSidebarOverlay.addEventListener('click', () => setAdminSidebarOpen(false));
        adminSidebar.querySelectorAll('.admin-nav-link').forEach((link) => {
            link.addEventListener('click', () => setAdminSidebarOpen(false));
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setAdminSidebarOpen(false);
            }
        });
    </script>
</body>
</html>
