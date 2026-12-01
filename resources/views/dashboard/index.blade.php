@extends('layouts.app')

@section('title', 'WebPulse - Dashboard')

@section('content')

@vite(['resources/css/dashboard.css'])

<div class="dashboard-page">

    <!-- Page Header -->
    <div class="dashboard-header">
        <div>
            <h1>Website Health Dashboard</h1>
            <p>Monitor your websites, track issues, and improve website health.</p>
        </div>

        <a href="#" class="btn-primary">
            <span class="btn-icon">+</span>
            Add Website
        </a>
    </div>

    <!-- Statistics -->
    <section class="dashboard-stats">

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-blue">🌐</div>
                <span class="stat-label">Total Websites</span>
            </div>
            <h2>0</h2>
            <p class="stat-description">Websites being monitored</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-purple">🔍</div>
                <span class="stat-label">Total Scans</span>
            </div>
            <h2>0</h2>
            <p class="stat-description">Scans performed so far</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-orange">⚠️</div>
                <span class="stat-label">Issues Found</span>
            </div>
            <h2>0</h2>
            <p class="stat-description">Issues detected across websites</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-green">🕒</div>
                <span class="stat-label">Last Scan</span>
            </div>
            <h2 class="last-scan-value">---</h2>
            <p class="stat-description">Your most recent website scan</p>
        </div>

    </section>

    <!-- Websites Section -->
    <section class="websites-section">

        <div class="section-header">
            <div>
                <h2>Your Websites</h2>
                <p>Manage your websites and monitor their health.</p>
            </div>

            <a href="#" class="btn-secondary">View All</a>
        </div>

        <!-- Empty State -->
        <div class="empty-state">

            <div class="empty-state-icon">
                🌍
            </div>

            <h3>No websites added yet</h3>

            <p>
                Add your first website to start monitoring its SEO,
                performance, accessibility, broken links, and security.
            </p>

            <a href="#" class="btn-primary">
                + Add Your First Website
            </a>

        </div>

    </section>

    <!-- Recent Scans Section -->
    <section class="recent-scans-section">

        <div class="section-header">
            <div>
                <h2>Recent Scans</h2>
                <p>Review your latest website health reports.</p>
            </div>
        </div>

        <div class="recent-scans-empty">
            <div class="recent-scans-icon">📊</div>
            <p>No scans available yet.</p>
            <span>Your scan history will appear here after your first scan.</span>
        </div>

    </section>

</div>
@endsection
