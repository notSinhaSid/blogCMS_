
document.addEventListener('DOMContentLoaded', function () {
    const shell = document.querySelector('.author-shell');
    const toggle = document.getElementById('authorSidebarToggle');

    if (shell && toggle) {
        toggle.addEventListener('click', () => {
            shell.classList.toggle('sidebar-open');
        });
    }

    const fileInput = document.getElementById('thumbnail');
    const fileName = document.getElementById('thumbnailName');
    const previewImage = document.getElementById('thumbnailPreview');

    if (fileInput && fileName) {
        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            fileName.textContent = file ? file.name : 'No file chosen';
            if (file && previewImage) {
                previewImage.classList.remove('d-none');
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImage.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    const title = document.getElementById('blogTitle');
    const slug = document.getElementById('blogSlug');
    if (title && slug) {
        title.addEventListener('input', function () {
            const value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            slug.value = value;
        });
    }

    const body = document.getElementById('blogBody');
    const wordCount = document.getElementById('wordCount');
    if (body && wordCount) {
        const updateWordCount = () => {
            const words = body.value.trim() ? body.value.trim().split(/\s+/).length : 0;
            wordCount.textContent = `${words} words`;
        };
        body.addEventListener('input', updateWordCount);
        updateWordCount();
    }
});
