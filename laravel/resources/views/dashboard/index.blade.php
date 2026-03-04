@extends('layouts.app')

@section('title', __('dashboard.title') . ' — Centre Dentaire du Léman')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>{{ __('dashboard.title') }}</h1>
        </div>
    </section>

    <div class="container">
        <div class="dashboard">
            {{-- Sidebar --}}
            <aside class="dashboard__sidebar">
                <nav class="dashboard__sidebar-nav">
                    <a href="{{ route('dashboard', ['locale' => current_locale()]) }}" class="dashboard__sidebar-link dashboard__sidebar-link--active">{{ __('dashboard.title') }}</a>
                    <form method="POST" action="{{ route('logout', ['locale' => current_locale()]) }}">
                        @csrf
                        <button type="submit" class="dashboard__sidebar-link" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; font-family: inherit; font-size: inherit; color: inherit;">{{ __('nav.logout') }}</button>
                    </form>
                </nav>
            </aside>

            {{-- Main content --}}
            <div class="dashboard__main">
                <div class="dashboard__card">
                    <h2>{{ __('dashboard.welcome') }}, {{ auth()->user()->name }}</h2>
                    <p style="color: var(--color-text-light);">
                        {{ current_locale() === 'fr'
                            ? 'Bienvenue dans votre espace patient. Retrouvez ici vos prochains rendez-vous et vos documents.'
                            : 'Welcome to your patient area. Find your upcoming appointments and documents here.' }}
                    </p>
                </div>

                {{-- Appointments --}}
                <div class="dashboard__card">
                    <h2>{{ __('dashboard.appointments_title') }}</h2>
                    <div class="dashboard__list">
                        <div class="dashboard__list-item">
                            <span>{{ __('dashboard.appointment_1') }}</span>
                            <span>{{ __('dashboard.appointment_1_date') }}</span>
                        </div>
                        <div class="dashboard__list-item">
                            <span>{{ __('dashboard.appointment_2') }}</span>
                            <span>{{ __('dashboard.appointment_2_date') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Documents --}}
                <div class="dashboard__card">
                    <h2>{{ __('dashboard.documents_title') }}</h2>
                    <div class="dashboard__list">
                        <div class="dashboard__list-item">
                            <span>{{ __('dashboard.doc_1') }}</span>
                            <span>PDF</span>
                        </div>
                        <div class="dashboard__list-item">
                            <span>{{ __('dashboard.doc_2') }}</span>
                            <span>PDF</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
