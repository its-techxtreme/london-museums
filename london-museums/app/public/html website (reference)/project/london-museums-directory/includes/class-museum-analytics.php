<?php
/**
 * Museum Analytics and Reporting Class
 */

if (!defined('ABSPATH')) {
    exit;
}

class LMD_Museum_Analytics {
    
    public function __construct() {
        add_action('wp', array($this, 'track_museum_view'));
        add_action('admin_menu', array($this, 'add_analytics_page'));
        add_action('wp_ajax_get_museum_stats', array($this, 'get_museum_stats'));
    }
    
    /**
     * Track Museum Page Views
     */
    public function track_museum_view() {
        if (is_singular('museum')) {
            global $post;
            
            $views = get_post_meta($post->ID, '_museum_views', true);
            $views = $views ? intval($views) + 1 : 1;
            
            update_post_meta($post->ID, '_museum_views', $views);
            
            // Track daily views
            $today = date('Y-m-d');
            $daily_views = get_post_meta($post->ID, '_museum_daily_views', true);
            if (!is_array($daily_views)) {
                $daily_views = array();
            }
            
            if (!isset($daily_views[$today])) {
                $daily_views[$today] = 0;
            }
            $daily_views[$today]++;
            
            // Keep only last 30 days
            $daily_views = array_slice($daily_views, -30, 30, true);
            
            update_post_meta($post->ID, '_museum_daily_views', $daily_views);
        }
    }
    
    /**
     * Add Analytics Page
     */
    public function add_analytics_page() {
        add_submenu_page(
            'edit.php?post_type=museum',
            'Museum Analytics',
            'Analytics',
            'manage_options',
            'museum-analytics',
            array($this, 'analytics_page_callback')
        );
    }
    
    /**
     * Analytics Page HTML
     */
    public function analytics_page_callback() {
        ?>
        <div class="wrap">
            <h1>Museum Analytics</h1>
            
            <div class="lmd-analytics-dashboard">
                <div class="lmd-stats-grid">
                    <div class="lmd-stat-card">
                        <h3>Total Museums</h3>
                        <div class="lmd-stat-number"><?php echo wp_count_posts('museum')->publish; ?></div>
                    </div>
                    
                    <div class="lmd-stat-card">
                        <h3>Total Page Views</h3>
                        <div class="lmd-stat-number" id="total-views">Loading...</div>
                    </div>
                    
                    <div class="lmd-stat-card">
                        <h3>Views This Month</h3>
                        <div class="lmd-stat-number" id="monthly-views">Loading...</div>
                    </div>
                    
                    <div class="lmd-stat-card">
                        <h3>Most Popular Museum</h3>
                        <div class="lmd-stat-text" id="popular-museum">Loading...</div>
                    </div>
                </div>
                
                <div class="lmd-analytics-section">
                    <h2>Top 10 Most Viewed Museums</h2>
                    <div id="top-museums-chart">Loading...</div>
                </div>
                
                <div class="lmd-analytics-section">
                    <h2>Views Over Time (Last 30 Days)</h2>
                    <canvas id="views-chart" width="400" height="200"></canvas>
                </div>
                
                <div class="lmd-analytics-section">
                    <h2>Museum Categories Distribution</h2>
                    <canvas id="categories-chart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
        
        <style>
        .lmd-analytics-dashboard {
            max-width: 1200px;
        }
        .lmd-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .lmd-stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        .lmd-stat-card h3 {
            margin: 0 0 10px;
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
        }
        .lmd-stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #3498db;
        }
        .lmd-stat-text {
            font-size: 1.2em;
            font-weight: bold;
            color: #2c3e50;
        }
        .lmd-analytics-section {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .lmd-analytics-section h2 {
            margin-top: 0;
            color: #2c3e50;
        }
        #top-museums-chart {
            max-height: 400px;
            overflow-y: auto;
        }
        .museum-stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .museum-stat-item:last-child {
            border-bottom: none;
        }
        .museum-stat-name {
            font-weight: bold;
        }
        .museum-stat-views {
            color: #3498db;
            font-weight: bold;
        }
        </style>
        
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        jQuery(document).ready(function($) {
            // Load analytics data
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'get_museum_stats',
                    nonce: '<?php echo wp_create_nonce('museum_stats_nonce'); ?>'
                },
                success: function(response) {
                    if (response.success) {
                        var data = response.data;
                        
                        // Update stat cards
                        $('#total-views').text(data.total_views.toLocaleString());
                        $('#monthly-views').text(data.monthly_views.toLocaleString());
                        $('#popular-museum').text(data.popular_museum);
                        
                        // Top museums chart
                        var topMuseumsHtml = '';
                        data.top_museums.forEach(function(museum) {
                            topMuseumsHtml += '<div class="museum-stat-item">';
                            topMuseumsHtml += '<span class="museum-stat-name">' + museum.title + '</span>';
                            topMuseumsHtml += '<span class="museum-stat-views">' + museum.views.toLocaleString() + ' views</span>';
                            topMuseumsHtml += '</div>';
                        });
                        $('#top-museums-chart').html(topMuseumsHtml);
                        
                        // Views over time chart
                        var ctx1 = document.getElementById('views-chart').getContext('2d');
                        new Chart(ctx1, {
                            type: 'line',
                            data: {
                                labels: data.daily_labels,
                                datasets: [{
                                    label: 'Daily Views',
                                    data: data.daily_views,
                                    borderColor: '#3498db',
                                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                                    tension: 0.4
                                }]
                            },
                            options: {
                                responsive: true,
                                scales: {
                                    y: {
                                        beginAtZero: true
                                    }
                                }
                            }
                        });
                        
                        // Categories chart
                        var ctx2 = document.getElementById('categories-chart').getContext('2d');
                        new Chart(ctx2, {
                            type: 'doughnut',
                            data: {
                                labels: data.category_labels,
                                datasets: [{
                                    data: data.category_counts,
                                    backgroundColor: [
                                        '#3498db', '#e74c3c', '#2ecc71', '#f39c12',
                                        '#9b59b6', '#1abc9c', '#34495e', '#e67e22'
                                    ]
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: {
                                        position: 'bottom'
                                    }
                                }
                            }
                        });
                    }
                }
            });
        });
        </script>
        <?php
    }
    
    /**
     * Get Museum Statistics
     */
    public function get_museum_stats() {
        check_ajax_referer('museum_stats_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die('Insufficient permissions');
        }
        
        // Get all museums with view counts
        $museums = get_posts(array(
            'post_type' => 'museum',
            'posts_per_page' => -1,
            'meta_key' => '_museum_views',
            'orderby' => 'meta_value_num',
            'order' => 'DESC'
        ));
        
        $total_views = 0;
        $monthly_views = 0;
        $top_museums = array();
        $daily_views_data = array();
        
        $current_month = date('Y-m');
        
        foreach ($museums as $museum) {
            $views = get_post_meta($museum->ID, '_museum_views', true);
            $views = $views ? intval($views) : 0;
            $total_views += $views;
            
            // Top museums (limit to 10)
            if (count($top_museums) < 10) {
                $top_museums[] = array(
                    'title' => $museum->post_title,
                    'views' => $views
                );
            }
            
            // Daily views for chart
            $daily_views = get_post_meta($museum->ID, '_museum_daily_views', true);
            if (is_array($daily_views)) {
                foreach ($daily_views as $date => $count) {
                    if (strpos($date, $current_month) === 0) {
                        $monthly_views += $count;
                    }
                    
                    if (!isset($daily_views_data[$date])) {
                        $daily_views_data[$date] = 0;
                    }
                    $daily_views_data[$date] += $count;
                }
            }
        }
        
        // Prepare daily views chart data
        ksort($daily_views_data);
        $daily_views_data = array_slice($daily_views_data, -30, 30, true);
        
        $daily_labels = array_keys($daily_views_data);
        $daily_views_values = array_values($daily_views_data);
        
        // Get category distribution
        $categories = array();
        foreach ($museums as $museum) {
            $category = get_post_meta($museum->ID, '_museum_category', true);
            if ($category) {
                if (!isset($categories[$category])) {
                    $categories[$category] = 0;
                }
                $categories[$category]++;
            }
        }
        
        $popular_museum = !empty($top_museums) ? $top_museums[0]['title'] : 'No data';
        
        wp_send_json_success(array(
            'total_views' => $total_views,
            'monthly_views' => $monthly_views,
            'popular_museum' => $popular_museum,
            'top_museums' => $top_museums,
            'daily_labels' => $daily_labels,
            'daily_views' => $daily_views_values,
            'category_labels' => array_keys($categories),
            'category_counts' => array_values($categories)
        ));
    }
}

new LMD_Museum_Analytics();