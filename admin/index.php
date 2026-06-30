<?php
require_once __DIR__ . '/../functions/init.php';
$pageTitle = 'Admin Login';
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login · BlogCMS</title>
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
                <span class="badge-soft mb-3"><i class="bi bi-shield-lock"></i> Admin workspace</span>
                <h1 class="auth-title">Manage the publishing pipeline from a single control surface.</h1>
                <p class="auth-copy">This admin login screen matches the rest of the project and keeps the later backend integration straightforward.</p>
                <div class="auth-steps">
                    <div class="step-item"><div class="step-badge">1</div><div><strong>Moderate blog approvals</strong><div class="auth-note">Pending content stays visible.</div></div></div>
                    <div class="step-item"><div class="step-badge">2</div><div><strong>Handle categories</strong><div class="auth-note">Keep taxonomy clean and predictable.</div></div></div>
                    <div class="step-item"><div class="step-badge">3</div><div><strong>Track authors</strong><div class="auth-note">See who is contributing to the system.</div></div></div>
                </div>
            </div>
            <div class="auth-note">BlogCMS · admin login</div>
        </div>
        <div class="col-lg-6 auth-right">
            <div class="auth-form">
                <div class="mb-4">
                    <a href="<?= base_url('frontend/index.php') ?>" class="badge-soft"><i class="bi bi-arrow-left"></i> Back to site</a>
                    <h2 class="mt-3 fw-black">Admin sign in</h2>
                    <p class="auth-copy">Use your administrative credentials.</p>
                </div>

                <div id="messageDiv" class="mb-3"></div>

                <form id="adminLoginForm" method="POST" class="form-card">
                    <input type="hidden" name="action" value="admin-login">
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control input-dark" placeholder="admin@example.com" required>
                    </div>
                    <div class="mb-3 position-relative">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="adminPassword" class="form-control input-dark pe-5" placeholder="Admin password" required>
                        <button class="floating-eye" type="button" data-toggle-password="adminPassword"><i class="bi bi-eye"></i></button>
                    </div>
                    <button class="btn btn-accent w-100 py-3 fw-semibold" type="submit">Enter dashboard</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- jquery js -->
<script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>
<script src="<?= asset('js/admin/admin.index.js') ?>"></script>
</body>
</html>
