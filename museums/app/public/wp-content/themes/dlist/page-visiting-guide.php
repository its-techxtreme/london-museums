<?php
/**
 * Visiting Guide Page Template - London Museums Directory
 * Custom template with hero section and parallax effect
 */

get_header('custom'); ?>

<div class="london-museums-page">
    <div class="page-hero" style="background-image: url('<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/3.-Natural-History-Museum-Hero-Image.jpeg'); background-size: cover; background-position: center; background-attachment: fixed; background-repeat: no-repeat;">
        <div class="hero-background-blur"></div>
        <div class="container">
            <div class="page-hero-content">
                <h1 class="page-title">Visiting Guide</h1>
                <p class="page-subtitle">Essential tips and information for visiting London's museums</p>
            </div>
        </div>
    </div>
    
    <div class="page-content">
        <div class="container">
            <div class="content-wrapper">
                <div class="main-content">
                    <article class="page-article">
                        <div class="entry-content">
                            <h2>Your Complete Guide to Visiting London Museums</h2>
                            <p>Everything you need to know to make the most of your museum visits in London.</p>
                            
                            <h3>Before You Visit</h3>
                            <ul>
                                <li><strong>Check Opening Hours:</strong> Most museums are open 7 days a week, but hours may vary</li>
                                <li><strong>Book in Advance:</strong> Some museums require advance booking, especially for special exhibitions</li>
                                <li><strong>Plan Your Route:</strong> Use our Museum Map to plan your visits efficiently</li>
                                <li><strong>Check Accessibility:</strong> Review accessibility information for each museum</li>
                            </ul>
                            
                            <h3>What to Bring</h3>
                            <ul>
                                <li>Comfortable walking shoes</li>
                                <li>Camera (check photography policies)</li>
                                <li>Water bottle</li>
                                <li>Small bag for personal items</li>
                                <li>Valid ID for student/senior discounts</li>
                            </ul>
                            
                            <h3>Getting Around</h3>
                            <p>London's museums are well-connected by public transport:</p>
                            <ul>
                                <li><strong>Tube:</strong> Most museums are within walking distance of a tube station</li>
                                <li><strong>Bus:</strong> Many bus routes serve museum areas</li>
                                <li><strong>Walking:</strong> Some museums are close enough to walk between</li>
                                <li><strong>Bike:</strong> Santander Cycles are available near many museums</li>
                            </ul>
                            
                            <h3>Best Times to Visit</h3>
                            <ul>
                                <li><strong>Weekdays:</strong> Generally less crowded, especially mornings</li>
                                <li><strong>Early Morning:</strong> 10-11 AM is often the quietest time</li>
                                <li><strong>Late Afternoon:</strong> 3-4 PM can be less busy</li>
                                <li><strong>Avoid:</strong> School holidays and major events if you prefer quieter visits</li>
                            </ul>
                            
                            <h3>Free vs Paid Museums</h3>
                            <p>Many of London's major museums offer free general admission, but special exhibitions often require tickets. Check our Free Museums page for a complete list.</p>
                            
                            <h3>Tips for Families</h3>
                            <ul>
                                <li>Many museums have family-friendly activities and trails</li>
                                <li>Check for baby changing facilities and family rooms</li>
                                <li>Some museums offer free activities for children</li>
                                <li>Consider visiting during school holidays for special programs</li>
                            </ul>
                        </div>
                    </article>
                </div>
                
                <div class="sidebar">
                    <div class="sidebar-widget">
                        <h3>Quick Links</h3>
                        <ul class="quick-links">
                            <li><a href="<?php echo home_url('/all-museums'); ?>">All Museums</a></li>
                            <li><a href="<?php echo home_url('/art-museums'); ?>">Art Museums</a></li>
                            <li><a href="<?php echo home_url('/science-museums'); ?>">Science Museums</a></li>
                            <li><a href="<?php echo home_url('/history-museums'); ?>">History Museums</a></li>
                            <li><a href="<?php echo home_url('/free-museums'); ?>">Free Museums</a></li>
                        </ul>
                    </div>
                    
                    <div class="sidebar-widget">
                        <h3>Popular Museums</h3>
                        <ul class="popular-museums">
                            <li><a href="<?php echo home_url('/directory/british-museum'); ?>">British Museum</a></li>
                            <li><a href="<?php echo home_url('/directory/natural-history-museum'); ?>">Natural History Museum</a></li>
                            <li><a href="<?php echo home_url('/directory/tate-modern'); ?>">Tate Modern</a></li>
                            <li><a href="<?php echo home_url('/directory/national-gallery'); ?>">National Gallery</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Visiting Guide Page Specific Styles */
.london-museums-page {
    background: #f5f2ea !important; /* Darker creme background */
    min-height: 100vh;
}

.page-hero {
    position: relative;
    background-size: cover;
    background-position: center;
    background-attachment: fixed; /* Parallax effect */
    background-repeat: no-repeat;
    color: white;
    padding: 200px 0 120px;
    margin-top: 0;
    overflow: hidden;
    min-height: 50vh;
}

.hero-background-blur {
    position: absolute;
    top: -10%;
    left: -10%;
    right: -10%;
    bottom: -10%;
    background: inherit;
    filter: blur(3px);
    transform: scale(1.1);
    z-index: 1;
}

.page-hero .container {
    position: relative;
    z-index: 2;
}

.page-hero-content {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
}

.page-title {
    font-size: 4rem;
    font-weight: 800;
    margin-bottom: 30px;
    text-shadow: 4px 4px 8px rgba(0,0,0,0.9);
    color: #ffffff;
    letter-spacing: -0.02em;
}

/* Mobile Optimization */
@media (max-width: 768px) {
    .page-hero {
        min-height: 60vh !important;
        padding: 120px 0 80px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    
    .page-hero .container {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 100% !important;
    }
    
    .page-hero-content {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        padding: 30px 20px !important;
    }
    
    .page-title {
        font-size: 2.8rem !important;
        margin-bottom: 20px !important;
        line-height: 1.2 !important;
    }
    
    .page-subtitle {
        font-size: 1.2rem !important;
        margin-bottom: 0 !important;
    }
    
    .content-wrapper {
        grid-template-columns: 1fr !important;
        gap: 30px !important;
    }
    
    .main-content {
        padding: 30px 20px !important;
    }
    
    .page-article h2 {
        font-size: 1.8rem !important;
        margin-top: 30px !important;
        margin-bottom: 15px !important;
    }
    
    .page-article h3 {
        font-size: 1.3rem !important;
        margin-top: 25px !important;
        margin-bottom: 15px !important;
    }
}

.page-subtitle {
    font-size: 1.4rem;
    opacity: 1;
    margin-bottom: 0;
    text-shadow: 3px 3px 6px rgba(0,0,0,0.8);
    color: #ffffff;
    font-weight: 500;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.page-content {
    padding: 80px 0;
    background: #f5f2ea !important; /* Darker creme background */
}

.content-wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 60px;
    align-items: start;
}

.main-content {
    background: #ffffff !important; /* White content area on creme background */
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    padding: 50px;
    border: 1px solid #e5e7eb;
}

.page-article h2 {
    color: #1e3a8a;
    font-size: 2.2rem;
    margin-top: 50px;
    margin-bottom: 25px;
    border-bottom: 4px solid #3b82f6;
    padding-bottom: 15px;
    position: relative;
}

.page-article h2::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 60px;
    height: 4px;
    background: #fbbf24;
}

.page-article h3 {
    color: #374151;
    font-size: 1.6rem;
    margin-top: 40px;
    margin-bottom: 20px;
    position: relative;
    padding-left: 20px;
}

.page-article h3::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 20px;
    background: #3b82f6;
    border-radius: 2px;
}

.page-article p {
    color: #4b5563;
    line-height: 1.8;
    margin-bottom: 25px;
    font-size: 1.1rem;
}

.page-article ul {
    color: #4b5563;
    line-height: 1.8;
    margin-bottom: 25px;
    padding-left: 30px;
    font-size: 1.1rem;
}

.page-article li {
    margin-bottom: 12px;
}

.page-article a {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.page-article a:hover {
    color: #1e40af;
    text-decoration: underline;
}

.sidebar {
    background: #f8fafc;
    border-radius: 12px;
    padding: 40px;
    height: fit-content;
    border: 1px solid #e5e7eb;
}

.sidebar-widget {
    margin-bottom: 40px;
}

.sidebar-widget h3 {
    color: #1e3a8a;
    font-size: 1.4rem;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 3px solid #3b82f6;
    position: relative;
}

.sidebar-widget h3::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 40px;
    height: 3px;
    background: #fbbf24;
}

.quick-links, .popular-museums {
    list-style: none;
    padding: 0;
    margin: 0;
}

.quick-links li, .popular-museums li {
    margin-bottom: 15px;
}

.quick-links a, .popular-museums a {
    color: #4b5563;
    text-decoration: none;
    font-weight: 500;
    display: block;
    padding: 12px 0;
    border-bottom: 1px solid #e5e7eb;
    transition: all 0.3s ease;
    position: relative;
}

.quick-links a:hover, .popular-museums a:hover {
    color: #3b82f6;
    padding-left: 15px;
    background: rgba(59, 130, 246, 0.05);
    border-radius: 6px;
}

.quick-links a::before, .popular-museums a::before {
    content: '→';
    position: absolute;
    left: -20px;
    opacity: 0;
    transition: all 0.3s ease;
}

.quick-links a:hover::before, .popular-museums a:hover::before {
    opacity: 1;
    left: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
    .content-wrapper {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .page-title {
        font-size: 2.8rem;
    }
    
    .main-content {
        padding: 30px 20px;
    }
    
    .sidebar {
        padding: 25px;
    }
    
    .page-hero {
        padding: 150px 0 80px;
        background-attachment: scroll; /* Disable parallax on mobile */
    }
}

@media (max-width: 480px) {
    .page-hero {
        min-height: 55vh !important;
        padding: 100px 0 60px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    
    .page-hero .container {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 100% !important;
    }
    
    .page-hero-content {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        padding: 25px 15px !important;
    }
    
    .page-title {
        font-size: 2.2rem !important;
        margin-bottom: 15px !important;
    }
    
    .page-subtitle {
        font-size: 1rem !important;
    }
    
    .page-content {
        padding: 60px 0;
    }
    
    .main-content {
        padding: 20px 15px;
    }
}

@media (max-width: 360px) {
    .page-hero {
        min-height: 50vh !important;
        padding: 80px 0 50px !important;
    }
    
    .page-hero-content {
        padding: 20px 12px !important;
    }
    
    .page-title {
        font-size: 1.8rem !important;
        margin-bottom: 12px !important;
    }
    
    .page-subtitle {
        font-size: 0.9rem !important;
    }
}
</style>

<?php get_footer('reference'); ?>
