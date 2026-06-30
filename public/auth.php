<?php
session_start();

$signupErrors = $_SESSION["signup_errors"] ?? [];
$signupOld = $_SESSION["signup_old"] ?? [];

$loginErrors = $_SESSION["login_errors"] ?? [];
$loginOld = $_SESSION["login_old"] ?? [];

if (!is_array($signupErrors)) $signupErrors = [];
if (!is_array($signupOld)) $signupOld = [];
if (!is_array($loginErrors)) $loginErrors = [];
if (!is_array($loginOld)) $loginOld = [];

$mode = $_GET["mode"] ?? "";
$accountCreated = isset($_GET["created"]);

$activeView = "signup";

if ($mode === "login" || !empty($loginErrors) || $accountCreated) {
    $activeView = "login";
}

if ($mode === "signup" || !empty($signupErrors)) {
    $activeView = "signup";
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function oldValue($old, $key)
{
    return e($old[$key] ?? "");
}

function fieldError($errors, $key)
{
    return e($errors[$key] ?? "");
}

function hasError($errors, $key)
{
    return !empty($errors[$key]);
}

$isLoginView = $activeView === "login";
$isSignupView = $activeView === "signup";

unset($_SESSION["signup_errors"]);
unset($_SESSION["signup_old"]);
unset($_SESSION["login_errors"]);
unset($_SESSION["login_old"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PaperBridge | Account</title>
    <link rel="stylesheet" href="css/auth.css?v=4">
    <script src="js/auth.js?v=4" defer></script>
</head>

<body class="auth-page <?= $isLoginView ? "is-login" : "is-signup" ?>" data-auth-page>

    <svg class="svg-sprite" aria-hidden="true" focusable="false">
        <symbol id="icon-user" viewBox="0 0 24 24">
            <path d="M12 12.25c2.35 0 4.25-1.9 4.25-4.25S14.35 3.75 12 3.75 7.75 5.65 7.75 8s1.9 4.25 4.25 4.25Z" />
            <path d="M4.75 20.25c.75-3.65 3.45-5.75 7.25-5.75s6.5 2.1 7.25 5.75" />
        </symbol>

        <symbol id="icon-email" viewBox="0 0 24 24">
            <path d="M4.75 6.75h14.5v10.5H4.75V6.75Z" />
            <path d="m5.25 7.25 6.75 5.5 6.75-5.5" />
        </symbol>

        <symbol id="icon-lock" viewBox="0 0 24 24">
            <path d="M7.25 10.75h9.5v8.5h-9.5v-8.5Z" />
            <path d="M9 10.75V8.5a3 3 0 0 1 6 0v2.25" />
        </symbol>

        <symbol id="icon-eye" viewBox="0 0 24 24">
            <path d="M3.75 12s2.75-5.25 8.25-5.25S20.25 12 20.25 12 17.5 17.25 12 17.25 3.75 12 3.75 12Z" />
            <path d="M12 14.25A2.25 2.25 0 1 0 12 9.75a2.25 2.25 0 0 0 0 4.5Z" />
        </symbol>
    </svg>

    <main class="auth">
        <section class="auth__shell">

            <header class="auth__brand">
                <a href="auth.php" class="auth__logo" aria-label="PaperBridge home">
                    <span class="auth__logo-mark">PB</span>
                    <span class="auth__logo-text">PaperBridge</span>
                </a>

                <p class="auth__tagline">Turn documents into done.</p>
            </header>

            <section class="auth__layout" aria-label="PaperBridge account access">

                <div class="auth__forms">

                    <!-- SIGNUP CARD -->
                    <article
                        class="auth-card auth-card--signup"
                        id="signup-panel"
                        aria-hidden="<?= $isLoginView ? "true" : "false" ?>"
                        <?= $isLoginView ? "inert" : "" ?>>

                        <div class="auth-card__header">
                            <p class="auth-card__eyebrow">Start here</p>
                            <h1 class="auth-card__title">Create your account</h1>
                            <p class="auth-card__text">
                                Upload confusing documents, track what is missing, and get clear next steps.
                            </p>
                        </div>

                        <form class="auth-form" action="actions/register.php" method="post">

                            <div class="form-field <?= hasError($signupErrors, "fname") ? "form-field--error" : "" ?>">
                                <label class="form-field__label" for="signup-first-name">First name</label>

                                <div class="form-field__control">
                                    <svg class="form-field__icon" aria-hidden="true">
                                        <use href="#icon-user"></use>
                                    </svg>

                                    <input
                                        class="form-field__input"
                                        type="text"
                                        name="fname"
                                        id="signup-first-name"
                                        placeholder="Enter your first name"
                                        autocomplete="given-name"
                                        value="<?= oldValue($signupOld, "fname") ?>"
                                        aria-invalid="<?= hasError($signupErrors, "fname") ? "true" : "false" ?>"
                                        <?= hasError($signupErrors, "fname") ? 'aria-describedby="signup-first-name-error"' : "" ?>>
                                </div>

                                <?php if (hasError($signupErrors, "fname")): ?>
                                    <p class="form-field__error" id="signup-first-name-error">
                                        <?= fieldError($signupErrors, "fname") ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="form-field <?= hasError($signupErrors, "email") ? "form-field--error" : "" ?>">
                                <label class="form-field__label" for="signup-email">Email address</label>

                                <div class="form-field__control">
                                    <svg class="form-field__icon" aria-hidden="true">
                                        <use href="#icon-email"></use>
                                    </svg>

                                    <input
                                        class="form-field__input"
                                        type="email"
                                        name="email"
                                        id="signup-email"
                                        placeholder="Enter your email address"
                                        autocomplete="email"
                                        value="<?= oldValue($signupOld, "email") ?>"
                                        aria-invalid="<?= hasError($signupErrors, "email") ? "true" : "false" ?>"
                                        <?= hasError($signupErrors, "email") ? 'aria-describedby="signup-email-error"' : "" ?>>
                                </div>

                                <?php if (hasError($signupErrors, "email")): ?>
                                    <p class="form-field__error" id="signup-email-error">
                                        <?= fieldError($signupErrors, "email") ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="form-field <?= hasError($signupErrors, "password") ? "form-field--error" : "" ?>">
                                <label class="form-field__label" for="signup-password">Password</label>

                                <div class="form-field__control">
                                    <svg class="form-field__icon" aria-hidden="true">
                                        <use href="#icon-lock"></use>
                                    </svg>

                                    <input
                                        class="form-field__input"
                                        type="password"
                                        name="password"
                                        id="signup-password"
                                        placeholder="Create a strong password"
                                        autocomplete="new-password"
                                        aria-invalid="<?= hasError($signupErrors, "password") ? "true" : "false" ?>"
                                        <?= hasError($signupErrors, "password") ? 'aria-describedby="signup-password-error"' : "" ?>>

                                    <button
                                        class="password-toggle"
                                        type="button"
                                        data-password-toggle
                                        data-target="signup-password"
                                        aria-label="Show password">
                                        <svg aria-hidden="true">
                                            <use href="#icon-eye"></use>
                                        </svg>
                                    </button>
                                </div>

                                <?php if (hasError($signupErrors, "password")): ?>
                                    <p class="form-field__error" id="signup-password-error">
                                        <?= fieldError($signupErrors, "password") ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="form-field <?= hasError($signupErrors, "rePassword") ? "form-field--error" : "" ?>">
                                <label class="form-field__label" for="signup-confirm-password">Confirm password</label>

                                <div class="form-field__control">
                                    <svg class="form-field__icon" aria-hidden="true">
                                        <use href="#icon-lock"></use>
                                    </svg>

                                    <input
                                        class="form-field__input"
                                        type="password"
                                        name="re-password"
                                        id="signup-confirm-password"
                                        placeholder="Confirm your password"
                                        autocomplete="new-password"
                                        aria-invalid="<?= hasError($signupErrors, "rePassword") ? "true" : "false" ?>"
                                        <?= hasError($signupErrors, "rePassword") ? 'aria-describedby="signup-confirm-password-error"' : "" ?>>

                                    <button
                                        class="password-toggle"
                                        type="button"
                                        data-password-toggle
                                        data-target="signup-confirm-password"
                                        aria-label="Show password">
                                        <svg aria-hidden="true">
                                            <use href="#icon-eye"></use>
                                        </svg>
                                    </button>
                                </div>

                                <?php if (hasError($signupErrors, "rePassword")): ?>
                                    <p class="form-field__error" id="signup-confirm-password-error">
                                        <?= fieldError($signupErrors, "rePassword") ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <button class="auth-submit" type="submit">Create account</button>
                        </form>

                        <p class="auth-switch">
                            Already have an account?
                            <button class="auth-switch__button" type="button" data-auth-switch="login">
                                Log in
                            </button>
                        </p>
                    </article>

                    <!-- LOGIN CARD -->
                    <article
                        class="auth-card auth-card--login"
                        id="login-panel"
                        aria-hidden="<?= $isLoginView ? "false" : "true" ?>"
                        <?= $isSignupView ? "inert" : "" ?>>

                        <div class="auth-card__header">
                            <p class="auth-card__eyebrow">Welcome back</p>
                            <h1 class="auth-card__title">Log in to PaperBridge</h1>
                            <p class="auth-card__text">
                                Continue managing your documents, follow-ups, checklists, and drafted replies.
                            </p>
                        </div>

                        <?php if ($accountCreated): ?>
                            <div class="auth-alert auth-alert--success">
                                Account created successfully. Log in to continue.
                            </div>
                        <?php endif; ?>

                        <form class="auth-form" action="actions/login.php" method="post">

                            <div class="form-field <?= hasError($loginErrors, "email") ? "form-field--error" : "" ?>">
                                <label class="form-field__label" for="login-email">Email address</label>

                                <div class="form-field__control">
                                    <svg class="form-field__icon" aria-hidden="true">
                                        <use href="#icon-email"></use>
                                    </svg>

                                    <input
                                        class="form-field__input"
                                        type="email"
                                        name="email"
                                        id="login-email"
                                        placeholder="Enter your email address"
                                        autocomplete="email"
                                        value="<?= oldValue($loginOld, "email") ?>"
                                        aria-invalid="<?= hasError($loginErrors, "email") ? "true" : "false" ?>"
                                        <?= hasError($loginErrors, "email") ? 'aria-describedby="login-email-error"' : "" ?>>
                                </div>

                                <?php if (hasError($loginErrors, "email")): ?>
                                    <p class="form-field__error" id="login-email-error">
                                        <?= fieldError($loginErrors, "email") ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="form-field <?= hasError($loginErrors, "password") ? "form-field--error" : "" ?>">
                                <label class="form-field__label" for="login-password">Password</label>

                                <div class="form-field__control">
                                    <svg class="form-field__icon" aria-hidden="true">
                                        <use href="#icon-lock"></use>
                                    </svg>

                                    <input
                                        class="form-field__input"
                                        type="password"
                                        name="password"
                                        id="login-password"
                                        placeholder="Enter your password"
                                        autocomplete="current-password"
                                        aria-invalid="<?= hasError($loginErrors, "password") ? "true" : "false" ?>"
                                        <?= hasError($loginErrors, "password") ? 'aria-describedby="login-password-error"' : "" ?>>

                                    <button
                                        class="password-toggle"
                                        type="button"
                                        data-password-toggle
                                        data-target="login-password"
                                        aria-label="Show password">
                                        <svg aria-hidden="true">
                                            <use href="#icon-eye"></use>
                                        </svg>
                                    </button>
                                </div>

                                <?php if (hasError($loginErrors, "password")): ?>
                                    <p class="form-field__error" id="login-password-error">
                                        <?= fieldError($loginErrors, "password") ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <button class="auth-submit" type="submit">Log in</button>
                        </form>

                        <p class="auth-switch">
                            Do not have an account?
                            <button class="auth-switch__button" type="button" data-auth-switch="signup">
                                Create one
                            </button>
                        </p>
                    </article>
                </div>

                <!-- VISUAL SIDE -->
                <aside class="auth__visual" aria-hidden="true">
                    <div class="visual-card">
                        <div class="visual-card__glow visual-card__glow--one"></div>
                        <div class="visual-card__glow visual-card__glow--two"></div>

                        <div class="visual-card__content visual-card__content--signup">
                            <span class="visual-card__badge">AI workflow assistant</span>
                            <h2>From messy paperwork to clear action.</h2>
                            <p>
                                PaperBridge helps you turn forms, screenshots, PDFs, and messages into steps you can actually follow.
                            </p>
                        </div>

                        <div class="visual-card__content visual-card__content--login">
                            <span class="visual-card__badge">Your work continues</span>
                            <h2>Pick up exactly where you left off.</h2>
                            <p>
                                Track cases, see missing documents, draft replies, and keep every admin task moving forward.
                            </p>
                        </div>

                        <div class="document-graphic">
                            <div class="document-card document-card--main">
                                <span></span>
                                <span></span>
                                <span></span>
                                <div class="document-card__chip">PDF</div>
                            </div>

                            <div class="document-card document-card--small">
                                <span></span>
                                <span></span>
                                <div class="document-card__chip">DONE</div>
                            </div>

                            <div class="bridge-line">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                    </div>
                </aside>

            </section>
        </section>
    </main>

</body>

</html>