        </main><!-- #main-content -->
        
        <footer class="site-footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-info">
                        <h3>🏛️ London Museums</h3>
                        <p>Your complete guide to discovering the best museums in London. From world-famous galleries to hidden gems.</p>
                    </div>
                    <div class="footer-links">
                        <h4>Quick Links</h4>
                        <ul>
                            <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
                            <li><a href="<?php echo home_url('/about/'); ?>">About</a></li>
                            <li><a href="<?php echo home_url('/contact/'); ?>">Contact</a></li>
                            <li><a href="<?php echo home_url('/privacy-policy/'); ?>">Privacy Policy</a></li>
                        </ul>
                    </div>
                    <div class="footer-categories">
                        <h4>Museum Categories</h4>
                        <ul>
                            <li><a href="#" data-category="art">🎨 Art Museums</a></li>
                            <li><a href="#" data-category="science">🔬 Science Museums</a></li>
                            <li><a href="#" data-category="history">⚔️ History Museums</a></li>
                            <li><a href="#" data-category="design">✨ Design Museums</a></li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>&copy; <?php echo date('Y'); ?> London Museums Directory. All rights reserved.</p>
                    <p>Discover London's cultural treasures - from ancient artifacts to contemporary art.</p>
                </div>
            </div>
        </footer>
    </div><!-- #page -->
    
    <style>
    .site-footer {
        background: #1f2937;
        color: white;
        padding: 3rem 0 1rem;
        margin-top: 4rem;
    }
    
    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }
    
    .footer-info h3,
    .footer-links h4,
    .footer-categories h4 {
        color: white;
        margin: 0 0 1rem 0;
        font-size: 1.25rem;
    }
    
    .footer-info p {
        color: #d1d5db;
        line-height: 1.6;
    }
    
    .footer-links ul,
    .footer-categories ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-links li,
    .footer-categories li {
        margin: 0.5rem 0;
    }
    
    .footer-links a,
    .footer-categories a {
        color: #d1d5db;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .footer-links a:hover,
    .footer-categories a:hover {
        color: #dc2626;
    }
    
    .footer-bottom {
        border-top: 1px solid #374151;
        padding-top: 2rem;
        text-align: center;
    }
    
    .footer-bottom p {
        color: #9ca3af;
        margin: 0.5rem 0;
    }
    
    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            text-align: center;
        }
    }
    </style>
    
    <?php wp_footer(); ?>
</body>
</html>
