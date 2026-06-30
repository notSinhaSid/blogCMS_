// ── Create blog ───────────────────────────────────────────────
jQuery(document).on('click', '#btnSubmitBlog, #btnSaveDraft', function(){
    const submitAction = jQuery(this).data('submit');
    const messageDiv   = jQuery('#createBlogMessage');

    // Sync TinyMCE content before reading form
    if(typeof tinymce !== 'undefined'){
        tinymce.triggerSave();
    }

    const formData = new FormData(document.getElementById('createBlogForm'));
    formData.set('submit_action', submitAction);

    // Get content directly from TinyMCE instance — bypasses textarea sync issues
    const createEditor = tinymce.get('blog_content');
    if(createEditor){
        formData.set('content', createEditor.getContent());
    }

    const thumbnail = document.getElementById('thumbnail');
    if(thumbnail && thumbnail.files[0]){
        formData.set('thumbnail', thumbnail.files[0]);
    }

    messageDiv.html('<div class="text-muted small">Saving...</div>');

    jQuery.ajax({
        url:         '/controllers/authorBlogController.php',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        dataType:    'json',
        success: function(response){
            if(response.status === 'success'){
                messageDiv.html('<div class="admin-alert admin-alert--success mb-2">' + response.message + '</div>');
                setTimeout(function(){
                    window.location.href = '/author/blogs/myBlogs.php';
                }, 1500);
            } else {
                messageDiv.html('<div class="admin-alert admin-alert--danger mb-2">' + response.message + '</div>');
            }
        },
        error: function(){
            messageDiv.html('<div class="admin-alert admin-alert--danger mb-2">Something went wrong. Please try again.</div>');
        }
    });
});

// ── Update blog ───────────────────────────────────────────────
jQuery(document).on('click', '#btnUpdateBlog', function(){
    const messageDiv = jQuery('#editBlogMessage');

    if(typeof tinymce !== 'undefined'){
        tinymce.triggerSave();
    }

    const formData = new FormData(document.getElementById('editBlogForm'));

    // Get content directly from TinyMCE instance — bypasses textarea sync issues
    const updateEditor = tinymce.get('blog_content');
    if(updateEditor){
        formData.set('content', updateEditor.getContent());
    }

    const thumbnail = document.getElementById('thumbnail');
    if(thumbnail && thumbnail.files[0]){
        formData.set('thumbnail', thumbnail.files[0]);
    }

    messageDiv.html('<div class="text-muted small">Saving...</div>');

    jQuery.ajax({
        url:         '/controllers/authorBlogController.php',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        dataType:    'json',
        success: function(response){
            if(response.status === 'success'){
                messageDiv.html('<div class="admin-alert admin-alert--success mb-2">' + response.message + '</div>');
                setTimeout(function(){
                    window.location.href = '/author/blogs/myBlogs.php';
                }, 1500);
            } else {
                messageDiv.html('<div class="admin-alert admin-alert--danger mb-2">' + response.message + '</div>');
            }
        },
        error: function(){
            messageDiv.html('<div class="admin-alert admin-alert--danger mb-2">Something went wrong. Please try again.</div>');
        }
    });
});

// ── Delete blog (myBlogs page) ────────────────────────────────
jQuery(document).on('click', '.btn-delete-blog', function(){
    const id         = jQuery(this).data('id');
    const messageDiv = jQuery('#myBlogsMessage');
    const row        = jQuery('#blog-row-' + id);

    if(!confirm('Delete this blog permanently? This cannot be undone.')){
        return;
    }

    const formData = new FormData();
    formData.append('action', 'delete_blog');
    formData.append('blog_id', id);

    jQuery.ajax({
        url:         '/controllers/authorBlogController.php',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        dataType:    'json',
        success: function(response){
            if(response.status === 'success'){
                row.fadeOut(400, function(){ jQuery(this).remove(); });
                messageDiv.html('<div class="admin-alert admin-alert--success">' + response.message + '</div>');
                setTimeout(function(){ messageDiv.html(''); }, 3000);
            } else {
                messageDiv.html('<div class="admin-alert admin-alert--danger">' + response.message + '</div>');
            }
        },
        error: function(){
            messageDiv.html('<div class="admin-alert admin-alert--danger">Something went wrong. Please try again.</div>');
        }
    });
});