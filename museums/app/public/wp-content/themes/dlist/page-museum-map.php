<?php
/**
 * Template Name: Museum Map Page
 * 
 * This template displays the museum map page with proper mobile optimization
 */

get_header('custom'); ?>

<div class="museum-map-page london-museums-page">
    <div class="container">
        <!-- Hero Section with Enhanced Mobile & Desktop Optimization -->
        <div class="page-hero">
            <div class="hero-background-blur"></div>
            <div class="container">
                <div class="page-hero-content">
                    <h1 class="page-title">Museum Map</h1>
                    <p class="page-subtitle">Museum Locations & Directions</p>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="page-content" style="background: #f5f2ea !important; padding: 40px 0;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <article>
                            <h2>Museum Locations & Directions</h2>
                            <p>Find museums by location and get directions to any museum in London. Click on any museum below to view it on Google Maps or get directions.</p>
                            
                            <div class="museum-locations">
                                <!-- Major Museums -->
                                <div class="museum-location-group">
                                    <h4>🏛️ Major Museums</h4>
                                    
                                    <div class="museum-location-item">
                                        <h5><a href="<?php echo get_site_url(); ?>/directory/british-museum">British Museum</a></h5>
                                        <p class="address">📍 Great Russell Street, Bloomsbury, London WC1B 3DG</p>
                                        <div class="map-links">
                                            <a href="https://maps.google.com/?q=British+Museum+London" target="_blank" class="map-link">🗺️ View on Google Maps</a>
                                            <a href="https://www.google.com/maps/dir/?api=1&destination=British+Museum+London" target="_blank" class="directions-link">🧭 Get Directions</a>
                                        </div>
                                    </div>
                                    
                                    <div class="museum-location-item">
                                        <h5><a href="<?php echo get_site_url(); ?>/directory/natural-history-museum">Natural History Museum</a></h5>
                                        <p class="address">📍 Cromwell Road, South Kensington, London SW7 5BD</p>
                                        <div class="map-links">
                                            <a href="https://maps.google.com/?q=Natural+History+Museum+London" target="_blank" class="map-link">🗺️ View on Google Maps</a>
                                            <a href="https://www.google.com/maps/dir/?api=1&destination=Natural+History+Museum+London" target="_blank" class="directions-link">🧭 Get Directions</a>
                                        </div>
                                    </div>
                                    
                                    <div class="museum-location-item">
                                        <h5><a href="<?php echo get_site_url(); ?>/directory/science-museum">Science Museum</a></h5>
                                        <p class="address">📍 Exhibition Road, South Kensington, London SW7 2DD</p>
                                        <div class="map-links">
                                            <a href="https://maps.google.com/?q=Science+Museum+London" target="_blank" class="map-link">🗺️ View on Google Maps</a>
                                            <a href="https://www.google.com/maps/dir/?api=1&destination=Science+Museum+London" target="_blank" class="directions-link">🧭 Get Directions</a>
                                        </div>
                                    </div>
                                    
                                    <div class="museum-location-item">
                                        <h5><a href="<?php echo get_site_url(); ?>/directory/victoria-and-albert-museum">Victoria and Albert Museum</a></h5>
                                        <p class="address">📍 Cromwell Road, South Kensington, London SW7 2RL</p>
                                        <div class="map-links">
                                            <a href="https://maps.google.com/?q=Victoria+and+Albert+Museum+London" target="_blank" class="map-link">🗺️ View on Google Maps</a>
                                            <a href="https://www.google.com/maps/dir/?api=1&destination=Victoria+and+Albert+Museum+London" target="_blank" class="directions-link">🧭 Get Directions</a>
                                        </div>
                                    </div>
                                    
                                    <div class="museum-location-item">
                                        <h5><a href="<?php echo get_site_url(); ?>/directory/tate-modern">Tate Modern</a></h5>
                                        <p class="address">📍 Bankside, London SE1 9TG</p>
                                        <div class="map-links">
                                            <a href="https://maps.google.com/?q=Tate+Modern+London" target="_blank" class="map-link">🗺️ View on Google Maps</a>
                                            <a href="https://www.google.com/maps/dir/?api=1&destination=Tate+Modern+London" target="_blank" class="directions-link">🧭 Get Directions</a>
                                        </div>
                                    </div>
                                    
                                    <div class="museum-location-item">
                                        <h5><a href="<?php echo get_site_url(); ?>/directory/national-gallery">National Gallery</a></h5>
                                        <p class="address">📍 Trafalgar Square, London WC2N 5DN</p>
                                        <div class="map-links">
                                            <a href="https://maps.google.com/?q=National+Gallery+London" target="_blank" class="map-link">🗺️ View on Google Maps</a>
                                            <a href="https://www.google.com/maps/dir/?api=1&destination=National+Gallery+London" target="_blank" class="directions-link">🧭 Get Directions</a>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Specialized Museums -->
                                <div class="museum-location-group">
                                    <h4>🎨 Art & Design Museums</h4>
                                    
                                    <div class="museum-location-item">
                                        <h5><a href="<?php echo get_site_url(); ?>/directory/2-willow-road">2 Willow Road</a></h5>
                                        <p class="address">📍 2 Willow Road, Hampstead, London NW3 1TH</p>
                                        <div class="map-links">
                                            <a href="https://maps.google.com/?q=2+Willow+Road+Hampstead" target="_blank" class="map-link">🗺️ View on Google Maps</a>
                                            <a href="https://www.google.com/maps/dir/?api=1&destination=2+Willow+Road+Hampstead" target="_blank" class="directions-link">🧭 Get Directions</a>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Sports Museums -->
                                <div class="museum-location-group">
                                    <h4>⚽ Sports Museums</h4>
                                    
                                    <div class="museum-location-item">
                                        <h5><a href="<?php echo get_site_url(); ?>/directory/arsenal-football-club-museum">Arsenal Football Club Museum</a></h5>
                                        <p class="address">📍 Emirates Stadium, Hornsey Road, London N7 7AJ</p>
                                        <div class="map-links">
                                            <a href="https://maps.google.com/?q=Arsenal+Football+Club+Museum+London" target="_blank" class="map-link">🗺️ View on Google Maps</a>
                                            <a href="https://www.google.com/maps/dir/?api=1&destination=Arsenal+Football+Club+Museum+London" target="_blank" class="directions-link">🧭 Get Directions</a>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Financial Museums -->
                                <div class="museum-location-group">
                                    <h4>💰 Financial Museums</h4>
                                    
                                    <div class="museum-location-item">
                                        <h5><a href="<?php echo get_site_url(); ?>/directory/bank-of-england-museum">Bank of England Museum</a></h5>
                                        <p class="address">📍 Threadneedle Street, London EC2R 8AH</p>
                                        <div class="map-links">
                                            <a href="https://maps.google.com/?q=Bank+of+England+Museum+London" target="_blank" class="map-link">🗺️ View on Google Maps</a>
                                            <a href="https://www.google.com/maps/dir/?api=1&destination=Bank+of+England+Museum+London" target="_blank" class="directions-link">🧭 Get Directions</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <h3>Museum Clusters</h3>
                            <p>Many museums are grouped together, making it easy to visit multiple museums in one area:</p>
                            
                            <div class="museum-clusters">
                                <div class="cluster">
                                    <h4>🏛️ Museum Mile (South Kensington)</h4>
                                    <p>Three world-class museums within walking distance of each other: Natural History Museum, Science Museum, and Victoria and Albert Museum.</p>
                                    <a href="https://maps.google.com/?q=South+Kensington+Museums+London" target="_blank" class="cluster-map-link">🗺️ View South Kensington Museums</a>
                                </div>
                                
                                <div class="cluster">
                                    <h4>📚 Cultural Quarter (Bloomsbury)</h4>
                                    <p>Home to the British Museum and several smaller specialist museums in the heart of London's academic district.</p>
                                    <a href="https://maps.google.com/?q=Bloomsbury+Museums+London" target="_blank" class="cluster-map-link">🗺️ View Bloomsbury Museums</a>
                                </div>
                                
                                <div class="cluster">
                                    <h4>🎨 Art District (Westminster)</h4>
                                    <p>National Gallery and National Portrait Gallery side by side in Trafalgar Square.</p>
                                    <a href="https://maps.google.com/?q=Trafalgar+Square+Museums+London" target="_blank" class="cluster-map-link">🗺️ View Westminster Museums</a>
                                </div>
                            </div>
                            
                            <div class="transportation-tips">
                                <h3>Transportation Tips</h3>
                                <ul>
                                    <li>🚇 Use the Tube for quick access between museum areas</li>
                                    <li>🎫 Consider a day pass for unlimited travel</li>
                                    <li>🚶 Walking between nearby museums is often faster than taking transport</li>
                                    <li>📱 Check for any planned transport disruptions</li>
                                    <li>🚌 Many museums are accessible by bus routes</li>
                                </ul>
                            </div>
                        </article>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="sidebar">
                            <div class="widget">
                                <h3>Quick Links</h3>
                                <ul>
                                    <li><a href="<?php echo get_site_url(); ?>/all-museums">→ All Museums</a></li>
                                    <li><a href="<?php echo get_site_url(); ?>/art-museums">→ Art Museums</a></li>
                                    <li><a href="<?php echo get_site_url(); ?>/science-museums">→ Science Museums</a></li>
                                    <li><a href="<?php echo get_site_url(); ?>/history-museums">→ History Museums</a></li>
                                    <li><a href="<?php echo get_site_url(); ?>/free-museums">→ Free Museums</a></li>
                                </ul>
                            </div>
                            
                            <div class="widget">
                                <h3>Popular Museums</h3>
                                <ul>
                                    <li><a href="<?php echo get_site_url(); ?>/directory/british-museum">→ British Museum</a></li>
                                    <li><a href="<?php echo get_site_url(); ?>/directory/natural-history-museum">→ Natural History Museum</a></li>
                                    <li><a href="<?php echo get_site_url(); ?>/directory/tate-modern">→ Tate Modern</a></li>
                                    <li><a href="<?php echo get_site_url(); ?>/directory/national-gallery">→ National Gallery</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Mobile-first responsive design */
.museum-map-page {
    background: #f5f2ea !important;
}

            .museum-map-page .container {
                max-width: 100% !important;
                padding: 0 !important;
            }

            .page-content .container {
                max-width: 1200px !important;
                padding: 0 30px !important;
                margin: 0 auto !important;
            }

.page-hero {
    position: relative !important;
    height: 70vh !important;
    min-height: 500px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    overflow: hidden !important;
    padding: 120px 0 40px !important;
    margin: 0 !important;
    background-image: url('<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/Museum-maps.webp') !important;
    background-size: cover !important;
    background-position: center 30% !important;
    background-attachment: scroll !important;
    background-repeat: no-repeat !important;
}

.hero-background-blur {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    background: rgba(0, 0, 0, 0.3) !important;
    backdrop-filter: blur(2px) !important;
    z-index: 1 !important;
}

.page-hero .container {
    position: relative !important;
    z-index: 3 !important;
    max-width: 900px !important;
    margin: 0 auto !important;
    padding: 0 20px !important;
    height: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.page-hero-content {
    background: rgba(0, 0, 0, 0.5) !important;
    padding: 40px 30px !important;
    border-radius: 15px !important;
    backdrop-filter: blur(8px) !important;
    text-align: center !important;
    max-width: 600px !important;
    margin: 0 auto !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
}

.page-title {
    font-size: 3.5rem !important;
    font-weight: 800 !important;
    color: #fbbf24 !important;
    margin-bottom: 15px !important;
    text-shadow: 3px 3px 6px rgba(0,0,0,0.9) !important;
    line-height: 1.2 !important;
}

.page-subtitle {
    font-size: 1.3rem !important;
    color: #f3f4f6 !important;
    margin: 0 !important;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.9) !important;
    font-weight: 500 !important;
}

.page-content {
    background: #f5f2ea !important;
    padding: 40px 0 !important;
}

.sidebar {
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-top: 20px;
}

.widget h3 {
    color: #1e3a8a;
    margin-bottom: 15px;
    font-size: 1.2rem;
}

.widget ul {
    list-style: none;
    padding: 0;
}

.widget li {
    margin-bottom: 8px;
}

.widget a {
    color: #2c3e50;
    text-decoration: none;
    transition: color 0.3s ease;
}

.widget a:hover {
    color: #1e3a8a;
}

.museum-clusters {
    margin: 20px 0;
}

.cluster {
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 15px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.cluster h4 {
    color: #1e3a8a;
    margin-bottom: 10px;
}


/* Museum Locations Styles */
.museum-locations {
    margin: 30px 0;
}

.museum-location-group {
    margin-bottom: 30px;
}

.museum-location-group h4 {
    color: #1e3a8a;
    font-size: 1.4rem;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e5e7eb;
}

.museum-location-item {
    background: #ffffff;
    padding: 20px;
    margin-bottom: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: box-shadow 0.3s ease;
}

.museum-location-item:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.museum-location-item h5 {
    margin: 0 0 10px 0;
    font-size: 1.2rem;
}

.museum-location-item h5 a {
    color: #1e3a8a;
    text-decoration: none;
    transition: color 0.3s ease;
}

.museum-location-item h5 a:hover {
    color: #1e40af;
}

.address {
    color: #6b7280;
    margin: 0 0 15px 0;
    font-size: 0.95rem;
}

.map-links {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.map-link, .directions-link {
    background: #f3f4f6;
    color: #374151;
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
}

.map-link:hover, .directions-link:hover {
    background: #1e3a8a;
    color: white;
    border-color: #1e3a8a;
}

.cluster-map-link {
    display: inline-block;
    background: #1e3a8a;
    color: white;
    text-decoration: none;
    padding: 10px 15px;
    border-radius: 6px;
    margin-top: 10px;
    transition: background-color 0.3s ease;
}

.cluster-map-link:hover {
    background: #1e40af;
    color: white;
}

/* Transportation Tips Styles */
.transportation-tips {
    margin: 40px 0;
    padding: 30px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.transportation-tips h3 {
    font-size: 1.8rem !important;
    color: #1e3a8a !important;
    margin-bottom: 25px !important;
    font-weight: 700 !important;
}

.transportation-tips ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.transportation-tips li {
    margin-bottom: 20px;
    font-size: 1.1rem;
    color: #374151;
    display: flex;
    align-items: center;
    padding: 15px;
    background: #f8fafc;
    border-radius: 8px;
    border-left: 4px solid #1e3a8a;
    transition: all 0.3s ease;
}

.transportation-tips li:hover {
    background: #f1f5f9;
    transform: translateX(5px);
}

.transportation-tips li img {
    margin-right: 15px;
    width: 24px;
    height: 24px;
    flex-shrink: 0;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .page-hero {
        height: 60vh !important;
        min-height: 400px !important;
        padding: 100px 0 30px !important;
    }
    
    .page-hero-content {
        padding: 30px 20px !important;
        max-width: 500px !important;
    }
    
    .page-title {
        font-size: 2.8rem !important;
        margin-bottom: 12px !important;
    }
    
    .page-subtitle {
        font-size: 1.1rem !important;
    }
    
    .page-content {
        padding: 30px 0 !important;
    }
    
    .sidebar {
        margin-top: 30px;
    }
    
    .map-links {
        flex-direction: column;
        gap: 10px;
    }
    
    .map-link, .directions-link {
        text-align: center;
        width: 100%;
    }
    
    .museum-location-item {
        padding: 15px;
    }
    
    .transportation-tips {
        margin: 30px 0;
        padding: 20px;
    }
    
    .transportation-tips h3 {
        font-size: 1.5rem !important;
        margin-bottom: 20px !important;
    }
    
    .transportation-tips li {
        margin-bottom: 15px;
        font-size: 1rem;
        padding: 12px;
    }
    
    .transportation-tips li img {
        width: 20px;
        height: 20px;
        margin-right: 12px;
    }
}

@media (max-width: 480px) {
    .page-hero {
        height: 55vh !important;
        min-height: 350px !important;
        padding: 90px 0 25px !important;
    }
    
    .page-hero-content {
        padding: 25px 15px !important;
        max-width: 400px !important;
    }
    
    .page-title {
        font-size: 2.2rem !important;
        margin-bottom: 10px !important;
    }
    
    .page-subtitle {
        font-size: 1rem !important;
    }
    
    .page-content {
        padding: 20px 0 !important;
    }
}

@media (max-width: 360px) {
    .page-hero {
        height: 50vh !important;
        min-height: 300px !important;
        padding: 80px 0 20px !important;
    }
    
    .page-hero-content {
        padding: 20px 12px !important;
        max-width: 320px !important;
    }
    
    .page-title {
        font-size: 1.8rem !important;
        margin-bottom: 8px !important;
    }
    
    .page-subtitle {
        font-size: 0.9rem !important;
    }
}
</style>

<?php get_footer('custom'); ?>
