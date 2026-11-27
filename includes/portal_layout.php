<?php

// Shared layout for staff and admin portals
// Set $title, $active, and $nav before calling portal_head().

// Display portal header, sidebar, and navigation
function portal_head(string $title, string $active, array $nav): void {
    $u = me();
    $portal = $GLOBALS['PORTAL'];
    ?>

    <!doctype html>
    <html lang="en" data-bs-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>
            <?= e($title) ?> · Ku Chí Tea
            <?= $portal === 'staff' ? 'Staff' : 'Admin' ?>
        </title>

        <!-- Load fonts and stylesheets -->
        <link
            href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=Figtree:wght@400;500;600;700&display=swap"
            rel="stylesheet"
        >

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet"
        >

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
            rel="stylesheet"
        >

        <link
            href="<?= e(url('assets/css/app.css')) ?>"
            rel="stylesheet"
        >
    </head>

    <body>
        <div class="dash">

            <!-- Sidebar navigation -->
            <aside class="side no-print">
                <img
                    src="<?= e(url('assets/img/logo.png')) ?>"
                    alt="Ku Chí Tea"
                >

                <!-- Display current user role -->
                <div class="text-center small text-secondary mb-3">
                    <?= $u['role'] === 'owner'
                        ? 'Owner'
                        : ($u['role'] === 'admin' ? 'Administrator' : 'Staff') ?>
                </div>

                <!-- Navigation links -->
                <nav class="nav flex-column gap-1">
                    <?php foreach ($nav as $file => [$icon, $label]): ?>
                        <a
                            class="nav-link <?= $file === $active ? 'active' : '' ?>"
                            href="<?= e(url(($portal === 'staff' ? 'staff/' : 'admin/') . $file)) ?>"
                        >
                            <i class="bi bi-<?= e($icon) ?>"></i>
                            <?= e($label) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <hr style="border-color:var(--line)">

                <!-- Current user information -->
                <div class="small px-2 mb-2">
                    <div class="text-truncate">
                        <b><?= e($u['name']) ?></b>
                    </div>

                    <div class="text-secondary text-truncate">
                        <?= e($u['email']) ?>
                    </div>
                </div>

                <!-- Sign out button -->
                <a
                    class="btn btn-soft btn-sm w-100"
                    href="<?= e(url(($portal === 'staff' ? 'staff/' : 'admin/') . 'logout.php')) ?>"
                >
                    <i class="bi bi-box-arrow-left"></i>
                    Sign out
                </a>
            </aside>

            <!-- Main page content -->
            <main class="main">

                <!-- Display session messages -->
                <?php foreach (flash() as [$t, $m]): ?>
                    <div class="alert alert-<?= e($t) ?>" role="alert">
                        <?= e($m) ?>
                    </div>
                <?php endforeach; ?>

<?php
}

// Display portal footer and scripts
function portal_foot(string $script = ''): void {
    ?>

            </main>
        </div>

        <!-- Load Bootstrap JavaScript -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <?= $script ?>
    </body>
    </html>

<?php
}

// Handle login for customer, staff, and admin portals
function login_page(
    string $portal,
    string $heading,
    string $blurb,
    string $home,
    ?array $switch = null   // optional link to the other portal: ['label' => '...', 'url' => '...']
): void {
    $err = null;
    $email = '';

    // Redirect users who are already signed in
    if (me() && in_array(me()['role'], PORTAL_ROLES[$portal], true)) {
        redirect($home);
    }

    // Process login form
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = strtolower(post('email'));

        // Validate session and login details
        if (!csrf_ok()) {
            $err = 'Your session expired. Please try again.';
        } elseif (!captcha_ok()) {
            // Block bots: reCAPTCHA (localhost) or the built-in security question (QR / phone)
            $err = captcha_error();
        } elseif (
            !filter_var($email, FILTER_VALIDATE_EMAIL)
            || post('password') === ''
        ) {
            $err = 'Enter your email and password.';
        } else {
            // Check email + password. If they are right, the next step is face recognition
            // (the person is not signed in until the face step passes).
            $r = attempt_login(
                $email,
                (string)($_POST['password'] ?? ''),
                $portal,
                true,
                safe_next($_GET['next'] ?? '', $home)
            );

            if (!empty($r['ok'])) {
                redirect($portal . '/face.php');
            }

            $err = $r['error'] ?? 'Wrong email or password.';
        }
    }
    // Use the same header and footer as the customer website
    $title = $heading;
    include __DIR__ . '/header.php';
    ?>

    <!-- Login form container -->
    <div class="container auth-wrap">
        <div class="panel auth-card">

            <!-- Website logo -->
            <img
                src="<?= e(url('assets/img/logo.png')) ?>"
                alt="Ku Chí Tea"
                style="height:84px;display:block;margin:0 auto 1rem"
            >

            <!-- Login heading -->
            <h1 class="h4 text-center">
                <?= e($heading) ?>
            </h1>

            <!-- Display login error -->
            <?php if ($err): ?>
                <div class="alert alert-danger" role="alert">
                    <?= e($err) ?>
                </div>
            <?php endif; ?>

            <!-- Login form -->
            <form method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label" for="email">
                        Email
                    </label>

                    <input
                        class="form-control"
                        type="email"
                        id="email"
                        name="email"
                        value="<?= e($email) ?>"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">
                        Password
                    </label>

                    <div class="input-group">
                        <input
                            class="form-control"
                            type="password"
                            id="password"
                            name="password"
                            required
                        >

                        <!-- Show or hide the password -->
                        <button
                            class="btn btn-soft"
                            type="button"
                            id="togglePassword"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- reCAPTCHA -->
                <div class="mb-3">
                    <?= captcha_html() ?>
                </div>

                <button class="btn btn-primary w-100">
                    Continue
                </button>
            </form>

            <script>
                (function () {
                    var input = document.getElementById('password');
                    var btn = document.getElementById('togglePassword');
                    var icon = document.getElementById('togglePasswordIcon');

                    btn.addEventListener('click', function () {
                        var show = input.type === 'password';

                        input.type = show ? 'text' : 'password';
                        icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
                        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                        btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                    });
                })();
            </script>

            <!-- Other options (switch portal / go back) -->
            <div class="auth-alt">
                <?php if ($switch): ?>
                    <a class="btn btn-outline-light btn-sm auth-switch" href="<?= e(url($switch['url'])) ?>">
                        <i class="bi bi-person-badge" aria-hidden="true"></i>
                        <?= e(preg_replace('/\s*→\s*$/u', '', $switch['label'])) ?>
                    </a>
                <?php endif; ?>

                <a class="auth-back" href="<?= e(url('index.php')) ?>">
                    <i class="bi bi-house-door" aria-hidden="true"></i>
                    Back to the website
                </a>
            </div>

        </div>
    </div>

    <?php
    include __DIR__ . '/footer.php';
}