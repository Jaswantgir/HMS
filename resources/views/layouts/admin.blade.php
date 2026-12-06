<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | ShifaCore HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sc-blue: #0b5ed7;
            --sc-navy: #0a3d91;
            --sc-sidebar: #0b3a75;
            --sc-sidebar-hover: #0d4a96;
            --sc-bg: #f4f7fb;
        }
        body { background: var(--sc-bg); min-height: 100vh; }
        .admin-shell { display: flex; min-height: 100vh; }
        .admin-sidebar {
            width: 260px; background: linear-gradient(180deg, var(--sc-sidebar), var(--sc-navy));
            color: #fff; flex-shrink: 0; position: sticky; top: 0; height: 100vh; overflow-y: auto;
            transition: margin-left .2s ease;
        }
        .admin-sidebar .brand {
            padding: 1.1rem 1.25rem; font-weight: 700; font-size: 1.15rem;
            border-bottom: 1px solid rgba(255,255,255,.12);
            display: flex; align-items: center; gap: .6rem;
        }
        .admin-sidebar .nav-link {
            color: rgba(255,255,255,.85); padding: .55rem 1.25rem; border-radius: 0;
            display: flex; align-items: center; gap: .65rem; font-size: .92rem;
        }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active {
            background: var(--sc-sidebar-hover); color: #fff;
        }
        .admin-sidebar .nav-link i { width: 1.2rem; text-align: center; opacity: .9; }
        .admin-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .admin-topbar {
            background: #fff; border-bottom: 1px solid #e6edf5;
            padding: .75rem 1.25rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem;
        }
        .admin-content { padding: 1.25rem 1.5rem 2rem; flex: 1; }
        .stat-card {
            background: #fff; border: 1px solid #e6edf5; border-radius: .75rem; padding: 1rem 1.15rem;
            box-shadow: 0 1px 2px rgba(15, 40, 80, .04);
        }
        .stat-card .label { color: #64748b; font-size: .85rem; }
        .stat-card .value { font-size: 1.5rem; font-weight: 700; color: var(--sc-navy); }
        .table thead th { font-size: .8rem; text-transform: uppercase; letter-spacing: .03em; color: #64748b; }
        .admin-breadcrumb { font-size: .85rem; }
        .toast-container { z-index: 1080; }
        @media (max-width: 991px) {
            .admin-sidebar {
                position: fixed; z-index: 1040; left: 0; top: 0;
                margin-left: -260px;
            }
            .admin-sidebar.show { margin-left: 0; }
            .admin-sidebar-backdrop {
                display: none; position: fixed; inset: 0; background: rgba(10, 30, 60, .45); z-index: 1035;
            }
            .admin-sidebar-backdrop.show { display: block; }
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $nav = app(\App\Services\PermissionService::class)->navigationFor(auth()->user());
    $unreadNotifications = \App\Models\NotificationLog::query()->where('is_read', false)->latest()->take(5)->get();
    $unreadCount = \App\Models\NotificationLog::query()->where('is_read', false)->count();
    $breadcrumbs = $breadcrumbs ?? [
        ['label' => 'Admin', 'url' => route('admin.dashboard')],
        ['label' => trim($__env->yieldContent('title', 'Dashboard'))],
    ];
@endphp
<div class="admin-sidebar-backdrop" id="sidebarBackdrop"></div>
<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="brand"><i class="fa-solid fa-heart-pulse"></i> ShifaCore Admin</div>
        <nav class="nav flex-column py-2">
            @foreach ($nav as $item)
                <a class="nav-link {{ request()->is($item['match']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                    <i class="fa-solid {{ $item['icon'] }}"></i> {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </aside>
    <div class="admin-main">
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle" aria-label="Toggle menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <div class="fw-semibold">@yield('title', 'Dashboard')</div>
                    <nav class="admin-breadcrumb" aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            @foreach ($breadcrumbs as $crumb)
                                @if (! empty($crumb['url']) && ! $loop->last)
                                    <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a></li>
                                @else
                                    <li class="breadcrumb-item active" aria-current="page">{{ $crumb['label'] }}</li>
                                @endif
                            @endforeach
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex gap-2 align-items-center">
                @if (auth()->user()->canAccess('notifications'))
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary position-relative" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-bell"></i>
                        @if ($unreadCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow" style="min-width: 280px;">
                        <h6 class="dropdown-header">Notifications</h6>
                        @forelse ($unreadNotifications as $n)
                            <div class="dropdown-item-text small px-3 py-2 border-bottom">
                                <div class="fw-semibold">{{ $n->title ?? $n->channel }}</div>
                                <div class="text-muted">{{ \Illuminate\Support\Str::limit($n->body ?? '', 80) }}</div>
                            </div>
                        @empty
                            <div class="px-3 py-2 small text-muted">No unread notifications.</div>
                        @endforelse
                        <a class="dropdown-item text-center small" href="{{ route('admin.notifications.index') }}">View all</a>
                    </div>
                </div>
                @endif

                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-user-circle me-1"></i>{{ auth()->user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><h6 class="dropdown-header">{{ str_replace('_', ' ', auth()->user()->role) }}</h6></li>
                        <li><a class="dropdown-item" href="{{ url('/') }}" target="_blank"><i class="fa-solid fa-globe me-2"></i>Public site</a></li>
                        @if (auth()->user()->canAccess('settings'))
                            <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}"><i class="fa-solid fa-gear me-2"></i>Settings</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="admin-content">
            @include('partials.admin.flash')
            @yield('content')
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    @if (session('success'))
        <div class="toast align-items-center text-bg-success border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">{{ session('success') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="toast align-items-center text-bg-danger border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">{{ session('error') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggle = document.getElementById('sidebarToggle');
        const close = () => { sidebar?.classList.remove('show'); backdrop?.classList.remove('show'); };
        toggle?.addEventListener('click', () => {
            sidebar?.classList.toggle('show');
            backdrop?.classList.toggle('show');
        });
        backdrop?.addEventListener('click', close);
        document.querySelectorAll('[data-confirm]').forEach((el) => {
            el.addEventListener('click', (e) => {
                if (!confirm(el.getAttribute('data-confirm') || 'Are you sure?')) {
                    e.preventDefault();
                }
            });
        });
        document.querySelectorAll('.toast').forEach((el) => {
            bootstrap.Toast.getOrCreateInstance(el, { delay: 4000 }).show();
        });
    })();
</script>
@stack('scripts')
</body>
</html>
