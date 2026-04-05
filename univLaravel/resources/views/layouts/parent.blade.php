<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-body: #f8fafc;
            --bg-sidebar: #1e293b;
            --sidebar-text: #94a3b8;
            --sidebar-hover: #ffffff;
            --sidebar-active: #334155;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            background-color: var(--bg-sidebar);
            display: flex;
            flex-direction: column;
            color: var(--sidebar-text);
            position: fixed;
            height: 100vh;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .sidebar-brand i {
            color: var(--primary);
            font-size: 1.5rem;
        }

        .sidebar-menu {
            flex: 1;
            list-style: none;
            padding: 0 0.75rem;
            margin: 0;
        }

        .menu-item {
            margin-bottom: 4px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            color: inherit;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .menu-link:hover {
            background-color: var(--sidebar-active);
            color: var(--sidebar-hover);
        }

        .menu-link.active {
            background-color: var(--primary);
            color: #ffffff;
        }

        .menu-link i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        /* Main Content Styling */
        .main-content {
            margin-left: 260px;
            flex: 1;
            padding: 2rem;
            width: calc(100% - 260px);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-main);
        }

        /* Card Styling */
        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-weight: 600;
            font-size: 1.1rem;
            margin: 0;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Button Styling */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 0.875rem;
        }

        .btn-primary { background-color: var(--primary); color: #fff; }
        .btn-primary:hover { background-color: var(--primary-hover); }
        .btn-warning { background-color: var(--warning); color: #fff; }
        .btn-danger { background-color: var(--danger); color: #fff; }
        .btn-info { background-color: var(--primary); color: #fff; opacity: 0.9; }

        /* Table Styling */
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            text-align: left;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        /* Badge Styling */
        .badge {
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .badge-success { background-color: #dcfce7; color: var(--success); }
        .badge-secondary { background-color: #f1f5f9; color: var(--text-muted); }

        /* Form Styling */
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        .form-control {
            width: 100%;
            padding: 0.625rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-family: inherit;
            box-sizing: border-box;
        }

        @yield('styles')
    </style>
</head>
<body>
    <div class="sidebar">
        <a href="#" class="sidebar-brand">
            <span>TaskManager</span>
        </a>
        <ul class="sidebar-menu">
            <li class="menu-item">
                <a href="{{ route('tasks.index') }}" class="menu-link {{ Route::is('tasks.index') ? 'active' : '' }}">
                 
                    <span>Tasks</span>

                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('tasks.create') }}" class="menu-link {{ Route::is('tasks.create') ? 'active' : '' }}">
                  
                    <span>Create Task</span>

                </a>
            </li>
            <li class="menu-item">
                <hr style="border: 0; border-top: 1px solid var(--sidebar-active); margin: 0.5rem 0;">
            </li>
            <li class="menu-item">
                <a href="{{ route('tasks.trashed') }}" class="menu-link {{ Route::is('tasks.trashed') ? 'active' : '' }}">
              
                    <span>Archive</span>

                </a>
            </li>
        </ul>
    </div>


    <div class="main-content">
        <header class="header">
            <div>
                <h1>@yield('page_title', 'Dashboard')</h1>
                <small style="color: var(--text-muted);"> User: 
                    <strong>{{ \App\Models\User::find(session('active_user_id', 1))->name ?? 'Default' }}</strong>
                </small>
            </div>
            
            <div class="user-switcher" style="display: flex; align-items: center; gap: 10px; background: #fff; padding: 5px 15px; border-radius: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <i class="fas fa-users-cog" style="color: var(--primary);"></i>
                <select onchange="window.location.href='/switch-user/' + this.value" style="border: none; outline: none; background: transparent; font-weight: 500; cursor: pointer;">
                    @foreach(\App\Models\User::take(3)->get() as $u)
                        <option value="{{ $u->id }}" {{ session('active_user_id', 1) == $u->id ? 'selected' : '' }}>
                            Switch Identity: {{ $u->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </header>

        @if(session('success'))
            <div style="background: #dcfce7; border: 1px solid var(--success); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; color: #166534;">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    @yield('scripts')
</body>
</html>
