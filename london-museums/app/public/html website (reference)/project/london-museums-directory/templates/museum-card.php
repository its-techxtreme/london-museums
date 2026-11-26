<?php
/**
 * Museum Card Template
 */

$museum_data = array(
    'category' => get_post_meta(get_the_ID(), '_museum_category', true),
    'borough' => get_post_meta(get_the_ID(), '_museum_borough', true),
    'short_description' => get_post_meta(get_the_ID(), '_museum_short_description', true),
    'hero_image_url' => get_post_meta(get_the_ID(), '_museum_hero_image_url', true),
    'free_entry' => get_post_meta(get_the_ID(), '_museum_free_entry', true),
    'adult_price' => get_post_meta(get_the_ID(), '_museum_adult_price', true),
    'google_rating' => get_post_meta(get_the_ID(), '_museum_google_rating', true)
);
?>

<article class="lmd-museum-card">
    <div class="lmd-card-image">
        <?php if (!empty($museum_data['hero_image_url'])): ?>
            <img src="<?php echo esc_url($museum_data['hero_image_url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
        <?php elseif (has_post_thumbnail()): ?>
            <?php the_post_thumbnail('medium'); ?>
        <?php else: ?>
            <div class="lmd-placeholder-image">
                <span>📍</span>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($museum_data['google_rating'])): ?>
            <div class="lmd-card-rating">
                ★ <?php echo esc_html($museum_data['google_rating']); ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="lmd-card-content">
        <div class="lmd-card-meta">
            <?php if (!empty($museum_data['category'])): ?>
                <span class="lmd-card-category"><?php echo esc_html($museum_data['category']); ?></span>
            <?php endif; ?>
            <?php if (!empty($museum_data['borough'])): ?>
                <span class="lmd-card-borough"><?php echo esc_html($museum_data['borough']); ?></span>
            <?php endif; ?>
        </div>
        
        <h2 class="lmd-card-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>
        
        <?php if (!empty($museum_data['short_description'])): ?>
            <p class="lmd-card-description"><?php echo esc_html(wp_trim_words($museum_data['short_description'], 20)); ?></p>
        <?php endif; ?>
        
        <div class="lmd-card-footer">
            <div class="lmd-card-price">
                <?php if ($museum_data['free_entry'] === 'Yes'): ?>
                    <span class="lmd-free-badge">Free Entry</span>
                <?php elseif (!empty($museum_data['adult_price'])): ?>
                    <span class="lmd-price"><?php echo esc_html($museum_data['adult_price']); ?></span>
                <?php endif; ?>
            </div>
            
            <a href="<?php the_permalink(); ?>" class="lmd-card-link">Learn More →</a>
        </div>
    </div>
</article>