
(() => {
    const root = document.querySelector(".wp-auth-page");

    if (!root) return;

    const get = (id) => root.querySelector(`#${id}`);

    const form = get("wpAuthForm");
    const loginTab = get("wpLoginTab");
    const signupTab = get("wpSignupTab");
    const nameField = get("wpNameField");
    const confirmField = get("wpConfirmField");
    const rememberRow = get("wpRememberRow");
    const termsRow = get("wpTermsRow");
    const forgotPassword = get("wpForgotPassword");
    const switchText = get("wpSwitchText");
    const notice = get("wpAuthNotice");
    const submitButton = get("wpAuthSubmit");

    let mode = "login";

    function clearErrors() {
        root.querySelectorAll(".wp-auth-field-error").forEach((el) => {
            el.textContent = "";
        });

        notice.hidden = true;
        notice.textContent = "";
        notice.className = "wp-auth-notice";
    }

    function showNotice(message, type = "") {
        notice.textContent = message;
        notice.className = "wp-auth-notice";

        if (type) {
            notice.classList.add(`wp-auth-notice-${type}`);
        }

        notice.hidden = false;
    }

    function setMode(nextMode) {
        mode = nextMode;
        const isSignup = mode === "signup";

        clearErrors();

        loginTab.classList.toggle("active", !isSignup);
        signupTab.classList.toggle("active", isSignup);

        loginTab.setAttribute("aria-selected", String(!isSignup));
        signupTab.setAttribute("aria-selected", String(isSignup));

        get("wpAuthTitle").textContent = isSignup
            ? "Create your account"
            : "Welcome back";

        get("wpAuthSubtitle").textContent = isSignup
            ? "Set up your workspace and start improving your website."
            : "Sign in to continue to your dashboard.";

        get("wpGoogleText").textContent = isSignup
            ? "Sign up with Google"
            : "Continue with Google";

        get("wpSubmitText").textContent = isSignup
            ? "Create your account"
            : "Sign in to WebPulse";

        nameField.hidden = !isSignup;
        confirmField.hidden = !isSignup;
        rememberRow.hidden = isSignup;
        termsRow.hidden = !isSignup;
        forgotPassword.hidden = isSignup;

        get("wpFullName").disabled = !isSignup;
        get("wpFullName").required = isSignup;

        get("wpConfirmPassword").disabled = !isSignup;
        get("wpConfirmPassword").required = isSignup;

        get("wpTerms").disabled = !isSignup;
        get("wpTerms").required = isSignup;

        get("wpPassword").autocomplete = isSignup
            ? "new-password"
            : "current-password";

        switchText.innerHTML = isSignup
            ? 'Already have an account? <button type="button" id="wpSwitchToLogin">Log in</button>'
            : 'Don\'t have an account? <button type="button" id="wpSwitchToSignup">Create an account</button>';

        get("wpSwitchToLogin")?.addEventListener("click", () => {
            setMode("login");
        });

        get("wpSwitchToSignup")?.addEventListener("click", () => {
            setMode("signup");
        });
    }

    loginTab.addEventListener("click", () => setMode("login"));
    signupTab.addEventListener("click", () => setMode("signup"));

    // Show / hide passwords
    root.querySelectorAll(".wp-auth-password-toggle").forEach((button) => {
        button.addEventListener("click", () => {
            const input = get(button.dataset.target);
            const showPassword = input.type === "password";

            input.type = showPassword ? "text" : "password";

            button.innerHTML = showPassword
                ? '<i class="fa-regular fa-eye-slash"></i>'
                : '<i class="fa-regular fa-eye"></i>';

            button.setAttribute(
                "aria-label",
                showPassword ? "Hide password" : "Show password"
            );
        });
    });

    // Google OAuth placeholder
    get("wpGoogleButton").addEventListener("click", () => {
        showNotice(
            "Google sign-in will be available when OAuth is connected.",
            "error"
        );
    });

    // Forgot password placeholder
    forgotPassword.addEventListener("click", (event) => {
        event.preventDefault();

        showNotice(
            "Password recovery will be available when authentication is connected."
        );
    });

    // Frontend validation only. No credentials are sent or stored.
    form.addEventListener("submit", (event) => {
        event.preventDefault();
        clearErrors();

        if (!form.reportValidity()) return;

        const email = get("wpEmail").value.trim();
        const password = get("wpPassword").value;
        let valid = true;

        if (mode === "signup") {
            const name = get("wpFullName").value.trim();
            const confirmation = get("wpConfirmPassword").value;

            if (!name) {
                get("wpNameError").textContent = "Please enter your name.";
                valid = false;
            }

            if (password !== confirmation) {
                get("wpConfirmError").textContent =
                    "The passwords do not match.";
                valid = false;
            }

            if (!get("wpTerms").checked) {
                get("wpTermsError").textContent =
                    "Please accept the Terms and Privacy Policy.";
                valid = false;
            }
        }

        if (!email || !password) {
            valid = false;
        }

        if (!valid) return;

        showNotice(
            mode === "signup"
                ? "The signup UI is ready. Connect your Laravel registration endpoint to create an account."
                : "The login UI is ready. Connect your Laravel login endpoint to sign in."
        );
    });

    setMode("login");
})();
