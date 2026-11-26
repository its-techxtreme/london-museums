jQuery(document).ready(function($) {
    
    // Image Carousel Functionality
    function initCarousel() {
        $('.lmd-carousel-container').each(function() {
            const $container = $(this);
            const $slides = $container.find('.lmd-carousel-slide');
            const $dots = $container.find('.lmd-carousel-dot');
            const $prevBtn = $container.find('.lmd-carousel-prev');
            const $nextBtn = $container.find('.lmd-carousel-next');
            
            if ($slides.length <= 1) return;
            
            let currentSlide = 0;
            let isLoading = true;
            let loadedImages = 0;
            const totalSlides = $slides.length;
            
            // Image loading handler
            $slides.find('img').each(function() {
                const $img = $(this);
                const img = new Image();
                
                img.onload = function() {
                    loadedImages++;
                    $img.addClass('loaded');
                    
                    // All images loaded
                    if (loadedImages === totalSlides) {
                        isLoading = false;
                        $container.addClass('loaded');
                        showSlide(0); // Show first slide
                    }
                };
                
                img.onerror = function() {
                    loadedImages++;
                    $img.addClass('error');
                    
                    if (loadedImages === totalSlides) {
                        isLoading = false;
                        $container.addClass('loaded');
                        showSlide(0);
                    }
                };
                
                img.src = $img.attr('src');
            });
            
            function showSlide(index) {
                if (isLoading) return;
                
                $slides.removeClass('active');
                $dots.removeClass('active');
                
                $slides.eq(index).addClass('active');
                $dots.eq(index).addClass('active');
                
                currentSlide = index;
            }
            
            function nextSlide() {
                if (isLoading) return;
                const next = (currentSlide + 1) % totalSlides;
                showSlide(next);
            }
            
            function prevSlide() {
                if (isLoading) return;
                const prev = (currentSlide - 1 + totalSlides) % totalSlides;
                showSlide(prev);
            }
            
            // Navigation buttons
            $nextBtn.on('click', nextSlide);
            $prevBtn.on('click', prevSlide);
            
            // Dot navigation
            $dots.on('click', function() {
                if (isLoading) return;
                const index = $(this).data('slide');
                showSlide(index);
            });
            
            // Auto-play (optional)
            let autoPlay = setInterval(nextSlide, 5000);
            
            // Pause on hover
            $container.on('mouseenter', function() {
                clearInterval(autoPlay);
            }).on('mouseleave', function() {
                if (!isLoading) {
                    autoPlay = setInterval(nextSlide, 5000);
                }
            });
            
            // Keyboard navigation
            $(document).on('keydown', function(e) {
                if ($container.is(':hover') && !isLoading) {
                    if (e.key === 'ArrowLeft') {
                        prevSlide();
                    } else if (e.key === 'ArrowRight') {
                        nextSlide();
                    }
                }
            });
            
            // Touch/swipe support
            if ('ontouchstart' in window) {
                let startX = 0;
                let endX = 0;
                
                $container.on('touchstart', function(e) {
                    startX = e.originalEvent.touches[0].clientX;
                });
                
                $container.on('touchend', function(e) {
                    if (isLoading) return;
                    endX = e.originalEvent.changedTouches[0].clientX;
                    const diff = startX - endX;
                    
                    if (Math.abs(diff) > 50) { // Minimum swipe distance
                        if (diff > 0) {
                            nextSlide(); // Swipe left - next slide
                        } else {
                            prevSlide(); // Swipe right - previous slide
                        }
                    }
                });
            }
        });
    }
    
    // Initialize carousel
    initCarousel();
    
    // Filter functionality
    $('#lmd-filter-form').on('submit', function(e) {
        e.preventDefault();
        filterMuseums();
    });
    
    $('#lmd-clear-filters').on('click', function() {
        $('#category-filter').val('');
        $('#borough-filter').val('');
        filterMuseums();
    });
    
    function filterMuseums() {
        var category = $('#category-filter').val();
        var borough = $('#borough-filter').val();
        
        // Show loading state
        $('#lmd-museums-grid').html('<div class="lmd-loading"><div class="lmd-spinner"></div></div>');
        
        $.ajax({
            url: lmd_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'filter_museums',
                category: category,
                borough: borough,
                nonce: lmd_ajax.nonce
            },
            success: function(response) {
                $('#lmd-museums-grid').html(response);
                
                // Update URL without page reload
                var url = new URL(window.location);
                if (category) {
                    url.searchParams.set('category', category);
                } else {
                    url.searchParams.delete('category');
                }
                if (borough) {
                    url.searchParams.set('borough', borough);
                } else {
                    url.searchParams.delete('borough');
                }
                window.history.pushState({}, '', url);
            },
            error: function() {
                $('#lmd-museums-grid').html('<p class="no-museums">Error loading museums. Please try again.</p>');
            }
        });
    }
    
    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        var target = $(this.getAttribute('href'));
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 100
            }, 500);
        }
    });
    
    // Image lazy loading fallback
    $('img').on('error', function() {
        $(this).attr('src', 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkltYWdlIG5vdCBhdmFpbGFibGU8L3RleHQ+PC9zdmc+');
    });
    
    // Responsive video embeds
    function responsiveVideos() {
        $('.lmd-video-container').each(function() {
            var $container = $(this);
            var $iframe = $container.find('iframe');
            
            if ($iframe.length) {
                var aspectRatio = $iframe.height() / $iframe.width();
                $container.css({
                    'position': 'relative',
                    'padding-bottom': (aspectRatio * 100) + '%',
                    'height': 0
                });
                $iframe.css({
                    'position': 'absolute',
                    'top': 0,
                    'left': 0,
                    'width': '100%',
                    'height': '100%'
                });
            }
        });
    }
    
    responsiveVideos();
    
    // Intersection Observer for animations
    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('lmd-animate-in');
                }
            });
        }, {
            threshold: 0.1
        });
        
        $('.lmd-section, .lmd-museum-card').each(function() {
            observer.observe(this);
        });
    }
    
    // Back to top functionality
    if ($('.lmd-single-museum').length) {
        var $backToTop = $('<button class="lmd-back-to-top" title="Back to top">↑</button>');
        $('body').append($backToTop);
        
        $(window).on('scroll', function() {
            if ($(window).scrollTop() > 500) {
                $backToTop.addClass('show');
            } else {
                $backToTop.removeClass('show');
            }
        });
        
        $backToTop.on('click', function() {
            $('html, body').animate({scrollTop: 0}, 500);
        });
    }
    
    // Optimize Google Maps loading
    $('.lmd-google-map iframe').each(function() {
        var $iframe = $(this);
        var src = $iframe.attr('src');
        
        // Add loading parameter if not present
        if (src && src.indexOf('loading=lazy') === -1) {
            var separator = src.indexOf('?') !== -1 ? '&' : '?';
            $iframe.attr('src', src + separator + 'loading=lazy');
        }
    });
    
});

// Add CSS for back to top button and animations
var additionalCSS = `
.lmd-back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: var(--lmd-accent-color, #3498db);
    color: white;
    border: none;
    border-radius: 50%;
    font-size: 20px;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 1000;
}

.lmd-back-to-top.show {
    opacity: 1;
    visibility: visible;
}

.lmd-back-to-top:hover {
    background: var(--lmd-accent-hover, #2980b9);
    transform: translateY(-3px);
}

.lmd-animate-in {
    animation: fadeInUp 0.6s ease forwards;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Carousel loading states */
.lmd-carousel-container {
    position: relative;
}

.lmd-carousel-container:not(.loaded)::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 40px;
    height: 40px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid var(--lmd-accent-color, #3498db);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    z-index: 2;
}

.lmd-carousel-slide img {
    opacity: 0;
    transition: opacity 0.3s ease;
}

.lmd-carousel-slide img.loaded {
    opacity: 1;
}

.lmd-carousel-slide.active img.loaded {
    opacity: 1;
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}

@media (max-width: 768px) {
    .lmd-back-to-top {
        bottom: 20px;
        right: 20px;
        width: 45px;
        height: 45px;
        font-size: 18px;
    }
    
    .lmd-carousel-controls {
        display: none;
    }
}
`;

// Inject additional CSS
var style = document.createElement('style');
style.textContent = additionalCSS;
document.head.appendChild(style);