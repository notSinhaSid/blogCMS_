// ── Slug auto-generation ──────────────────────────────────────
const nameInput = document.getElementById('category_name');
const slugInput = document.getElementById('slug');
const clearBtn  = document.getElementById('clearBtn');
let slugEdited  = false;

if(slugInput){
    slugInput.addEventListener('input', () => { slugEdited = true; });
}
if(nameInput && slugInput){
    nameInput.addEventListener('input', function(){
        if(!slugEdited){
            slugInput.value = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-');
        }
    });
}
if(clearBtn){
    clearBtn.addEventListener('click', () => {
        document.getElementById('categoryForm').reset();
        slugEdited = false;
        jQuery('#categoryMessage').html('');
    });
}

// ── Add category ──────────────────────────────────────────────
jQuery('#categoryForm').on('submit', function(event){
    event.preventDefault();

    const formData   = new FormData(this);
    const messageDiv = jQuery('#categoryMessage');

    jQuery.ajax({
        url:         '/controllers/categoryController.php',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        dataType:    'json',
        success: function(response){
            if(response.status === 'success'){
                messageDiv.html('<div class="admin-alert admin-alert--success mt-2">' + response.message + '</div>');
                document.getElementById('categoryForm').reset();
                slugEdited = false;
                setTimeout(() => location.reload(), 1200);
            } else {
                messageDiv.html('<div class="admin-alert admin-alert--danger mt-2">' + response.message + '</div>');
            }
        },
        error: function(){
            messageDiv.html('<div class="admin-alert admin-alert--danger mt-2">Something went wrong. Please try again.</div>');
        }
    });
});

// ── Edit category — open modal ────────────────────────────────
jQuery(document).on('click', '.btn-edit-category', function(){
    const id   = jQuery(this).data('id');
    const name = jQuery(this).data('name');
    const slug = jQuery(this).data('slug');

    jQuery('#edit_category_id').val(id);
    jQuery('#edit_category_name').val(name);
    jQuery('#edit_slug').val(slug);
    jQuery('#editCategoryMessage').html('');

    const modal = new bootstrap.Modal(document.getElementById('editCategoryModal'));
    modal.show();
});

// ── Edit category — submit ────────────────────────────────────
jQuery('#editCategoryForm').on('submit', function(event){
    event.preventDefault();

    const formData   = new FormData(this);
    const messageDiv = jQuery('#editCategoryMessage');

    jQuery.ajax({
        url:         '/controllers/categoryController.php',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        dataType:    'json',
        success: function(response){
            if(response.status === 'success'){
                messageDiv.html('<div class="admin-alert admin-alert--success mt-2">' + response.message + '</div>');
                setTimeout(() => location.reload(), 1200);
            } else {
                messageDiv.html('<div class="admin-alert admin-alert--danger mt-2">' + response.message + '</div>');
            }
        },
        error: function(){
            messageDiv.html('<div class="admin-alert admin-alert--danger mt-2">Something went wrong. Please try again.</div>');
        }
    });
});

// ── Delete category ───────────────────────────────────────────
jQuery(document).on('click', '.btn-delete-category', function(){
    const id   = jQuery(this).data('id');
    const name = jQuery(this).data('name');

    if(!confirm('Delete category "' + name + '"? This cannot be undone.')){
        return;
    }

    const formData = new FormData();
    formData.append('action', 'delete_category');
    formData.append('category_id', id);

    jQuery.ajax({
        url:         '/controllers/categoryController.php',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        dataType:    'json',
        success: function(response){
            if(response.status === 'success'){
                jQuery('#cat-row-' + id).fadeOut(400, function(){ jQuery(this).remove(); });
            } else {
                alert(response.message);
            }
        },
        error: function(){
            alert('Something went wrong. Please try again.');
        }
    });
});
