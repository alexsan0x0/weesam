@php
    $currentRoute = Route::currentRouteName();
    $user = Auth::user();
    $toggleLang = $isArabic ? 'en' : 'ar';
    $langParams = request()->query();
    $langParams['lang'] = $toggleLang;
    $langUrl = url()->current() . '?' . http_build_query($langParams);
@endphp

<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="{{ route('home') }}" class="nav-logo">
            <i class="fas fa-compass"></i>
            <span>Dalili</span>
        </a>

        <ul class="nav-links" id="navLinks">
            <li><a href="{{ route('home') }}" class="{{ $currentRoute === 'home' ? 'active' : '' }}">{{ t('Home', 'الرئيسية') }}</a></li>
            @auth
            <li><a href="{{ route('map') }}" class="{{ $currentRoute === 'map' ? 'active' : '' }}">{{ t('Explore Map', 'استكشف الخريطة') }}</a></li>
            <li><a href="{{ route('timeline') }}" class="{{ $currentRoute === 'timeline' ? 'active' : '' }}">{{ t('Timeline', 'الخط الزمني') }}</a></li>
            @endauth
            <li><a href="{{ route('about') }}" class="{{ $currentRoute === 'about' ? 'active' : '' }}">{{ t('About', 'حول') }}</a></li>
            @auth
                <li><a href="{{ route('favorites') }}" class="{{ $currentRoute === 'favorites' ? 'active' : '' }}">{{ t('Favorites', 'المفضلة') }}</a></li>
                <li class="nav-user-dropdown">
                    <button class="user-avatar-btn" id="userAvatarBtn" title="{{ e($user->name) }}">
                        <span class="user-avatar-circle">{{ mb_strtoupper(mb_substr($user->name, 0, 1, 'UTF-8'), 'UTF-8') }}</span>
                    </button>
                    <div class="user-dropdown" id="userDropdown">
                        <div class="dropdown-header">
                            <span class="dropdown-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1, 'UTF-8'), 'UTF-8') }}</span>
                            <div class="dropdown-user-info">
                                <strong>{{ e($user->name) }}</strong>
                                <small>{{ e($user->email) }}</small>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('settings') }}" class="dropdown-item"><i class="fas fa-cog"></i> {{ t('Settings', 'الإعدادات') }}</a>
                        @if($user->isAdmin())
                        <a href="{{ route('admin') }}" class="dropdown-item"><i class="fas fa-shield-alt"></i> {{ t('Admin Panel', 'لوحة التحكم') }}</a>
                        @endif
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="dropdown-item dropdown-logout" style="width:100%;border:none;background:none;cursor:pointer;text-align:{{ $isArabic ? 'right' : 'left' }};font:inherit;color:inherit;padding:10px 16px;">
                                <i class="fas fa-sign-out-alt"></i> {{ t('Logout', 'تسجيل الخروج') }}
                            </button>
                        </form>
                    </div>
                </li>
            @else
                <li><a href="{{ route('login') }}" class="btn-login {{ $currentRoute === 'login' ? 'active' : '' }}">{{ t('Login', 'دخول') }}</a></li>
            @endauth
        </ul>

        <a href="{{ $langUrl }}" class="btn-lang" title="{{ $isArabic ? 'Switch to English' : 'التبديل للعربية' }}">
            <i class="fas fa-globe"></i>
            <span>{{ $isArabic ? 'EN' : 'عربي' }}</span>
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>
