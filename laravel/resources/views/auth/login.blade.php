@extends('layouts.app')

@section('title', __('auth.login_title') . ' — Centre Dentaire du Léman')

@section('content')
    <div class="auth-page">
        <div class="auth-card">
            <h1 class="auth-card__title">{{ __('auth.login_title') }}</h1>

            @if($errors->any())
                <div class="alert" style="background: rgba(192,57,43,0.08); color: var(--color-error); border: 1px solid rgba(192,57,43,0.2); border-radius: var(--radius-lg); padding: var(--spacing-sm); margin-bottom: var(--spacing-md); font-size: 0.9rem;">
                    {{ $errors->first('email') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login', ['locale' => current_locale()]) }}">
                @csrf

                <div class="form__group">
                    <label for="email" class="form__label">{{ __('auth.email') }}</label>
                    <input type="email" name="email" id="email" class="form__input" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form__group">
                    <label for="password" class="form__label">{{ __('auth.password') }}</label>
                    <input type="password" name="password" id="password" class="form__input" required>
                </div>

                <div class="form__group">
                    <label class="form__checkbox">
                        <input type="checkbox" name="remember">
                        {{ __('auth.remember') }}
                    </label>
                </div>

                <button type="submit" class="btn btn--secondary" style="width: 100%;">{{ __('auth.login_button') }}</button>
            </form>

            <p class="auth-card__footer">
                {{ __('auth.no_account') }}
                <a href="{{ route('register', ['locale' => current_locale()]) }}">{{ __('auth.register_link') }}</a>
            </p>
        </div>
    </div>
@endsection
