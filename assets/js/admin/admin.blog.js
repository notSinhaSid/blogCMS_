// ── Approve blog ──────────────────────────────────────────────
jQuery(document).on('click', '.btn-approve', function(){
    const id         = jQuery(this).data('id');
    const messageDiv = jQuery('#pendingMessage');
    const row        = jQuery('#blog-row-' + id);

    const formData = new FormData();
    formData.append('action', 'approve_blog');
    formData.append('blog_id', id);

    jQuery.ajax({
        url:         '/controllers/blogController.php',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        dataType:    'json',
        success: function(response){
            if(response.status === 'success'){
                row.fadeOut(400, function(){ jQuery(this).remove(); });
                messageDiv.html('<div class="admin-alert admin-alert--success">' + response.message + '</div>');
                setTimeout(() => messageDiv.html(''), 3000);
            } else {
                messageDiv.html('<div class="admin-alert admin-alert--danger">' + response.message + '</div>');
            }
        },
        error: function(){
            messageDiv.html('<div class="admin-alert admin-alert--danger">Something went wrong. Please try again.</div>');
        }
    });
});

// ── Reject blog ───────────────────────────────────────────────
jQuery(document).on('click', '.btn-reject', function(){
    const id         = jQuery(this).data('id');
    const messageDiv = jQuery('#pendingMessage');
    const row        = jQuery('#blog-row-' + id);

    if(!confirm('Reject this blog? The author will need to resubmit.')){
        return;
    }

    const formData = new FormData();
    formData.append('action', 'reject_blog');
    formData.append('blog_id', id);

    jQuery.ajax({
        url:         '/controllers/blogController.php',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        dataType:    'json',
        success: function(response){
            if(response.status === 'success'){
                row.fadeOut(400, function(){ jQuery(this).remove(); });
                messageDiv.html('<div class="admin-alert admin-alert--success">' + response.message + '</div>');
                setTimeout(() => messageDiv.html(''), 3000);
            } else {
                messageDiv.html('<div class="admin-alert admin-alert--danger">' + response.message + '</div>');
            }
        },
        error: function(){
            messageDiv.html('<div class="admin-alert admin-alert--danger">Something went wrong. Please try again.</div>');
        }
    });
});

// ── Delete blog ───────────────────────────────────────────────
jQuery(document).on('click', '.btn-delete', function(){
    const id         = jQuery(this).data('id');
    const messageDiv = jQuery('#approvedMessage');
    const row        = jQuery('#blog-row-' + id);

    if(!confirm('Permanently delete this blog? This cannot be undone.')){
        return;
    }

    const formData = new FormData();
    formData.append('action', 'delete_blog');
    formData.append('blog_id', id);

    jQuery.ajax({
        url:         '/controllers/blogController.php',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        dataType:    'json',
        success: function(response){
            if(response.status === 'success'){
                row.fadeOut(400, function(){ jQuery(this).remove(); });
                messageDiv.html('<div class="admin-alert admin-alert--success">' + response.message + '</div>');
                setTimeout(() => messageDiv.html(''), 3000);
            } else {
                messageDiv.html('<div class="admin-alert admin-alert--danger">' + response.message + '</div>');
            }
        },
        error: function(){
            messageDiv.html('<div class="admin-alert admin-alert--danger">Something went wrong. Please try again.</div>');
        }
    });
});
