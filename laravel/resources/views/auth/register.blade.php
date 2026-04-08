@extends('layouts.app')

@section('title', t('Register', 'إنشاء حساب'))

@section('content')
    <div class="auth-page">
        <div class="auth-card">
            <h2>{{ t('Create Account', 'إنشاء حساب') }}</h2>
            <p class="auth-subtitle">{{ t('Join Dalili and start exploring Jordan', 'انضم إلى دليلي وابدأ استكشاف الأردن') }}</p>

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group">
                    <label for="name">{{ t('Full Name', 'الاسم الكامل') }}</label>
                    <input type="text" id="name" name="name" placeholder="{{ t('Your full name', 'اسمك الكامل') }}" required
                           value="{{ old('name') }}">
                </div>
                <div class="form-group">
                    <label for="email">{{ t('Email Address', 'البريد الإلكتروني') }}</label>
                    <input type="email" id="email" name="email" placeholder="{{ t('your@email.com', 'بريدك@email.com') }}" required
                           value="{{ old('email') }}">
                </div>
                <div class="form-group">
                    <label for="password">{{ t('Password', 'كلمة المرور') }}</label>
                    <input type="password" id="password" name="password" placeholder="{{ t('At least 6 characters', '6 أحرف على الأقل') }}" required>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">{{ t('Confirm Password', 'تأكيد كلمة المرور') }}</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="{{ t('Repeat your password', 'أعد كلمة المرور') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">{{ t('Create Account', 'إنشاء حساب') }}</button>
            </form>

            <p class="auth-footer">
                {{ t('Already have an account?', 'لديك حساب بالفعل؟') }} <a href="{{ route('login') }}">{{ t('Sign in', 'سجّل دخولك') }}</a>
            </p>
        </div>
    </div>
@endsection
