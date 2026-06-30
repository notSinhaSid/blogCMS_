<?php
require_once __DIR__ . '/../functions/init.php';
$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login · BlogCMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="<?= asset('css/auth.css') ?>" rel="stylesheet">
</head>
<body>
<div class="auth-shell">
    <div class="auth-card surface row g-0">
        <div class="col-lg-6 auth-left d-none d-lg-flex flex-column justify-content-between">
            <div>
                <span class="badge-soft mb-3">Approved content · author workflow · admin review</span>
                <h1 class="auth-title">Sign in to keep the pipeline moving.</h1>
                <p class="auth-copy">Clean login UI for admins, authors, and later backend integration. The form structure is ready; the backend can be wired in without redesign.</p>
                <div class="auth-steps">
                    <div class="step-item"><div class="step-badge">1</div><div><strong>Role-aware access</strong><div class="auth-note">Separate author and admin workspaces.</div></div></div>
                    <div class="step-item"><div class="step-badge">2</div><div><strong>Fast content ops</strong><div class="auth-note">Publish flow stays simple and visible.</div></div></div>
                    <div class="step-item"><div class="step-badge">3</div><div><strong>Responsive layout</strong><div class="auth-note">Works on phone, tablet, and desktop.</div></div></div>
                </div>
            </div>
            <div class="auth-note">BlogCMS · dark system theme</div>
        </div>
        <div class="col-lg-6 auth-right">
            <div class="auth-form">
                <div class="mb-4">
                    <a href="<?= base_url('frontend/index.php') ?>" class="badge-soft"><i class="bi bi-arrow-left"></i> Back to site</a>
                    <h2 class="mt-3 fw-black">Welcome back</h2>
                    <p class="auth-copy">Use your email and password to continue.</p>
                </div>

                <div id="messageDiv" class="mb-3"></div>

                <form id="loginForm" method="POST" class="form-card" novalidate>
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control input-dark" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-3 position-relative">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control input-dark pe-5" placeholder="Enter password" required>
                        <button class="floating-eye" type="button" data-toggle-password="password"><i class="bi bi-eye"></i></button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <a href="#" class="text-decoration-none text-info-emphasis">Forgot password?</a>
                    </div>
                    <button class="btn btn-accent w-100 py-3 fw-semibold" type="submit">Login</button>
                    <div class="text-center mt-3 auth-note">
                        No account? <a href="<?= base_url('auth/register.php') ?>">Create one</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?php echo asset('js/login.js'); ?>"></script>
</body>
</html>
