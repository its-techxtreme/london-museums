jQuery(document).ready(function($) {
    
    // Advanced search form handling
    $('#lmd-advanced-search-form').on('submit', function(e) {
        e.preventDefault();
        performAdvancedSearch();
    });
    
    // Clear search
    $('#lmd-clear-search').on('click', function() {
        $('#lmd-advanced-search-form')[0].reset();
        $('#lmd-search-results-content').empty();
    });
    
    // Real-time search as user types
    let searchTimeout;
    $('#search_query').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            if ($('#search_query').val().length >= 3) {
                performAdvancedSearch();
            }
        }, 500);
    });
    
    function performAdvancedSearch() {
        var formData = $('#lmd-advanced-search-form').serialize();
        formData += '&action=advanced_museum_search&nonce=' + lmd_search.nonce;
        
        // Show loading state
        $('.lmd-search-loading').show();
        $('#lmd-search-results-content').empty();
        
        $.ajax({
            url: lmd_search.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response) {
                $('.lmd-search-loading').hide();
                
                if (response.success) {
                    $('#lmd-search-results-content').html(response.data);
                    
                    // Animate results
                    $('.lmd-museum-card').each(function(index) {
                        $(this).delay(index * 100).animate({
                            opacity: 1,
                            transform: 'translateY(0)'
                        }, 300);
                    });
                } else {
                    $('#lmd-search-results-content').html('<p class="search-error">Search failed. Please try again.</p>');
                }
            },
            error: function() {
                $('.lmd-search-loading').hide();
                $('#lmd-search-results-content').html('<p class="search-error">Search failed. Please try again.</p>');
            }
        });
    }
    
    // Initialize museum cards with animation
    $('.lmd-museum-card').css({
        opacity: 0,
        transform: 'translateY(20px)'
    });
    
    // Intersection Observer for card animations
    if ('IntersectionObserver' in window) {
        var cardObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    $(entry.target).animate({
                        opacity: 1,
                        transform: 'translateY(0)'
                    }, 600);
                    cardObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '50px'
        });
        
        $('.lmd-museum-card').each(function() {
            cardObserver.observe(this);
        });
    }
    
    // Enhanced filter interactions
    $('.lmd-search-field select, .lmd-search-field input').on('change input', function() {
        $(this).addClass('field-changed');
        
        // Auto-search when filters change (with debounce)
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            var hasValues = false;
            $('.lmd-search-field input, .lmd-search-field select').each(function() {
                if ($(this).val()) {
                    hasValues = true;
                    return false;
                }
            });
            
            if (hasValues) {
                performAdvancedSearch();
            }
        }, 800);
    });
    
    // Search suggestions (if we have data)
    $('#search_query').on('focus', function() {
        // Could implement search suggestions here
        $(this).addClass('search-focused');
    }).on('blur', function() {
        $(this).removeClass('search-focused');
    });
    
});

// Add enhanced CSS for search animations
var searchCSS = `
.lmd-museum-card {
    transition: all 0.3s ease;
}

.lmd-museum-card:hover {
    transform: translateY(-8px) !important;
    box-shadow: 0 12px 35px rgba(0,0,0,0.15) !important;
}

.field-changed {
    border-color: #3498db !important;
    box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2) !important;
}

.search-focused {
    border-color: #3498db !important;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1) !important;
}

.lmd-search-summary {
    text-align: center;
    margin: 30px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #3498db;
}

.lmd-no-results {
    text-align: center;
    padding: 60px 20px;
    background: #f8f9fa;
    border-radius: 10px;
    margin: 30px 0;
}

.lmd-no-results h3 {
    color: #7f8c8d;
    margin-bottom: 10px;
}

.search-error {
    text-align: center;
    color: #e74c3c;
    padding: 20px;
    background: #fdf2f2;
    border-radius: 8px;
    border-left: 4px solid #e74c3c;
}

@media (max-width: 768px) {
    .lmd-museum-card:hover {
        transform: none !important;
    }
}
`;

// Inject search CSS
var searchStyle = document.createElement('style');
searchStyle.textContent = searchCSS;
document.head.appendChild(searchStyle);