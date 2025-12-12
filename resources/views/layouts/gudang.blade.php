<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Gudang - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #059669;
            --secondary-color: #047857;
        }
        body {
            background-color: #f8fafc;
        }
        .sidebar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            min-height: 100vh;
            padding: 20px 0;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }
        .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.3);
        }
        .sidebar i {
            margin-right: 10px;
            font-size: 18px;
        }
        .topbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 15px 20px;
            margin-bottom: 20px;
        }
        .topbar h5 {
            margin: 0;
            color: var(--primary-color);
            font-weight: 600;
        }
        .content {
            padding: 20px;
        }
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        table {
            border-radius: 8px;
            overflow: hidden;
        }
        table thead {
            background-color: var(--primary-color);
            color: white;
        }
        table tbody tr:hover {
            background-color: #f0f4f8;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar col-md-2" style="position: sticky; top: 0; height: 100vh;">
            <div style="color: white; padding: 20px; font-size: 24px; font-weight: bold; margin-bottom: 20px;">
                <i class="bi bi-box2"></i> Inventory
            </div>
            <a href="{{ route('dashboard') }}" class="@if(request()->routeIs('dashboard')) active @endif">
                <i class="bi bi-graph-up"></i> Dashboard
            </a>
            <a href="{{ route('products.index') }}" class="@if(request()->routeIs('products.*')) active @endif">
                <i class="bi bi-bag"></i> Produk
            </a>
            <hr style="border-color: rgba(255,255,255,0.2);">
            <form action="{{ route('logout') }}" method="POST" style="padding: 0 20px;">
                @csrf
                <button type="submit" style="background: none; border: none; color: white; cursor: pointer; text-align: left; width: 100%; padding: 12px 0;">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="col-md-10">
            <div class="topbar">
                <div class="d-flex justify-content-between align-items-center">
                    <h5>{{ auth()->user()->name }} (Gudang)</h5>
                    <small class="text-muted">{{ now()->format('d M Y H:i') }}</small>
                </div>
            </div>

            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
