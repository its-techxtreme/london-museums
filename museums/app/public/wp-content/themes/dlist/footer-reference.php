<?php
/**
 * Custom Footer Template - London Museums Directory
 * Matching Reference Design Exactly
 */
?>

<footer class="london-museums-footer">
    <div class="footer-main">
        <div class="container">
            <div class="footer-content">
                <!-- Newsletter Section -->
                <div class="footer-newsletter">
                    <h3 class="newsletter-title">Subscribe to Our Newsletter</h3>
                    <p class="newsletter-description">Get the latest museum news, exhibition updates, and exclusive content delivered to your inbox.</p>
                    
                    <form class="newsletter-form" id="newsletter-form" method="post" action="">
                        <?php wp_nonce_field('newsletter_subscription', 'newsletter_nonce'); ?>
                        <div class="newsletter-input-group">
                            <input type="email" name="newsletter_email" id="newsletter-email" placeholder="Enter your email" class="newsletter-input" required>
                            <button type="submit" name="newsletter_submit" class="newsletter-button">Subscribe</button>
                        </div>
                    </form>
                    
                    <div class="social-links">
                        <a href="<?php echo home_url('/'); ?>" class="social-link facebook" aria-label="Facebook">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="<?php echo home_url('/'); ?>" class="social-link twitter" aria-label="Twitter">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                        <a href="<?php echo home_url('/'); ?>" class="social-link instagram" aria-label="Instagram">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                    </div>
                </div>
                
                <!-- Navigation Columns -->
                <div class="footer-navigation">
                    <div class="footer-column">
                        <h4 class="footer-column-title">Main Pages</h4>
                        <ul class="footer-links">
                            <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
                            <li><a href="<?php echo home_url('/all-museums'); ?>">All Museums</a></li>
                            <li><a href="<?php echo home_url('/free-museums'); ?>">Free Museums</a></li>
                            <li><a href="<?php echo home_url('/art-museums'); ?>">Art Museums</a></li>
                            <li><a href="<?php echo home_url('/science-museums'); ?>">Science Museums</a></li>
                            <li><a href="<?php echo home_url('/history-museums'); ?>">History Museums</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-column">
                        <h4 class="footer-column-title">Popular Museums</h4>
                        <ul class="footer-links">
                            <li><a href="<?php echo home_url('/directory/british-museum'); ?>">British Museum</a></li>
                            <li><a href="<?php echo home_url('/directory/natural-history-museum'); ?>">Natural History Museum</a></li>
                            <li><a href="<?php echo home_url('/directory/victoria-and-albert-museum'); ?>">V&A Museum</a></li>
                            <li><a href="<?php echo home_url('/directory/tate-modern'); ?>">Tate Modern</a></li>
                            <li><a href="<?php echo home_url('/directory/national-gallery'); ?>">National Gallery</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-column">
                        <h4 class="footer-column-title">Resources</h4>
                        <ul class="footer-links">
                            <li><a href="<?php echo home_url('/visiting-guide'); ?>">Visiting Guide</a></li>
                            <li><a href="<?php echo home_url('/museum-map'); ?>">Museum Map</a></li>
                            <li><a href="<?php echo home_url('/opening-hours'); ?>">Opening Hours</a></li>
                            <li><a href="<?php echo home_url('/accessibility'); ?>">Accessibility</a></li>
                            <li><a href="<?php echo home_url('/group-visits'); ?>">Group Visits</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-column">
                        <h4 class="footer-column-title">About</h4>
                        <ul class="footer-links">
                            <li><a href="<?php echo home_url('/about-us'); ?>">About Us</a></li>
                            <li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>
                            <li><a href="<?php echo home_url('/privacy-policy'); ?>">Privacy Policy</a></li>
                            <li><a href="<?php echo home_url('/terms-of-service'); ?>">Terms of Service</a></li>
                            <li><a href="<?php echo home_url('/sitemap.xml'); ?>">Sitemap</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content">
                <div class="footer-logo">
                    <?php
                    $custom_logo_id = get_theme_mod('custom_logo');
                    if ($custom_logo_id) {
                        $logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
                        echo '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr(get_bloginfo('name')) . '" class="footer-logo-img">';
                    } else {
                        echo '<div class="footer-logo-icon">🏛️</div>';
                    }
                    echo '<div class="footer-logo-text">LondonMuseums.co.uk</div>';
                    ?>
                </div>
                <div class="footer-copyright">
                    <p>© <?php echo date('Y'); ?> London Museums Directory. All rights reserved. Designed with ❤️ for museum lovers.</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<?php
// Handle newsletter subscription
if (isset($_POST['newsletter_submit']) && isset($_POST['newsletter_nonce']) && wp_verify_nonce($_POST['newsletter_nonce'], 'newsletter_subscription')) {
    $email = sanitize_email($_POST['newsletter_email']);
    
    if (is_email($email)) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'newsletter_subscriptions';
        
        // Check if email already exists
        $existing = $wpdb->get_var($wpdb->prepare("SELECT id FROM $table_name WHERE email = %s", $email));
        
        if (!$existing) {
            $result = $wpdb->insert(
                $table_name,
                array(
                    'email' => $email,
                    'status' => 'active',
                    'created_at' => current_time('mysql')
                ),
                array('%s', '%s', '%s')
            );
            
            if ($result !== false) {
                echo '<div class="newsletter-success" style="background: #d1fae5; color: #065f46; padding: 10px; border-radius: 6px; margin: 10px 0; border: 1px solid #a7f3d0;">Thank you for subscribing to our newsletter!</div>';
            } else {
                echo '<div class="newsletter-error" style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin: 10px 0; border: 1px solid #fca5a5;">Sorry, there was an error subscribing. Please try again.</div>';
            }
        } else {
            echo '<div class="newsletter-warning" style="background: #fef3c7; color: #92400e; padding: 10px; border-radius: 6px; margin: 10px 0; border: 1px solid #fbbf24;">This email is already subscribed to our newsletter.</div>';
        }
    } else {
        echo '<div class="newsletter-error" style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin: 10px 0; border: 1px solid #fca5a5;">Please enter a valid email address.</div>';
    }
}
?>

<style>
/* Footer Styles */
.london-museums-footer {
    background: #21262c;
    color: #ffffff;
    margin-top: 0;
}

.footer-main {
    padding: 60px 0 40px;
}

.footer-content {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 60px;
    align-items: start;
}

.footer-newsletter {
    max-width: 400px;
}

.newsletter-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 15px;
    color: #ffffff;
}

.newsletter-description {
    font-size: 0.9rem;
    line-height: 1.6;
    margin-bottom: 25px;
    color: #e5e7eb;
}

.newsletter-form {
    margin-bottom: 25px;
}

.newsletter-input-group {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.newsletter-input {
    flex: 1;
    padding: 12px 16px;
    border: 1px solid #374151;
    border-radius: 6px;
    background: #374151;
    color: #ffffff;
    font-size: 0.9rem;
}

.newsletter-input::placeholder {
    color: #9ca3af;
}

.newsletter-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.newsletter-button {
    padding: 12px 24px;
    background: #dc2626;
    color: #ffffff;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.newsletter-button:hover {
    background: #b91c1c;
}

.social-links {
    display: flex;
    gap: 15px;
}

.social-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: #374151;
    border-radius: 50%;
    color: #ffffff;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: #3b82f6;
    transform: translateY(-2px);
}

.footer-navigation {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 40px;
}

.footer-column-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 20px;
    color: #ffffff;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 12px;
}

.footer-links a {
    color: #e5e7eb;
    text-decoration: none;
    font-size: 0.9rem;
    transition: color 0.3s ease;
}

.footer-links a:hover {
    color: #3b82f6;
}

.footer-bottom {
    background: #1a1f25;
    padding: 30px 0;
    border-top: 1px solid #374151;
}

.footer-bottom-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.footer-logo {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.footer-logo-img {
    max-height: 60px;
    width: auto;
    filter: none;
    background: transparent;
}

.footer-logo-icon {
    font-size: 2.5rem;
    color: #3b82f6;
}

.footer-logo-text {
    font-size: 1.1rem;
    font-weight: 600;
    color: #9ca3af;
    text-align: center;
}

.footer-copyright p {
    margin: 0;
    font-size: 0.9rem;
    color: #9ca3af;
}

/* Responsive Design */
@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .footer-navigation {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
    
    .footer-bottom-content {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .footer-navigation {
        grid-template-columns: 1fr;
    }
    
    .newsletter-input-group {
        flex-direction: column;
    }
    
    .social-links {
        justify-content: center;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const newsletterForm = document.getElementById('newsletter-form');
    
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            const email = document.getElementById('newsletter-email').value;
            
            if (!email) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return false;
            }
            
            // Let the form submit naturally to the server
            // The PHP code will handle the submission and show appropriate messages
        });
    }
});
</script>

<?php wp_footer(); ?>
</body>
</html>

