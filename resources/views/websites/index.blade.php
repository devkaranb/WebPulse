@extends('layouts.app');

@section('title',"Websites")

@vite(['resources/css/websites.css', 'resources/js/websites.js'])

@section('content')
<section class="add-website-card">
    @if (session('success'))
        <x-alert :class="'growl-success'" :title="'Success'" :message="session('success')" />
    @endif
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <x-alert :class="'growl-error'" :title="'Error'" :message="$error" />
        @endforeach
    @endif

    <div class="websites-header">
        <div>
            <h2>My Websites</h2>
            <p>Manage and monitor the health of your websites.</p>
        </div>

        <button type="button" class="btn-add-website" id="openWebsiteModal">
            + Add Website
        </button>
    </div>

    <!-- Website List -->
    <div class="websites-table-card">
        <div class="table-header">
            <h3>All Websites</h3>
            <span class="website-count">Your websites</span>
        </div>

        <div class="table-responsive">
            <table class="websites-table">
                <thead>
                    <tr>
                        <th>Website</th>
                        <th>URL</th>
                        <th>Status</th>
                        <th>Last Scan</th>
                        <th>Health Score</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- Replace these example rows with your Laravel loop -->
                    @foreach($data as $website)
                        <tr>
                            <td>
                                <div class="website-info">
                                    <div class="website-avatar">MP</div>
                                    <span>{{ $website->name }}</span>
                                </div>
                            </td>
                            <td>
                                <a href="{{ $website->url }}" target="_blank"
                                rel="noopener noreferrer" class="website-url">
                                    {{ parse_url($website->url, PHP_URL_HOST) }}
                                </a>
                            </td>
                            <td>
                                <span class="status-badge status-healthy">
                                    Healthy
                                </span>
                            </td>
                            <td>Not scanned</td>
                            <td>
                                <span class="health-score">—</span>
                            </td>
                            <td>
                                <div class="website-actions">
                                    <form action="/websites/{{ $website->id }}" method="POST" class="delete-website-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-website-btn">
                                            <span>🗑</span>
                                        </button>
                                    </form>
                                    <form action="{{ route('websites.show', ['website' => $website->id]) }}" method="GET">
                                        @csrf
                                        <button type="submit" class="view-report-btn">
                                            <span>📊</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>



    <!-- Add Website Popup -->
    <div class="modal-overlay" id="websiteModal" hidden>
        <div class="website-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modalTitle">

            <div class="modal-header">
                <div>
                    <h2 id="modalTitle">Add a Website</h2>
                    <p>Add a website to start monitoring its health.</p>
                </div>

                <button type="button"
                        class="modal-close"
                        id="closeWebsiteModal"
                        aria-label="Close popup">
                    &times;
                </button>
            </div>

            <!-- Keep your existing Laravel form action and CSRF protection -->
            <form id="addWebsiteForm" action="/websites/create" method="POST">
                @csrf

                <div class="form-group">
                    <label for="websiteName">Website Name</label>
                    <input
                        type="text"
                        id="websiteName"
                        name="name"
                        placeholder="e.g. My Portfolio"
                        maxlength="100"
                        required
                    >
                    <small>A name to identify your website in WebPulse.</small>
                </div>

                <div class="form-group">
                    <label for="websiteUrl">Website URL</label>
                    <input
                        type="url"
                        id="websiteUrl"
                        name="url"
                        placeholder="https://example.com"
                        maxlength="2048"
                        required
                    >
                    <small>Enter the complete URL, including https:// or http://.</small>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-cancel" id="cancelWebsiteModal">
                        Cancel
                    </button>

                    <button type="submit" class="btn-submit">
                        Add Website
                    </button>
                </div>
            </form>

        </div>
    </div>

</section>
@endsection