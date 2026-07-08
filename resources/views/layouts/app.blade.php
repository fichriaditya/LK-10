<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Laravel Starter Kit</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <!-- Laravel SVG Logo -->
            <svg viewBox="0 0 62 65" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M59.95 18.06L32.22 2.05a3.86 3.86 0 00-3.86 0L2.05 18.06a3.86 3.86 0 00-1.93 3.34v32a3.86 3.86 0 001.93 3.34l27.73 16.01a3.86 3.86 0 003.86 0l27.73-16.01a3.86 3.86 0 001.93-3.34v-32a3.86 3.86 0 00-1.93-3.34z" fill="#FF2D20"/>
                <path d="M30 16.75l17.32 10v20L30 56.75l-17.32-10v-20L30 16.75z" fill="#FFF"/>
            </svg>
            <span>Laravel Starter Kit</span>
        </a>

        <div class="nav-section">
            <div class="nav-label">Platform</div>
            <ul class="nav-list">
                <li class="nav-item {{ Route::is('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <!-- Home Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item {{ Route::is('mahasiswa.form') ? 'active' : '' }}">
                    <a href="{{ route('mahasiswa.form') }}">
                        <!-- Document/Form Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        Form Mahasiswa
                    </a>
                </li>
                <li class="nav-item {{ Route::is('security') ? 'active' : '' }}">
                    <a href="{{ route('security') }}">
                        <!-- Shield Check/Security Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                        Checklist Keamanan
                    </a>
                </li>
            </ul>
        </div>

        <div class="nav-section">
            <div class="nav-label">Resource</div>
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="/api/mahasiswa" target="_blank">
                        <!-- Code/API Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                        </svg>
                        API Endpoint
                    </a>
                </li>
            </ul>
        </div>

        <!-- Sidebar Profile Footer -->
        <div class="sidebar-footer">
            <div class="profile-info">
                <div class="profile-avatar">
                    <!-- Get initials dynamically -->
                    {{ substr(Auth::user()->name ?? 'FA', 0, 2) }}
                </div>
                <div class="profile-details">
                    <span class="profile-name">{{ Auth::user()->name ?? 'Fichri Aditya' }}</span>
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST" style="margin: 0; padding: 0;">
                @csrf
                <button type="submit" class="logout-btn" style="padding: 4px; width: auto;" title="Logout">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

</body>
</html>
