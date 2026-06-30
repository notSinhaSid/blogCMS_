<?php
require_once __DIR__ . '/../functions/init.php';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register · BlogCMS</title>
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
                <span class="badge-soft mb-3">Author registration · content workflow · clean handoff</span>
                <h1 class="auth-title">Create an account in a UI that does not fight the workflow.</h1>
                <p class="auth-copy">This is a front-end registration shell with the same visual language as the rest of the system. Backend wiring can stay separate.</p>
                <div class="auth-steps">
                    <div class="step-item"><div class="step-badge">1</div><div><strong>Easy author onboarding</strong><div class="auth-note">Fields are laid out for later validation.</div></div></div>
                    <div class="step-item"><div class="step-badge">2</div><div><strong>Clear password flow</strong><div class="auth-note">Eye toggles and accessible inputs included.</div></div></div>
                    <div class="step-item"><div class="step-badge">3</div><div><strong>Modern layout</strong><div class="auth-note">Consistent with admin and public pages.</div></div></div>
                </div>
            </div>
            <div class="auth-note">BlogCMS · registration workspace</div>
        </div>
        <div class="col-lg-6 auth-right">
            <div class="auth-form">
                <div class="mb-4">
                    <a href="<?= base_url('frontend/index.php') ?>" class="badge-soft"><i class="bi bi-arrow-left"></i> Back to site</a>
                    <h2 class="mt-3 fw-black">Create account</h2>
                    <p class="auth-copy">Register as an author or user. Backend role assignment can be handled later.</p>
                </div>

                <div id="messageDiv" class="mb-3"></div>

                <form id="registerForm" method="POST" class="form-card" novalidate>
                    <input type="hidden" name="action" value="register">
                    <div class="mb-3">
                        <label class="form-label">Full name</label>
                        <input type="text" name="name" class="form-control input-dark" placeholder="John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control input-dark" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-3 position-relative">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control input-dark pe-5" placeholder="Create password" required>
                        <button class="floating-eye" type="button" data-toggle-password="password"><i class="bi bi-eye"></i></button>
                    </div>
                    <div class="mb-3 position-relative">
                        <label class="form-label">Confirm password</label>
                        <input type="password" name="confirmPassword" id="confirmPassword" class="form-control input-dark pe-5" placeholder="Repeat password" required>
                        <button class="floating-eye" type="button" data-toggle-password="confirmPassword"><i class="bi bi-eye"></i></button>
                    </div>
                    <button class="btn btn-accent w-100 py-3 fw-semibold" type="submit">Create account</button>
                    <div class="text-center mt-3 auth-note">
                        Already registered? <a href="<?= base_url('auth/login.php') ?>">Sign in</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<script> const BASE_URL = "<?php echo BASE_URL; ?>";</script>
<script src="<?= asset('js/register.js') ?>"></script>
</body>
</html>
