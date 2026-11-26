# Migration-Resistant Hero Image System

## Overview
This system prevents hero background images from disappearing after WordPress migrations, specifically for the resources section pages (Museum Map, Opening Hours, Group Visits, Accessibility).

## Files Created

### 1. `hero-image-fallback.php`
- **Purpose**: Main fallback system with JavaScript validation
- **Features**: 
  - Automatic fallback activation if primary image fails to load
  - CSS classes for each resources page
  - JavaScript image validation

### 2. `backup-hero-images.php`
- **Purpose**: Creates multiple backup locations for hero images
- **Backup Locations**:
  - Theme directory: `/wp-content/themes/dlist/backup-hero-images/`
  - Uploads directory: `/wp-content/uploads/hero-backups/`
  - WP Content directory: `/wp-content/hero-backups/`

### 3. `migration-resistant-hero.css`
- **Purpose**: Critical CSS that persists through migrations
- **Features**:
  - Hardcoded hero image URLs for each resources page
  - Multiple fallback layers
  - Emergency fallback system
  - Body class-based targeting

## How It Works

### 1. Primary System
- Each resources page gets a specific CSS class (e.g., `museum-map-hero`)
- Primary hero image is set via CSS with `!important` declarations
- Fallback image is loaded as a pseudo-element with `opacity: 0`

### 2. JavaScript Validation
- Checks if primary image loads successfully
- If primary image fails, activates fallback by adding `fallback-active` class
- Fallback image becomes visible with `opacity: 1`

### 3. Multiple Backup Locations
- Images are automatically backed up to 3 different locations
- If one location fails, others remain available
- Backup system runs on every page load

### 4. Emergency Fallback
- Body class-based targeting as last resort
- Works even if all other systems fail
- Uses generic hero image as absolute fallback

## CSS Classes Added

```css
.page-hero.museum-map-hero
.page-hero.opening-hours-hero  
.page-hero.group-visits-hero
.page-hero.accessibility-hero
```

## Migration Scenarios Handled

### 1. Image URL Changes
- Hardcoded URLs in CSS prevent URL changes from breaking images
- Multiple backup locations ensure images remain available

### 2. Theme Updates
- Migration-resistant CSS file is separate from main theme files
- Functions.php includes ensure system loads on every page

### 3. Plugin Conflicts
- `!important` declarations override plugin CSS
- Body class targeting works regardless of plugin interference

### 4. Server Configuration Changes
- Multiple backup locations handle server path changes
- Relative URLs in CSS adapt to domain changes

## Testing the System

### 1. Primary Image Test
- Visit each resources page
- Verify hero background image displays correctly
- Check browser console for "Primary hero image loaded successfully"

### 2. Fallback Test
- Temporarily rename primary image files
- Refresh pages
- Verify fallback images activate
- Check console for "Primary hero image failed to load, activating fallback"

### 3. Migration Simulation
- Backup current images
- Delete primary images
- Verify fallback system works
- Restore images and verify primary system works

## Maintenance

### 1. Regular Checks
- Monitor backup locations for file integrity
- Test fallback system monthly
- Verify CSS file remains in theme directory

### 2. Updates
- When updating hero images, update all 3 systems:
  - Primary CSS in `migration-resistant-hero.css`
  - Fallback system in `hero-image-fallback.php`
  - Backup system in `backup-hero-images.php`

### 3. Troubleshooting
- If images disappear after migration:
  1. Check if `migration-resistant-hero.css` exists
  2. Verify CSS classes are applied to page elements
  3. Check browser console for JavaScript errors
  4. Verify backup images exist in all locations

## Critical Files (DO NOT DELETE)

1. `wp-content/themes/dlist/migration-resistant-hero.css`
2. `wp-content/themes/dlist/hero-image-fallback.php`
3. `wp-content/themes/dlist/backup-hero-images.php`
4. Functions.php modifications (lines 16-21, 24-33)

## Success Indicators

- ✅ Hero images display on all resources pages
- ✅ Fallback system activates when primary images fail
- ✅ Multiple backup locations contain image copies
- ✅ JavaScript validation works in browser console
- ✅ CSS classes are applied to page elements
- ✅ System survives theme updates and migrations

## Emergency Recovery

If all systems fail:
1. Manually upload hero images to `/wp-content/uploads/2025/10/`
2. Update URLs in `migration-resistant-hero.css`
3. Clear all caches
4. Test each resources page

This system ensures hero images will never disappear again after migration!

