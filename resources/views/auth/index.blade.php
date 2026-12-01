@vite(['resources/css/auth.css', 'resources/js/auth.js'])
<div class="wp-auth-page">

    <header class="wp-auth-navbar">
        <a href="/" class="wp-auth-brand">
            <span class="wp-auth-brand-icon">
                <i class="fa-solid fa-wave-square"></i>
            </span>
            <span>WebPulse</span>
        </a>

    </header>

    <main class="wp-auth-main">

        <!-- Left branding panel -->
        <section class="wp-auth-aside">
            <div class="wp-auth-aside-content">

                <span class="wp-auth-eyebrow">
                    <span class="wp-auth-live-dot"></span>
                    YOUR WEBSITE. YOUR CONTROL.
                </span>

                <h1>
                    Better websites
                    start with <span>better insights.</span>
                </h1>

                <p>
                    Monitor website health, uncover hidden issues,
                    and get practical recommendations to improve
                    your online presence.
                </p>

                <div class="wp-auth-benefits">
                    <div>
                        <span class="wp-auth-benefit-icon">
                            <i class="fa-solid fa-gauge-high"></i>
                        </span>
                        <span>
                            <strong>Performance insights</strong>
                            <small>Discover opportunities to improve speed.</small>
                        </span>
                    </div>

                    <div>
                        <span class="wp-auth-benefit-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </span>
                        <span>
                            <strong>Website health checks</strong>
                            <small>Find issues that deserve attention.</small>
                        </span>
                    </div>

                    <div>
                        <span class="wp-auth-benefit-icon">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </span>
                        <span>
                            <strong>AI-powered recommendations</strong>
                            <small>Understand what to improve next.</small>
                        </span>
                    </div>
                </div>

                <div class="wp-auth-aside-footer">
                    <span class="wp-auth-footer-line"></span>
                    <span>One dashboard. A clearer picture of your website.</span>
                </div>
            </div>

            <div class="wp-auth-decoration wp-auth-decoration-one"></div>
            <div class="wp-auth-decoration wp-auth-decoration-two"></div>
        </section>

        <!-- Right authentication panel -->
        <section class="wp-auth-form-section">
            <div class="wp-auth-card">

                <div class="wp-auth-mobile-logo">
                    <span class="wp-auth-brand-icon">
                        <i class="fa-solid fa-wave-square"></i>
                    </span>
                    <span>WebPulse</span>
                </div>

                <div class="wp-auth-heading">
                    <span class="wp-auth-small-label">YOUR WORKSPACE AWAITS</span>
                    <h2 id="wpAuthTitle">Welcome back</h2>
                    <p id="wpAuthSubtitle">
                        Sign in to continue to your dashboard.
                    </p>
                </div>

                <!-- Login / Signup switch -->
                <div class="wp-auth-tabs" role="tablist"
                     aria-label="Authentication mode">
                    <button type="button"
                            class="wp-auth-tab active"
                            id="wpLoginTab"
                            role="tab"
                            aria-selected="true">
                        Log in
                    </button>

                    <button type="button"
                            class="wp-auth-tab"
                            id="wpSignupTab"
                            role="tab"
                            aria-selected="false">
                        Create account
                    </button>
                </div>

                <!-- Google OAuth placeholder -->
                <button type="button" class="wp-auth-google"
                        id="wpGoogleButton">
                    <svg width="19" height="19" viewBox="0 0 48 48"
                         aria-hidden="true">
                        <path fill="#EA4335"
                              d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"
                              transform="translate(0 4)"/>
                        <path fill="#4285F4"
                              d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.73 7.18l7.64 5.93c4.46-4.12 7.13-10.2 7.13-17.58z"/>
                        <path fill="#FBBC05"
                              d="M10.53 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a23.9 23.9 0 0 0 0 21.56l7.98-6.19z"
                              transform="translate(0 -2)"/>
                        <path fill="#34A853"
                              d="M24 48c6.48 0 11.93-2.13 15.9-5.78l-7.64-5.93c-2.13 1.43-4.88 2.28-8.26 2.28-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    <span id="wpGoogleText">Continue with Google</span>
                </button>

                <div class="wp-auth-divider">
                    <span></span>
                    <small>OR CONTINUE WITH EMAIL</small>
                    <span></span>
                </div>

                <form class="wp-auth-form" id="wpAuthForm">

                    <div class="wp-auth-name-field" id="wpNameField"
                         hidden>
                        <label for="wpFullName">Full name</label>
                        <div class="wp-auth-input-wrap">
                            <i class="fa-regular fa-user"></i>
                            <input type="text" id="wpFullName"
                                   name="name" autocomplete="name"
                                   placeholder="Enter your full name"
                                   disabled>
                        </div>
                        <small class="wp-auth-field-error"
                               id="wpNameError"></small>
                    </div>

                    <div class="wp-auth-field">
                        <label for="wpEmail">Email address</label>
                        <div class="wp-auth-input-wrap">
                            <i class="fa-regular fa-envelope"></i>
                            <input type="email" id="wpEmail"
                                   name="email" autocomplete="email"
                                   placeholder="you@example.com"
                                   required>
                        </div>
                        <small class="wp-auth-field-error"
                               id="wpEmailError"></small>
                    </div>

                    <div class="wp-auth-field">
                        <div class="wp-auth-label-row">
                            <label for="wpPassword">Password</label>
                            <a href="#forgot-password"
                               id="wpForgotPassword">Forgot password?</a>
                        </div>

                        <div class="wp-auth-input-wrap">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="wpPassword"
                                   name="password"
                                   autocomplete="current-password"
                                   placeholder="Enter your password"
                                   minlength="8" required>
                            <button type="button"
                                    class="wp-auth-password-toggle"
                                    data-target="wpPassword"
                                    aria-label="Show password">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        <small class="wp-auth-field-error"
                               id="wpPasswordError"></small>
                    </div>

                    <div class="wp-auth-field" id="wpConfirmField" hidden>
                        <label for="wpConfirmPassword">
                            Confirm password
                        </label>
                        <div class="wp-auth-input-wrap">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" id="wpConfirmPassword"
                                   name="password_confirmation"
                                   autocomplete="new-password"
                                   placeholder="Re-enter your password"
                                   minlength="8" disabled>
                            <button type="button"
                                    class="wp-auth-password-toggle"
                                    data-target="wpConfirmPassword"
                                    aria-label="Show password">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        <small class="wp-auth-field-error"
                               id="wpConfirmError"></small>
                    </div>

                    <div class="wp-auth-form-options" id="wpRememberRow">
                        <label class="wp-auth-checkbox">
                            <input type="checkbox" name="remember"
                                   id="wpRemember">
                            <span>Remember me</span>
                        </label>
                    </div>

                    <div class="wp-auth-form-options" id="wpTermsRow" hidden>
                        <label class="wp-auth-checkbox">
                            <input type="checkbox" id="wpTerms"
                                   disabled>
                            <span>
                                I agree to the
                                <a href="/terms">Terms</a> and
                                <a href="/privacy">Privacy Policy</a>.
                            </span>
                        </label>
                        <small class="wp-auth-field-error"
                               id="wpTermsError"></small>
                    </div>

                    <div class="wp-auth-notice" id="wpAuthNotice"
                         role="status" aria-live="polite" hidden></div>

                    <button type="submit"
                            class="wp-btn wp-btn-primary wp-auth-submit"
                            id="wpAuthSubmit">
                        <span id="wpSubmitText">Sign in to WebPulse</span>
                        <i class="fa-solid fa-arrow-right"
                           id="wpSubmitIcon"></i>
                    </button>
                </form>

                <p class="wp-auth-switch-text" id="wpSwitchText">
                    Don't have an account?
                    <button type="button" id="wpSwitchToSignup">
                        Create an account
                    </button>
                </p>

                <div class="wp-auth-secure-note">
                    <i class="fa-solid fa-shield-halved"></i>
                    Your workspace starts here.
                </div>
            </div>

            <p class="wp-auth-bottom-note">
                &copy; 2026 WebPulse. All rights reserved.
            </p>
        </section>
    </main>
</div>
