@extends('layouts.app')

@section('title', t('Login', 'تسجيل الدخول'))

@section('content')
    <div class="auth-page">
        <div class="auth-card">
            <h2>{{ t('Welcome Back', 'مرحباً بعودتك') }}</h2>
            <p class="auth-subtitle">{{ t('Sign in to access your Dalili account', 'سجّل دخولك للوصول إلى حسابك في دليلي') }}</p>

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label for="email">{{ t('Email Address', 'البريد الإلكتروني') }}</label>
                    <input type="email" id="email" name="email" placeholder="{{ t('your@email.com', 'بريدك@email.com') }}" required
                           value="{{ old('email') }}">
                </div>
                <div class="form-group">
                    <label for="password">{{ t('Password', 'كلمة المرور') }}</label>
                    <input type="password" id="password" name="password" placeholder="{{ t('Enter your password', 'أدخل كلمة المرور') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">{{ t('Sign In', 'تسجيل الدخول') }}</button>
            </form>

            <p class="auth-footer">
                {{ t('Don\'t have an account?', 'ليس لديك حساب؟') }} <a href="{{ route('register') }}">{{ t('Create one', 'أنشئ حساباً') }}</a>
            </p>
        </div>
    </div>
@endsection
