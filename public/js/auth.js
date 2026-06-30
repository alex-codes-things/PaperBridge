const authPage = document.querySelector("[data-auth-page]");

const signupPanel = document.getElementById("signup-panel");
const loginPanel = document.getElementById("login-panel");

const switchButtons = document.querySelectorAll("[data-auth-switch]");
const passwordToggleButtons = document.querySelectorAll("[data-password-toggle]");

function setPanelAccess(activeView) {
    const isLogin = activeView === "login";

    if (!signupPanel || !loginPanel) return;

    if (isLogin) {
        signupPanel.setAttribute("aria-hidden", "true");
        signupPanel.setAttribute("inert", "");

        loginPanel.setAttribute("aria-hidden", "false");
        loginPanel.removeAttribute("inert");
    } else {
        loginPanel.setAttribute("aria-hidden", "true");
        loginPanel.setAttribute("inert", "");

        signupPanel.setAttribute("aria-hidden", "false");
        signupPanel.removeAttribute("inert");
    }
}

function setAuthView(view) {
    if (!authPage) return;

    const isLogin = view === "login";

    if (document.activeElement && document.activeElement instanceof HTMLElement) {
        document.activeElement.blur();
    }

    authPage.classList.toggle("is-login", isLogin);
    authPage.classList.toggle("is-signup", !isLogin);

    setPanelAccess(view);

    const url = new URL(window.location.href);
    url.searchParams.set("mode", view);
    url.searchParams.delete("created");
    window.history.replaceState({}, "", url);
}

switchButtons.forEach((button) => {
    button.addEventListener("click", () => {
        const targetView = button.dataset.authSwitch;

        if (targetView !== "login" && targetView !== "signup") return;

        setAuthView(targetView);
    });
});

passwordToggleButtons.forEach((button) => {
    const inputId = button.dataset.target;
    const input = document.getElementById(inputId);

    if (!input) return;

    button.addEventListener("click", () => {
        const shouldShowPassword = input.type === "password";

        input.type = shouldShowPassword ? "text" : "password";

        button.classList.toggle("is-visible", shouldShowPassword);
        button.setAttribute(
            "aria-label",
            shouldShowPassword ? "Hide password" : "Show password"
        );
    });
});