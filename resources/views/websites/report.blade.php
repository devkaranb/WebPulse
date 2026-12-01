@extends('layouts.app');

@section('title',"Websites - Report")

@vite(['resources/css/websites.css'])

@section('content')
<section class="website-details-page">

    <!-- Page Header -->
    <header class="details-header">
        <div class="details-heading">
            <a href="/websites" class="back-link">
                &larr; Back to Websites
            </a>
            <h1>{{ $website->name }}</h1>
            <p>Monitor your website health and view scan reports.</p>
        </div>

        <button type="button" class="btn-scan">
            <span>↻</span> Scan Website
        </button>
    </header>

    <!-- Website Overview -->
    <div class="website-overview-card">

        <div class="overview-main">
            <div class="overview-icon">🌐</div>

            <div class="overview-info">
                <h2>{{ $website->name }}</h2>

                <a href="{{ $website->url }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="overview-url">
                    {{ $website->url }}
                    <span>↗</span>
                </a>

                <p class="added-date">{{ $website->created_at->format('F j, Y') }}</p>
            </div>
        </div>

        <div class="overview-status">
            <span class="status-dot"></span>
            Not Scanned
        </div>

    </div>

    <!-- Health Summary -->
    <div class="health-summary-grid">

        <div class="health-card">
            <div class="health-card-header">
                <span>Health Score</span>
                <div class="health-icon blue-icon">◉</div>
            </div>

            <div class="health-value">—<span>/100</span></div>
            <p>No health report available yet.</p>
        </div>

        <div class="health-card">
            <div class="health-card-header">
                <span>Health Status</span>
                <div class="health-icon gray-icon">♡</div>
            </div>

            <div class="health-status-value">Not Scanned</div>
            <p>Your website hasn't been analyzed yet.</p>
        </div>

        <div class="health-card">
            <div class="health-card-header">
                <span>Last Scan</span>
                <div class="health-icon purple-icon">◷</div>
            </div>

            <div class="health-status-value">Never</div>
            <p>No previous scans found.</p>
        </div>

    </div>

    <!-- Latest Report -->
    <div class="latest-report-card">

        <div class="report-header">
            <div>
                <h2>Latest Health Report</h2>
                <p>Your website analysis and recommendations.</p>
            </div>

            <span class="report-label">Latest Report</span>
        </div>

        <div class="report-empty-state">
            <div class="report-empty-icon">📊</div>

            <h3>No report available yet</h3>

            <p>
                Run your first website scan to discover potential
                performance, SEO, accessibility, and security issues.
            </p>

            <button type="button" class="btn-scan-secondary">
                <span>↻</span> Scan Website
            </button>
        </div>

    </div>

    <!-- Website Information -->
    <div class="website-info-card">

        <div class="info-card-header">
            <h2>Website Information</h2>
        </div>

        <div class="info-grid">

            <div class="info-item">
                <span>Website Name</span>
                <strong>My Portfolio</strong>
            </div>

            <div class="info-item">
                <span>Website URL</span>
                <strong>https://example.com</strong>
            </div>

            <div class="info-item">
                <span>Date Added</span>
                <strong>{{ $website->created_at->format('F j, Y') }}</strong>
            </div>

            <div class="info-item">
                <span>Monitoring Status</span>
                <strong class="monitoring-status">
                    <span></span> Registered
                </strong>
            </div>

        </div>

    </div>
</section>
@endsection
