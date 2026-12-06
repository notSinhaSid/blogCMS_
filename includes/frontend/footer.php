</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <a class="brand mb-3" href="<?= base_url('frontend/index.php') ?>">
                    <img src="<?= asset('images/brand/logo-mark.svg') ?>" alt="" width="38" height="38">
                    <span class="brand-word">Blog<span>CMS</span></span>
                </a>
                <p class="footer-about">A home for thoughtful, independent writing. Every story is reviewed by our editors before it goes live.</p>
                <a class="btn btn-ink btn-sm mt-2" href="<?= base_url('auth/register.php') ?>"><i class="bi bi-pen"></i> Write for us</a>
            </div>
            <div class="col-6 col-lg-2 offset-lg-1">
                <h4 class="footer-title">Explore</h4>
                <ul class="footer-links">
                    <li><a href="<?= base_url('frontend/index.php') ?>">Home</a></li>
                    <li><a href="<?= base_url('frontend/blogs.php') ?>">Latest stories</a></li>
                    <li><a href="<?= base_url('frontend/category.php') ?>">All topics</a></li>
                    <li><a href="<?= base_url('frontend/author.php') ?>">Writers</a></li>
                    <li><a href="<?= base_url('frontend/search.php') ?>">Search</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h4 class="footer-title">Topics</h4>
                <ul class="footer-links">
                    <?php foreach (array_slice($navCategories ?? [], 0, 5) as $c): ?>
                        <li><a href="<?= base_url('frontend/category.php?slug=' . urlencode($c['slug'])) ?>"><?= e($c['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-3">
                <h4 class="footer-title">Contributors</h4>
                <ul class="footer-links">
                    <li><a href="<?= base_url('auth/register.php') ?>">Become an author</a></li>
                    <li><a href="<?= base_url('auth/login.php') ?>">Author sign in</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> BlogCMS. All rights reserved.</span>
            <a href="#main" class="to-top"><i class="bi bi-arrow-up"></i> Back to top</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/site.js') ?>"></script>
</body>
</html>
