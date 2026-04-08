@extends('layouts.app')

@section('title', t('Settings', 'الإعدادات'))

@section('content')
    <div class="settings-page">
        <h1><i class="fas fa-cog"></i> {{ t('Account Settings', 'إعدادات الحساب') }}</h1>
        <p class="subtitle">{{ t('Manage your profile and security preferences', 'إدارة ملفك الشخصي وتفضيلات الأمان') }}</p>

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="settings-card">
            <h3><i class="fas fa-user"></i> {{ t('Profile Information', 'معلومات الملف الشخصي') }}</h3>
            <form method="POST" action="{{ route('settings.profile') }}">
                @csrf
                <div class="form-group">
                    <label for="name">{{ t('Full Name', 'الاسم الكامل') }}</label>
                    <input type="text" id="name" name="name" value="{{ e($user->name) }}" required>
                </div>
                <div class="form-group">
                    <label for="email">{{ t('Email Address', 'البريد الإلكتروني') }}</label>
                    <input type="email" id="email" name="email" value="{{ e($user->email) }}" required>
                </div>
                <button type="submit" class="btn btn-primary">{{ t('Save Changes', 'حفظ التغييرات') }}</button>
            </form>
        </div>

        <div class="settings-card">
            <h3><i class="fas fa-lock"></i> {{ t('Change Password', 'تغيير كلمة المرور') }}</h3>
            <form method="POST" action="{{ route('settings.password') }}">
                @csrf
                <div class="form-group">
                    <label for="current_password">{{ t('Current Password', 'كلمة المرور الحالية') }}</label>
                    <input type="password" id="current_password" name="current_password" placeholder="{{ t('Enter current password', 'أدخل كلمة المرور الحالية') }}" required>
                </div>
                <div class="form-group">
                    <label for="new_password">{{ t('New Password', 'كلمة المرور الجديدة') }}</label>
                    <input type="password" id="new_password" name="new_password" placeholder="{{ t('At least 6 characters', '6 أحرف على الأقل') }}" required>
                </div>
                <div class="form-group">
                    <label for="new_password_confirmation">{{ t('Confirm New Password', 'تأكيد كلمة المرور الجديدة') }}</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" placeholder="{{ t('Repeat new password', 'أعد كلمة المرور الجديدة') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">{{ t('Change Password', 'تغيير كلمة المرور') }}</button>
            </form>
        </div>

        @php $prefs = $user->preferences ?? []; @endphp
        <div class="settings-card">
            <h3><i class="fas fa-heart"></i> {{ t('My Interests', 'اهتماماتي') }}</h3>
            <p style="color: var(--text-body); font-size: 0.9rem; margin-bottom: 16px;">{{ t('Select the types of places you\'re interested in. We\'ll use this to personalize your recommendations.', 'اختر أنواع الأماكن التي تهتم بها. سنستخدم هذا لتخصيص توصياتك.') }}</p>
            <form method="POST" action="{{ route('settings.preferences') }}">
                @csrf
                <div class="preferences-grid">
                    <label class="preference-option {{ in_array('Historical', $prefs) ? 'selected' : '' }}">
                        <input type="checkbox" name="preferences[]" value="Historical" {{ in_array('Historical', $prefs) ? 'checked' : '' }}>
                        <div class="pref-icon"><i class="fas fa-landmark"></i></div>
                        <span>{{ t('Historical Sites', 'مواقع تاريخية') }}</span>
                    </label>
                    <label class="preference-option {{ in_array('Nature', $prefs) ? 'selected' : '' }}">
                        <input type="checkbox" name="preferences[]" value="Nature" {{ in_array('Nature', $prefs) ? 'checked' : '' }}>
                        <div class="pref-icon"><i class="fas fa-leaf"></i></div>
                        <span>{{ t('Nature & Outdoors', 'طبيعة وأنشطة خارجية') }}</span>
                    </label>
                    <label class="preference-option {{ in_array('Religious', $prefs) ? 'selected' : '' }}">
                        <input type="checkbox" name="preferences[]" value="Religious" {{ in_array('Religious', $prefs) ? 'checked' : '' }}>
                        <div class="pref-icon"><i class="fas fa-mosque"></i></div>
                        <span>{{ t('Religious & Spiritual', 'ديني وروحاني') }}</span>
                    </label>
                    <label class="preference-option {{ in_array('Adventure', $prefs) ? 'selected' : '' }}">
                        <input type="checkbox" name="preferences[]" value="Adventure" {{ in_array('Adventure', $prefs) ? 'checked' : '' }}>
                        <div class="pref-icon"><i class="fas fa-hiking"></i></div>
                        <span>{{ t('Adventure & Sports', 'مغامرات ورياضة') }}</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top: 16px;">{{ t('Save Preferences', 'حفظ التفضيلات') }}</button>
            </form>
        </div>

        <div class="settings-card">
            <h3><i class="fas fa-info-circle"></i> {{ t('Account Info', 'معلومات الحساب') }}</h3>
            <p style="color: var(--text-body); font-size: 0.9rem;">
                {{ t('Member since', 'عضو منذ') }}: <strong>{{ $user->created_at ? $user->created_at->format('F j, Y') : 'N/A' }}</strong><br>
                {{ t('Role', 'الدور') }}: <span class="role-badge {{ $user->role }}">{{ ucfirst($user->role) }}</span>
            </p>
        </div>
    </div>
@endsection
