@extends('layouts.app')

@section('title', __('auth.register_title') . ' — Centre Dentaire du Léman')

@section('content')
    <div class="auth-page">
        <div class="auth-card">
            <h1 class="auth-card__title">{{ __('auth.register_title') }}</h1>

            <form method="POST" action="{{ route('register', ['locale' => current_locale()]) }}">
                @csrf

                <div class="form__group">
                    <label for="name" class="form__label">{{ __('auth.name') }}</label>
                    <input type="text" name="name" id="name" class="form__input @error('name') form__input--error @enderror" value="{{ old('name') }}" required autofocus>
                    @error('name')
                        <p class="form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form__group">
                    <label for="email" class="form__label">{{ __('auth.email') }}</label>
                    <input type="email" name="email" id="email" class="form__input @error('email') form__input--error @enderror" value="{{ old('email') }}" required>
                    @error('email')
                        <p class="form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form__group">
                    <label for="password" class="form__label">{{ __('auth.password') }}</label>
                    <input type="password" name="password" id="password" class="form__input @error('password') form__input--error @enderror" required>
                    @error('password')
                        <p class="form__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form__group">
                    <label for="password_confirmation" class="form__label">{{ __('auth.confirm_password') }}</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form__input" required>
                </div>

                <button type="submit" class="btn btn--secondary" style="width: 100%;">{{ __('auth.register_button') }}</button>
            </form>

            <p class="auth-card__footer">
                {{ __('auth.has_account') }}
                <a href="{{ route('login', ['locale' => current_locale()]) }}">{{ __('auth.login_link') }}</a>
            </p>
        </div>
    </div>
@endsection
