jQuery(document).ready(function($) {
    
    // Media uploader for image fields
    $('.lmd-upload-image').on('click', function(e) {
        e.preventDefault();
        
        var button = $(this);
        var fieldId = button.data('field');
        var field = $('#' + fieldId);
        var preview = button.siblings('.lmd-image-preview');
        
        // Create media uploader
        var mediaUploader = wp.media({
            title: 'Select Image',
            button: {
                text: 'Use This Image'
            },
            multiple: false
        });
        
        // When image is selected
        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            
            // Set the image URL in the field
            field.val(attachment.url);
            
            // Update preview
            if (preview.length) {
                preview.find('img').attr('src', attachment.url);
            } else {
                button.after('<div class="lmd-image-preview"><img src="' + attachment.url + '" style="max-width:200px;height:auto;margin-top:10px;"></div>');
            }
        });
        
        // Open media uploader
        mediaUploader.open();
    });
    
    // Remove image preview when field is cleared
    $('input[type="url"]').on('input', function() {
        var field = $(this);
        var preview = field.siblings('.lmd-image-preview');
        
        if (field.val() === '') {
            preview.remove();
        }
    });
    
    // Real-time preview for accent color
    if ($('input[name="lmd_accent_color"]').length) {
        $('input[name="lmd_accent_color"]').on('change', function() {
            var color = $(this).val();
            
            // Add preview styles
            if (!$('#lmd-color-preview').length) {
                $('head').append('<style id="lmd-color-preview"></style>');
            }
            
            $('#lmd-color-preview').html(`
                .button-primary { background-color: ${color} !important; }
                .wp-core-ui .button-primary:hover { background-color: ${color} !important; filter: brightness(0.9); }
            `);
        });
    }
    
});