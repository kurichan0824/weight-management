
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIGLy - 体重管理</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background-color: #ffffff;
            min-height: 100vh;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            position: fixed;
            width: 250px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }
        
        .logo {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        
        .logo h2 {
            color: #6f42c1;
            font-weight: bold;
        }
        
        .nav-link {
            padding: 15px 20px;
            color: #333;
            border-radius: 0;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: #6f42c1;
            color: white;
        }
        
        .nav-link i {
            width: 20px;
            margin-right: 10px;
        }
        
        .card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .card-header {
            background-color: #6f42c1;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
        }
        
        .form-label {
            font-weight: 600;
            color: #555;
        }
        
        .btn-purple {
            background-color: #6f42c1;
            color: white;
            padding: 10px 30px;
            border-radius: 5px;
        }
        
        .btn-purple:hover {
            background-color: #5a32a3;
            color: white;
        }
        
        .error-text {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <!-- サイドバー -->
    <div class="sidebar">
        <div class="logo">
            <h2><i class="bi bi-heart-pulse"></i> PIGLy</h2>
            <small class="text-muted">体重管理アプリ</small>
        </div>
        
        <nav class="nav flex-column mt-4">
            @auth
            <a href="{{ route('weight_logs.index') }}" 
               class="nav-link {{ request()->routeIs('weight_logs.index') ? 'active' : '' }}">
                <i class="bi bi-house"></i> 体重管理
            </a>
            
            <a href="{{ route('weight_logs.create') }}" 
               class="nav-link {{ request()->routeIs('weight_logs.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> データ追加
            </a>
            
            <a href="{{ route('weight_target.edit') }}" class="nav-link">
                <i class="bi bi-bullseye"></i> 目標体重設定
            </a>
            
            <div class="mt-4 px-3">
                <div class="text-muted small mb-2">ログイン中</div>
                <div class="fw-bold">{{ Auth::user()->name }}さん</div>
            </div>
            
            <form method="POST" action="{{ route('logout') }}" class="mt-3 px-3">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                    <i class="bi bi-box-arrow-right"></i> ログアウト
                </button>
            </form>
            @endauth
        </nav>
    </div>
    
    <!-- メインコンテンツ -->
    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @yield('content')
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>