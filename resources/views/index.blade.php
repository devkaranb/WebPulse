
@vite(['resources/css/home.css', 'resources/js/home.js'])
<div class="wp-landing">

    <!-- Navigation -->
    <header class="wp-navbar">
        <a href="/" class="wp-brand">
            <span class="wp-brand-mark">
                <i class="fa-solid fa-wave-square"></i>
            </span>
            <span>WebPulse</span>
        </a>

        <nav class="wp-nav-links" id="wpNavLinks">
            <a href="#features">Features</a>
            <a href="#how-it-works">How it works</a>
            <a href="#about">About</a>
        </nav>

        <div class="wp-nav-actions">
            <a href="/auth" class="wp-login-link">Log in</a>
            <a href="/auth" class="wp-btn wp-btn-primary wp-nav-btn">
                Get started <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        </div>

        <button class="wp-menu-toggle" id="wpMenuToggle"
                type="button" aria-label="Toggle navigation"
                aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>
    </header>

    <main>

        <!-- Hero -->
        <section class="wp-hero">
            <div class="wp-hero-content">

                <div class="wp-eyebrow">
                    <span class="wp-eyebrow-dot"></span>
                    WEBSITE INTELLIGENCE, SIMPLIFIED
                </div>

                <h1>
                    Make your website
                    <span>work better.</span>
                </h1>

                <p class="wp-hero-description">
                    Find hidden issues, improve performance, strengthen SEO,
                    and understand what your website needs — all in one place.
                </p>

                <div class="wp-hero-actions">
                    <a href="/auth" class="wp-btn wp-btn-primary wp-hero-btn">
                        Start for free
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <a href="#features" class="wp-btn wp-btn-secondary">
                        Explore features
                    </a>
                </div>

                <div class="wp-hero-trust">
                    <span><i class="fa-solid fa-check"></i> Clear health reports</span>
                    <span><i class="fa-solid fa-check"></i> Actionable insights</span>
                </div>
            </div>

            <!-- Dashboard Preview -->
            <div class="wp-visual">
                <div class="wp-orb wp-orb-one"></div>
                <div class="wp-orb wp-orb-two"></div>

                <div class="wp-dashboard">

                    <div class="wp-dashboard-header">
                        <div class="wp-dashboard-heading">
                            <span class="wp-mini-label">OVERVIEW</span>
                            <h3>Website health</h3>
                        </div>

                        <span class="wp-preview-badge">
                            <span></span> Demo
                        </span>
                    </div>

                    <div class="wp-site-row">
                        <div class="wp-site-icon">
                            <i class="fa-solid fa-globe"></i>
                        </div>

                        <div class="wp-site-details">
                            <strong>yourwebsite.com</strong>
                            <span>Website audit preview</span>
                        </div>

                        <button class="wp-icon-button" type="button"
                                aria-label="More options">
                            <i class="fa-solid fa-ellipsis"></i>
                        </button>
                    </div>

                    <!-- Score -->
                    <div class="wp-score-card">
                        <div class="wp-score-copy">
                            <span class="wp-mini-label">HEALTH REPORT</span>
                            <h4>Website performance</h4>
                            <p>Everything you need to improve your site.</p>
                        </div>

                        <div class="wp-score-ring">
                            <div class="wp-score-inner">
                                <strong>92</strong>
                                <span>Health score</span>
                            </div>
                        </div>
                    </div>

                    <!-- Metrics -->
                    <div class="wp-metrics">

                        <div class="wp-metric-card">
                            <div class="wp-metric-top">
                                <span class="wp-metric-icon wp-icon-blue">
                                    <i class="fa-solid fa-gauge-high"></i>
                                </span>
                                <span class="wp-metric-arrow">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </span>
                            </div>
                            <span class="wp-metric-label">Performance</span>
                            <strong>Speed check</strong>
                            <div class="wp-progress">
                                <span style="width: 88%"></span>
                            </div>
                        </div>

                        <div class="wp-metric-card">
                            <div class="wp-metric-top">
                                <span class="wp-metric-icon wp-icon-green">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </span>
                                <span class="wp-metric-arrow">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </span>
                            </div>
                            <span class="wp-metric-label">SEO</span>
                            <strong>Search visibility</strong>
                            <div class="wp-progress wp-progress-green">
                                <span style="width: 76%"></span>
                            </div>
                        </div>

                        <div class="wp-metric-card">
                            <div class="wp-metric-top">
                                <span class="wp-metric-icon wp-icon-orange">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </span>
                                <span class="wp-metric-arrow">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </span>
                            </div>
                            <span class="wp-metric-label">Security</span>
                            <strong>Protection check</strong>
                            <div class="wp-progress wp-progress-orange">
                                <span style="width: 94%"></span>
                            </div>
                        </div>

                    </div>

                    <!-- AI Recommendation -->
                    <div class="wp-ai-card">
                        <div class="wp-ai-icon">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </div>

                        <div class="wp-ai-content">
                            <div class="wp-ai-heading">
                                <strong>AI recommendations</strong>
                                <span>SMART INSIGHTS</span>
                            </div>
                            <p>
                                Get personalized suggestions to improve your
                                website's overall health.
                            </p>
                        </div>

                        <i class="fa-solid fa-arrow-right wp-ai-arrow"></i>
                    </div>

                    <div class="wp-dashboard-footer">
                        <span><i class="fa-solid fa-circle-info"></i>
                            Illustrative dashboard preview</span>
                        <span>WebPulse</span>
                    </div>
                </div>

                <!-- Floating status card -->
                <div class="wp-floating-card">
                    <span class="wp-floating-icon">
                        <i class="fa-solid fa-check"></i>
                    </span>
                    <div>
                        <strong>One clear report</strong>
                        <span>Insights in one place</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section class="wp-features-section" id="features">
            <div class="wp-section-heading">
                <span class="wp-section-label">WHAT YOU GET</span>
                <h2>Everything your website needs.</h2>
                <p>
                    From technical issues to smarter recommendations,
                    get a clearer picture of your website's health.
                </p>
            </div>

            <div class="wp-feature-grid">

                <article class="wp-feature-card">
                    <div class="wp-feature-icon wp-icon-blue">
                        <i class="fa-solid fa-gauge-high"></i>
                    </div>
                    <h3>Performance monitoring</h3>
                    <p>
                        Identify slow pages and discover opportunities
                        to make your website faster.
                    </p>
                    <a href="/auth" class="wp-feature-link">
                        Get started <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>

                <article class="wp-feature-card">
                    <div class="wp-feature-icon wp-icon-green">
                        <i class="fa-solid fa-magnifying-glass-chart"></i>
                    </div>
                    <h3>SEO analysis</h3>
                    <p>
                        Review metadata, page titles, missing descriptions,
                        and other important SEO checks.
                    </p>
                    <a href="/auth" class="wp-feature-link">
                        Get started <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>

                <article class="wp-feature-card">
                    <div class="wp-feature-icon wp-icon-orange">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3>Website security</h3>
                    <p>
                        Check for common security configuration issues
                        and identify areas that need attention.
                    </p>
                    <a href="/auth" class="wp-feature-link">
                        Get started <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>

                <article class="wp-feature-card">
                    <div class="wp-feature-icon wp-icon-purple">
                        <i class="fa-solid fa-link"></i>
                    </div>
                    <h3>Broken link detection</h3>
                    <p>
                        Discover broken links and help visitors navigate
                        your website without unnecessary errors.
                    </p>
                    <a href="/auth" class="wp-feature-link">
                        Get started <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>

                <article class="wp-feature-card">
                    <div class="wp-feature-icon wp-icon-pink">
                        <i class="fa-solid fa-universal-access"></i>
                    </div>
                    <h3>Accessibility checks</h3>
                    <p>
                        Find common accessibility issues that can make
                        your website harder to use.
                    </p>
                    <a href="/auth" class="wp-feature-link">
                        Get started <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>

                <article class="wp-feature-card">
                    <div class="wp-feature-icon wp-icon-purple">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <h3>AI-powered insights</h3>
                    <p>
                        Understand audit findings with clear summaries
                        and practical recommendations.
                    </p>
                    <a href="/auth" class="wp-feature-link">
                        Get started <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>

            </div>
        </section>

        <!-- How it works -->
        <section class="wp-how-section" id="how-it-works">
            <div class="wp-section-heading">
                <span class="wp-section-label">HOW IT WORKS</span>
                <h2>From URL to actionable insights.</h2>
                <p>Get started without complicated setup.</p>
            </div>

            <div class="wp-steps-grid">
                <article class="wp-step">
                    <span class="wp-step-number">01</span>
                    <div class="wp-step-icon">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                    <h3>Add your website</h3>
                    <p>Enter the URL of the website you want to analyze.</p>
                </article>

                <article class="wp-step">
                    <span class="wp-step-number">02</span>
                    <div class="wp-step-icon">
                        <i class="fa-solid fa-magnifying-glass-chart"></i>
                    </div>
                    <h3>Analyze website health</h3>
                    <p>Run checks to discover common website issues.</p>
                </article>

                <article class="wp-step">
                    <span class="wp-step-number">03</span>
                    <div class="wp-step-icon">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <h3>Improve with insights</h3>
                    <p>Review findings and prioritize what to fix next.</p>
                </article>
            </div>
        </section>

        <!-- CTA -->
        <section class="wp-cta-section" id="about">
            <div class="wp-cta-content">
                <span class="wp-cta-label">YOUR NEXT STEP STARTS HERE</span>
                <h2>Build a healthier website.</h2>
                <p>
                    Get a clearer understanding of your website
                    and discover where you can make improvements.
                </p>
                <a href="/auth" class="wp-btn wp-btn-white">
                    Create your account
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="wp-cta-decoration wp-cta-decoration-one"></div>
            <div class="wp-cta-decoration wp-cta-decoration-two"></div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="wp-footer">
        <a href="/" class="wp-brand wp-footer-brand">
            <span class="wp-brand-mark">
                <i class="fa-solid fa-wave-square"></i>
            </span>
            <span>WebPulse</span>
        </a>

        <p>Better insights. Healthier websites.</p>

        <span class="wp-copyright">
            &copy; 2026 WebPulse. All rights reserved.
        </span>
    </footer>

</div>
