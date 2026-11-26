<?php
/**
 * Admin Menu Pages for Contact Messages and Newsletter Subscriptions
 */

// Add admin menu pages
add_action('admin_menu', 'london_museums_admin_menu');

function london_museums_admin_menu() {
    // Main menu page
    add_menu_page(
        'London Museums',
        'London Museums',
        'manage_options',
        'london-museums',
        'london_museums_dashboard',
        'dashicons-admin-site',
        30
    );
    
    // Contact Messages submenu
    add_submenu_page(
        'london-museums',
        'Contact Messages',
        'Contact Messages',
        'manage_options',
        'contact-messages',
        'london_museums_contact_messages_page'
    );
    
    // Newsletter Subscriptions submenu
    add_submenu_page(
        'london-museums',
        'Newsletter Subscriptions',
        'Newsletter Subscriptions',
        'manage_options',
        'newsletter-subscriptions',
        'london_museums_newsletter_subscriptions_page'
    );
}

// Dashboard page
function london_museums_dashboard() {
    global $wpdb;
    
    $contact_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}contact_messages");
    $newsletter_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}newsletter_subscriptions");
    
    ?>
    <div class="wrap">
        <h1>London Museums Dashboard</h1>
        
        <div class="dashboard-widgets">
            <div class="dashboard-widget">
                <h2>Contact Messages</h2>
                <p class="widget-count"><?php echo $contact_count; ?></p>
                <p>Total messages received</p>
                <a href="<?php echo admin_url('admin.php?page=contact-messages'); ?>" class="button button-primary">View Messages</a>
            </div>
            
            <div class="dashboard-widget">
                <h2>Newsletter Subscriptions</h2>
                <p class="widget-count"><?php echo $newsletter_count; ?></p>
                <p>Total subscribers</p>
                <a href="<?php echo admin_url('admin.php?page=newsletter-subscriptions'); ?>" class="button button-primary">View Subscribers</a>
            </div>
        </div>
    </div>
    
    <style>
    .dashboard-widgets {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .dashboard-widget {
        background: #fff;
        border: 1px solid #ccd0d4;
        border-radius: 4px;
        padding: 20px;
        text-align: center;
    }
    
    .dashboard-widget h2 {
        margin-top: 0;
        color: #1e3a8a;
    }
    
    .widget-count {
        font-size: 2.5rem;
        font-weight: bold;
        color: #3b82f6;
        margin: 10px 0;
    }
    </style>
    <?php
}

// Contact Messages page
function london_museums_contact_messages_page() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'contact_messages';
    
    // Handle delete action
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $wpdb->delete($table_name, array('id' => $id));
        echo '<div class="notice notice-success"><p>Message deleted successfully!</p></div>';
    }
    
    // Get messages
    $messages = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
    
    ?>
    <div class="wrap">
        <h1>Contact Messages</h1>
        
        <?php if (empty($messages)): ?>
            <p>No contact messages found.</p>
        <?php else: ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                        <tr>
                            <td><?php echo esc_html($message->name); ?></td>
                            <td><?php echo esc_html($message->email); ?></td>
                            <td><?php echo esc_html($message->subject); ?></td>
                            <td><?php echo esc_html(wp_trim_words($message->message, 20)); ?></td>
                            <td><?php echo esc_html($message->created_at); ?></td>
                            <td>
                                <a href="mailto:<?php echo esc_attr($message->email); ?>" class="button button-small">Reply</a>
                                <a href="<?php echo admin_url('admin.php?page=contact-messages&action=delete&id=' . $message->id); ?>" 
                                   class="button button-small" 
                                   onclick="return confirm('Are you sure you want to delete this message?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php
}

// Newsletter Subscriptions page
function london_museums_newsletter_subscriptions_page() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'newsletter_subscriptions';
    
    // Handle delete action
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $wpdb->delete($table_name, array('id' => $id));
        echo '<div class="notice notice-success"><p>Subscription deleted successfully!</p></div>';
    }
    
    // Get subscriptions
    $subscriptions = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
    
    ?>
    <div class="wrap">
        <h1>Newsletter Subscriptions</h1>
        
        <?php if (empty($subscriptions)): ?>
            <p>No newsletter subscriptions found.</p>
        <?php else: ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Date Subscribed</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subscriptions as $subscription): ?>
                        <tr>
                            <td><?php echo esc_html($subscription->email); ?></td>
                            <td>
                                <span class="status-<?php echo esc_attr($subscription->status); ?>">
                                    <?php echo esc_html(ucfirst($subscription->status)); ?>
                                </span>
                            </td>
                            <td><?php echo esc_html($subscription->created_at); ?></td>
                            <td>
                                <a href="mailto:<?php echo esc_attr($subscription->email); ?>" class="button button-small">Email</a>
                                <a href="<?php echo admin_url('admin.php?page=newsletter-subscriptions&action=delete&id=' . $subscription->id); ?>" 
                                   class="button button-small" 
                                   onclick="return confirm('Are you sure you want to delete this subscription?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
    <style>
    .status-active {
        color: #00a32a;
        font-weight: bold;
    }
    
    .status-inactive {
        color: #d63638;
        font-weight: bold;
    }
    </style>
    <?php
}

// Include this file in functions.php
?>
