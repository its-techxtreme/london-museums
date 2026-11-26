<?php
/**
 * Contact Page Template - London Museums Directory
 * Custom template with hero section and functional contact form
 */

get_header('custom'); ?>

<div class="london-museums-page">
    <div class="page-hero" style="background-image: url('<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/2.-2-Willow-Road-Hero-Image.jpeg'); background-size: cover !important; background-position: center center !important; background-attachment: scroll; background-repeat: no-repeat; display: flex !important; align-items: center !important; justify-content: center !important; padding: 0 !important; min-height: 50vh !important;">
        <div class="hero-background-blur"></div>
        <div class="container">
            <div class="page-hero-content">
                <h1 class="page-title">Contact Us</h1>
                <p class="page-description">Get in touch with our museum experts for personalized assistance</p>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="contact-page-content">
            <div class="contact-main">
                <div class="contact-section">
                    <h2>Get in Touch</h2>
                    <div class="section-divider"></div>
                    <p>Have questions about London's museums? Need help planning your visit? Our team of museum experts is here to help you make the most of your cultural journey through London.</p>
                    
                    <div class="contact-form-section">
                        <h3>Send us a Message</h3>
                        <form class="contact-form" method="post" action="">
                            <?php wp_nonce_field('contact_form_action', 'contact_form_nonce'); ?>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="full_name">Full Name *</label>
                                    <input type="text" id="full_name" name="full_name" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email Address *</label>
                                    <input type="email" id="email" name="email" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="subject">Subject *</label>
                                <input type="text" id="subject" name="subject" required>
                            </div>
                            <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea id="message" name="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="contact-submit-btn">Send Message</button>
                        </form>
                    </div>

                    <div class="contact-methods">
                        <h3>Other Ways to Reach Us</h3>
                        <div class="contact-methods-grid">
                            <div class="contact-method">
                                <h4>Email</h4>
                                <p>info@londonmuseums.co.uk</p>
                            </div>
                            <div class="contact-method">
                                <h4>Phone</h4>
                                <p>+44 20 7942 2000</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-sidebar">
                <div class="sidebar-widget">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="<?php echo home_url('/all-museums'); ?>">→ All Museums</a></li>
                        <li><a href="<?php echo home_url('/art-museums'); ?>">→ Art Museums</a></li>
                        <li><a href="<?php echo home_url('/science-museums'); ?>">→ Science Museums</a></li>
                        <li><a href="<?php echo home_url('/history-museums'); ?>">→ History Museums</a></li>
                        <li><a href="<?php echo home_url('/free-museums'); ?>">→ Free Museums</a></li>
                    </ul>
                </div>

                <div class="sidebar-widget">
                    <h3>Popular Museums</h3>
                    <ul>
                        <li><a href="<?php echo home_url('/directory/british-museum'); ?>">→ British Museum</a></li>
                        <li><a href="<?php echo home_url('/directory/natural-history-museum'); ?>">→ Natural History Museum</a></li>
                        <li><a href="<?php echo home_url('/directory/tate-modern'); ?>">→ Tate Modern</a></li>
                        <li><a href="<?php echo home_url('/directory/national-gallery'); ?>">→ National Gallery</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Contact Page Styles */
.london-museums-page {
    background: #f5f2ea !important;
    min-height: 100vh;
}

body {
    background: #f5f2ea !important;
}

.container {
    background: transparent !important;
}

.page-hero {
    position: relative !important;
    min-height: 50vh !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    overflow: hidden !important;
    padding: 0 !important;
}

.hero-background-blur {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(1px);
}

.page-hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    background: rgba(0, 0, 0, 0.2);
    padding: 15px 10px;
    border-radius: 10px;
    backdrop-filter: blur(3px);
    max-width: 350px;
    margin: 0 auto;
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 15px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
}

.page-description {
    font-size: 1.1rem;
    color: #ffffff;
    margin: 0;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
}

.contact-page-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 40px;
    padding: 60px 0;
}

.contact-section h2 {
    color: #1e3a8a;
    font-size: 2.5rem;
    margin-bottom: 20px;
    font-weight: 700;
}

.section-divider {
    height: 4px;
    background: linear-gradient(90deg, #fbbf24 0%, #3b82f6 100%);
    width: 100px;
    margin-bottom: 30px;
}

.contact-section p {
    color: #4b5563;
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 40px;
}

.contact-form-section h3 {
    color: #1e3a8a;
    font-size: 1.8rem;
    margin-bottom: 25px;
    font-weight: 600;
    position: relative;
    padding-left: 15px;
}

.contact-form-section h3::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 30px;
    background: #3b82f6;
}

.contact-form {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-bottom: 40px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    color: #374151;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #3b82f6;
}

.contact-submit-btn {
    background: #dc2626;
    color: white;
    padding: 15px 30px;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.contact-submit-btn:hover {
    background: #b91c1c;
}

.contact-methods h3 {
    color: #1e3a8a;
    font-size: 1.8rem;
    margin-bottom: 25px;
    font-weight: 600;
    position: relative;
    padding-left: 15px;
}

.contact-methods h3::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 30px;
    background: #3b82f6;
}

.contact-methods-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.contact-method {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    text-align: center;
    border: 1px solid #e5e7eb;
}

.contact-method h4 {
    color: #1e3a8a;
    margin-bottom: 10px;
    font-size: 1.3rem;
    font-weight: 600;
}

.contact-method p {
    color: #4b5563;
    margin: 0;
    line-height: 1.5;
}

.contact-sidebar {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    height: fit-content;
}

/* Mobile Responsive Styles */
@media (max-width: 768px) {
    .page-hero {
        min-height: 45vh !important;
        background-size: cover !important;
        background-position: center center !important;
        background-attachment: scroll !important;
    }
    
    .contact-page-content {
        display: block !important;
        grid-template-columns: none !important;
        gap: 0 !important;
    }
    
    .contact-sidebar {
        margin-top: 30px;
    }
}

.sidebar-widget {
    margin-bottom: 30px;
}

.sidebar-widget:last-child {
    margin-bottom: 0;
}

.sidebar-widget h3 {
    color: #1e3a8a;
    font-size: 1.5rem;
    margin-bottom: 20px;
    font-weight: 600;
    position: relative;
    padding-bottom: 10px;
}

.sidebar-widget h3::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: linear-gradient(90deg, #fbbf24 0%, #3b82f6 100%);
}

.sidebar-widget ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-widget li {
    margin-bottom: 12px;
    padding-bottom: 12px;
    border-bottom: 1px solid #e5e7eb;
}

.sidebar-widget li:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.sidebar-widget a {
    color: #4b5563;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.sidebar-widget a:hover {
    color: #3b82f6;
}

/* Responsive Design */
@media (max-width: 768px) {
    .contact-page-content {
        grid-template-columns: 1fr;
        gap: 30px;
        padding: 40px 0;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .contact-methods-grid {
        grid-template-columns: 1fr;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
    
    .page-description {
        font-size: 1.1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.querySelector('.contact-form');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'submit_contact_form');
            
            fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Thank you for your message! We will get back to you soon.');
                    this.reset();
                } else {
                    alert('There was an error sending your message. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('There was an error sending your message. Please try again.');
            });
        });
    }
    
    // Parallax effect for hero section
    const hero = document.querySelector('.page-hero');
    if (hero) {
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            hero.style.transform = 'translateY(' + rate + 'px)';
        });
    }
});
</script>

<?php get_footer('reference'); ?>