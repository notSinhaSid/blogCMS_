<?php
require_once __DIR__ . '/../../functions/init.php';
require_once __DIR__ . '/../../middleware/roleCheck.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Category.php';

checkRole(['author']);

$dbObj       = new Database();
$conn        = $dbObj->getConnection();
$categoryObj = new Category($conn);
$categories  = $categoryObj->getAll();

$pageTitle    = 'Create Blog';
$pageSubtitle = 'Compose a post and prepare it for review.';
require_once __DIR__ . '/../../includes/author/header.php';
?>
<section class="author-card">
    <form id="createBlogForm" class="row g-4" novalidate>
        <input type="hidden" name="action" value="create_blog">

        <!-- ── Left column: main content ── -->
        <div class="col-lg-8">

            <div class="mb-3">
                <label class="form-label" for="blog_title">Blog Title</label>
                <input
                    type="text"
                    id="blog_title"
                    name="title"
                    class="form-control input-dark"
                    placeholder="Enter a clear, descriptive title">
            </div>

            <div class="mb-3">
                <label class="form-label" for="blog_excerpt">Short Excerpt</label>
                <input
                    type="text"
                    id="blog_excerpt"
                    name="excerpt"
                    class="form-control input-dark"
                    placeholder="One-line summary shown on blog cards (max 160 chars)"
                    maxlength="160">
                <div class="text-muted small mt-1">Shown on homepage and blog listing cards.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Thumbnail Image</label>
                <input
                    type="file"
                    id="thumbnail"
                    name="thumbnail"
                    class="form-control input-dark"
                    accept="image/jpeg,image/png,image/webp">
                <div class="text-muted small mt-1">JPG, PNG or WEBP · Max 2MB · Recommended: 1200×630px.</div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="blog_content">Content</label>
                <textarea
                    id="blog_content"
                    name="content"
                    class="tinymce-editor"></textarea>
            </div>

        </div>

        <!-- ── Right column: meta + actions ── -->
        <div class="col-lg-4">
            <div class="card-grid">

                <div class="p-3 surface soft-border">
                    <label class="form-label" for="blog_category">Category</label>
                    <select id="blog_category" name="category_id" class="form-select input-dark">
                        <option value="">— Select category —</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="p-3 surface soft-border">
                    <label class="form-label">Status</label>
                    <div class="d-flex align-items-center gap-2 mt-2">
                        <span class="badge-pending"><i class="bi bi-hourglass-split"></i> Pending review</span>
                        <span class="text-muted small">default</span>
                    </div>
                    <div class="text-muted small mt-2">Admin reviews before publishing.</div>
                </div>

                <div class="p-3 surface soft-border">
                    <div id="createBlogMessage"></div>
                    <label class="form-label">Actions</label>
                    <div class="d-grid gap-2 mt-2">
                        <button class="btn btn-accent" type="button" id="btnSubmitBlog" data-submit="submit">
                            <i class="bi bi-send-fill"></i> Submit for Review
                        </button>
                        <button class="btn btn-outline-soft" type="button" id="btnSaveDraft" data-submit="draft">
                            <i class="bi bi-floppy-fill"></i> Save as Draft
                        </button>
                    </div>
                </div>

            </div>
        </div>

    </form>
</section>

<!-- jQuery first -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- TinyMCE -->
<script src="https://cdn.tiny.cloud/1/me0eloprfthl7wm58ktau272ea3gnlm53wuo5r6ru2aigs0h/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: '.tinymce-editor',
    skin: 'oxide-dark',
    content_css: 'dark',
    height: 480,
    menubar: true,
    promotion: false,
    branding: false,
    plugins: [
        'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
        'preview', 'searchreplace', 'visualblocks', 'fullscreen',
        'insertdatetime', 'media', 'table', 'wordcount', 'codesample',
        'emoticons', 'anchor' , 'code'
    ],
    toolbar:
        'undo redo | formatselect | ' +
        'bold italic underline strikethrough | ' +
        'forecolor backcolor | ' +
        'alignleft aligncenter alignright alignjustify | ' +
        'bullist numlist outdent indent | ' +
        'link image media table codesample | ' +
        'blockquote hr | fullscreen preview | code',
    toolbar_mode: 'sliding',
    block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4; Blockquote=blockquote; Preformatted=pre',
    content_style: `
        body { font-family: Inter, system-ui, sans-serif; font-size: 1rem; line-height: 1.75; color: #dce6f5; background: #111927; padding: 1.5rem 2rem; max-width: 780px; margin: 0 auto; }
        h2, h3, h4 { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-weight: 800; letter-spacing: -0.02em; margin-top: 2rem; color: #eef2ff; }
        p { margin: 0 0 1rem; }
        a { color: #7c5cff; }
        blockquote { border-left: 3px solid #7c5cff; margin: 1.5rem 0; padding: 0.75rem 1.25rem; background: rgba(124,92,255,0.08); color: #9aa6c4; border-radius: 0 8px 8px 0; }
        img { max-width: 100%; border-radius: 8px; }
        code { background: rgba(255,255,255,0.08); padding: 2px 6px; border-radius: 4px; font-size: 0.88em; }
        pre { background: #0b1020; padding: 1rem; border-radius: 8px; border: 1px solid rgba(255,255,255,0.08); overflow-x: auto; }
    `,
    resize: true,
    images_upload_url: '<?= base_url("controllers/uploadController.php") ?>',
    automatic_uploads: true,
    images_upload_credentials: true,
    setup: function(editor){
        editor.on('change', function(){ editor.save(); });
    }
});
</script>

<script src="<?= asset('js/author/author.blog.js') ?>"></script>
<?php require_once __DIR__ . '/../../includes/author/footer.php'; ?>