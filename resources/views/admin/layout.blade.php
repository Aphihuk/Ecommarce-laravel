<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - E-Commerce Marketplace</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #090b11;
            --surface-dark: #0f131e;
            --surface-dark-light: #161c2c;
            --accent: #4f8ef7;
            --accent-success: #10b981;
            --accent-danger: #ef4444;
            --text-primary: #f3f4f6;
            --text-secondary: #9ca3af;
            --border: rgba(255, 255, 255, 0.08);
            --sidebar-width: 260px;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-primary);
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            display: flex;
        }

        /* Sidebar styling */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--surface-dark);
            border-right: 1px solid var(--border);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 24px;
            font-size: 1.25rem;
            font-weight: 700;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #fff, #9ca3af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-brand i {
            -webkit-text-fill-color: initial;
            color: var(--accent);
        }

        .sidebar-menu {
            list-style: none;
            padding: 24px 12px;
            margin: 0;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-menu-item a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-menu-item a:hover,
        .sidebar-menu-item.active a {
            background-color: var(--surface-dark-light);
            color: var(--text-primary);
        }

        .sidebar-menu-item.active a {
            border-left: 3px solid var(--accent);
            padding-left: 13px; /* offset the border */
        }

        .sidebar-footer {
            padding: 20px 16px;
            border-top: 1px solid var(--border);
        }

        .btn-logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px;
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background: var(--accent-danger);
            color: white;
        }

        /* Main Content wrapper */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header styling */
        .admin-header {
            height: 70px;
            background-color: var(--surface-dark);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--accent);
            color: white;
            display: grid;
            place-items: center;
            font-weight: 700;
        }

        /* Main Content Body */
        .content-body {
            padding: 40px;
            flex-grow: 1;
        }

        /* Card / Table Custom styling */
        .card-custom {
            background-color: var(--surface-dark);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
        }

        .card-title-custom {
            font-weight: 700;
            font-size: 1.25rem;
            margin-bottom: 24px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-custom {
            color: var(--text-primary);
        }

        .table-custom th {
            border-bottom: 2px solid var(--border);
            color: var(--text-secondary);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            padding: 16px;
        }

        .table-custom td {
            border-bottom: 1px solid var(--border);
            padding: 16px;
            vertical-align: middle;
            color: var(--text-primary);
        }

        .form-control-custom {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 12px 16px;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--accent);
            color: var(--text-primary);
            box-shadow: 0 0 0 4px rgba(79, 142, 247, 0.2);
        }

        .form-control-custom::placeholder {
            color: rgba(156, 163, 175, 0.4);
        }

        /* Custom buttons */
        .btn-accent {
            background: linear-gradient(135deg, #4f8ef7, #2d6cdf);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            transition: all 0.2s ease;
        }

        .btn-accent:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(79, 142, 247, 0.4);
            background: linear-gradient(135deg, #5b99f8, #3777e5);
            color: white;
        }

        .btn-secondary-custom {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            color: var(--text-primary);
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 20px;
            transition: all 0.2s ease;
        }

        .btn-secondary-custom:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.1);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.2);
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .badge-pending {
            background: rgba(245, 158, 11, 0.1);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.2);
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .action-icon {
            font-size: 1.1rem;
            color: var(--text-secondary);
            transition: color 0.2s ease;
            cursor: pointer;
            margin-right: 12px;
        }

        .action-icon:hover {
            color: var(--accent);
        }

        .action-icon.delete:hover {
            color: var(--accent-danger);
        }

        /* Success/Error Alerts */
        .alert-success-custom {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #a7f3d0;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
        }

        .alert-danger-custom {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>AdminPanel</span>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-menu-item {{ Request::is('admin/categories*') ? 'active' : '' }}">
                <a href="{{ route('admin.categories.index') }}">
                    <i class="fa-solid fa-tags"></i>
                    <span>Categories</span>
                </a>
            </li>
            <li class="sidebar-menu-item {{ Request::is('admin/products*') ? 'active' : '' }}">
                <a href="{{ route('admin.products.index') }}">
                    <i class="fa-solid fa-box"></i>
                    <span>Products</span>
                </a>
            </li>
            <li class="sidebar-menu-item {{ Request::is('admin/orders*') ? 'active' : '' }}">
                <a href="{{ route('admin.orders.index') }}">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Orders</span>
                </a>
            </li>
            <li class="sidebar-menu-item mt-auto">
                <a href="{{ url('/') }}">
                    <i class="fa-solid fa-globe"></i>
                    <span>Visit Shop</span>
                </a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Admin Header -->
        <header class="admin-header">
            <h4 class="m-0 fw-semibold text-white">@yield('page_name', 'Dashboard')</h4>
            <div class="user-profile">
                <span class="text-secondary fw-medium">{{ Auth::user()->name }}</span>
                <div class="avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
            </div>
        </header>

        <!-- Content Body -->
        <div class="content-body">
            @if(session('success'))
                <div class="alert-success-custom d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-danger-custom d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
