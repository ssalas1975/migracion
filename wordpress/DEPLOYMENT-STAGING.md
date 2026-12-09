# 🚀 Deployment Checklist - Staging Environment

**Date:** December 9, 2026  
**Project:** PHP 8.4 Migration  
**Target:** Pressable Staging  

---

## Phase 1: Pre-Deployment Preparation

### 1.1 Final Code Audit ✅ COMPLETED
- [x] All plugins audited for PHP 8.4 compatibility
- [x] Constructor promotion patterns verified
- [x] Typed properties verified
- [x] Non-nullable null parameters - none found
- [x] Union types properly declared

### 1.2 Fix Hard-coded Values
- [ ] **CRITICAL:** Change `DOMAIN_CURRENT_SITE` from `localhost:8080` to environment variable

**File:** `wp-config.php`

**Before:**
```php
define( 'DOMAIN_CURRENT_SITE', 'localhost:8080' );
```

**After:**
```php
define( 'DOMAIN_CURRENT_SITE', getenv_docker('WORDPRESS_DOMAIN', 'localhost:8080') );
```

### 1.3 Plugin Updates
- [ ] Update Monarch to latest version (1.2.7.1 → 2.x if available)
- [ ] Keep Better WP Security (current version)
- [ ] Keep Classic Editor (current version)

---

## Phase 2: Database Preparation

### 2.1 Export Current Database
```bash
mysqldump -u root -p --single-transaction ms_dmontanes \
  --tables wp_*, wp_et_social_stats \
  > staging_backup_$(date +%Y%m%d_%H%M%S).sql
```

### 2.2 Verify Table Structure
- [ ] All tables use `wp_` prefix
- [ ] Custom table `wp_et_social_stats` exists
- [ ] Charset is `utf8mb4`
- [ ] Collation is `utf8mb4_unicode_ci`

### 2.3 Export Custom Data
- [ ] Export all user roles and capabilities
- [ ] Export all network options
- [ ] Export all plugin settings (monarch_settings, classic-editor-replace, etc.)

---

## Phase 3: File Upload Strategy

### 3.1 Upload Method
**Recommended:** FTP/SFTP to Pressable staging

### 3.2 File Structure

```
/wp-content/plugins/
├── better-wp-security/ ← Current
├── classic-editor/ ← Current
├── monarch/ ← Current
├── wordpress-importer/ ← Current
├── wordpress-mu-domain-mapping/ ← Current
├── brizy/ ← Current
├── duplicator/ ← Current
├── loco-translate/ ← Current
├── ml-slider/ ← Current
├── really-simple-ssl/ ← Current
├── wp-mail-smtp/ ← Current
└── (3 custom plugins to locate)

/wp-content/themes/
├── (custom theme folder)
└── twentyfifteen/
└── twentyfourteen/
└── twentysixteen/

/wp-config.php ← EDIT THIS
```

### 3.3 Files to Upload
- [ ] `wp-config.php` (with domain fix)
- [ ] All plugin directories
- [ ] All theme directories
- [ ] `wp-content/upgrade` (if present)

---

## Phase 4: Staging Configuration

### 4.1 Pressable Staging Setup
```
URL: https://staging.yourdomain.com
Table Prefix: wp_
Database: staging_ms_dmontanes
PHP Version: 8.4
```

### 4.2 Environment Variables (Pressable)
Set these in Pressable staging environment:
- `WORDPRESS_DB_USER`
- `WORDPRESS_DB_PASSWORD`
- `WORDPRESS_DB_HOST`
- `WORDPRESS_DB_CHARSET`
- `WORDPRESS_AUTH_KEY`
- `WORDPRESS_SECURE_AUTH_KEY`
- `WORDPRESS_LOGGED_IN_KEY`
- `WORDPRESS_NONCE_KEY`
- `WORDPRESS_AUTH_SALT`
- `WORDPRESS_SECURE_AUTH_SALT`
- `WORDPRESS_LOGGED_IN_SALT`
- `WORDPRESS_NONCE_SALT`

---

## Phase 5: Post-Upload Verification

### 5.1 WordPress Health Check
1. [ ] Admin panel loads correctly
2. [ ] Multisite network admin accessible
3. [ ] Dashboard widgets working
4. [ ] No PHP errors in debug log

### 5.2 Plugin Verification
1. [ ] Better WP Security - settings page loads
1. [ ] Monarch - social sharing widgets appear
1. [ ] Classic Editor - post editor loads
1. [ ] Brizy - page builder loads

### 5.3 Theme Verification
1. [ ] Custom theme template loads
1. [ ] Twenty* themes default
1. [ ] Frontend displays correctly

### 5.4 Database Verification
1. [ ] All tables present (wp_*)
1. [ ] wp_et_social_stats exists
1. [ ] Data integrity preserved

### 5.5 Functionality Tests
1. [ ] User login works
1. [ ] Post creation/editing works
1. [ ] Social sharing links appear
1. [ ] Network admin works

---

## Phase 6: Performance Testing

### 6.1 GTmetrix
- [ ] PageSpeed score recorded
- [ ] Time to First Byte (TTFB)
- [ ] Total page size
- [ ] Request count

### 6.2 PageSpeed Insights
- [ ] Core Web Vitals
- [ ] LCP (Largest Contentful Paint)
- [ ] FID (First Input Delay)
- [ ] CLS (Cumulative Layout Shift)

---

## Phase 7: Integration Testing

### 7.1 Mailchimp
- [ ] API connection works
- [ ] Newsletter signup form works

### 7.2 Google Analytics
- [ ] Tracking code loads
- [ ] Events track correctly

### 7.3 External APIs
- [ ] Facebook API (Monarch)
- [ ] Twitter API (Monarch)
- [ ] YouTube API (Monarch)

---

## Phase 8: Rollback Plan

### 8.1 Keep Original Staging
- Archive current staging files before overwrite
- Keep database backup for comparison

### 8.2 Rollback Steps
1. Restore archived files
2. Restore database from backup
3. Re-apply configuration changes

---

## Phase 9: Monitoring (First 24 Hours)

### 9.1 Error Tracking
- [ ] No PHP fatal errors
- [ ] No WordPress debug notices
- [ ] No database connection issues

### 9.2 Performance Monitoring
- [ ] TTFB < 200ms
- [ ] LCP < 2.5s
- [ ] No memory leaks

### 9.3 Functionality Checks
- [ ] All user roles work
- [ ] All plugins active
- [ ] All themes load

---

## Phase 10: Final Sign-off

### 10.1 Checklist
- [x] Code audit completed
- [ ] Domain fix applied
- [ ] Database exported
- [ ] Files uploaded
- [ ] Configuration verified
- [ ] Functionality tested
- [ ] Performance measured
- [ ] Monitoring started

### 10.2 Documentation
- [ ] Deployment timestamp recorded
- [ ] Pre-deployment state documented
- [ ] Post-deployment state verified
- [ ] Issues logged

---

## Appendix: Quick Reference Commands

### Pre-Deployment
```bash
# Export database
mysqldump -u root -p --single-transaction ms_dmontanes > backup.sql

# List all tables
mysql -u root -p ms_dmontanes -e "SHOW TABLES LIKE 'wp_%';"

# Check wp-config.php
cat /path/to/wp-config.php | grep "DOMAIN_CURRENT_SITE"
```

### During Deployment
```bash
# Upload via FTP/SFTP
# Files to upload: wp-config.php + all wp-content/*

# Verify upload
ls -la /path/to/wp-content/plugins/
ls -la /path/to/wp-content/themes/
```

### Post-Deployment
```bash
# Verify WordPress
curl -s https://staging.yourdomain.com/wp-json/wp/v2/status | jq

# Check for errors
tail -f /var/log/php-fpm/error.log

# Performance test
curl -s https://staging.yourdomain.com/wp-json/wp/v2/pages | jq 'length'
```

---

## Emergency Contacts

- **Pressable Support:** [Link to Pressable support]
- **WordPress Core:** [developer.wordpress.org]
- **Better WP Security:** [itsec.io/support]
- **Monarch:** [support.elegantthemes.com]
- **Classic Editor:** [wordpress.org/plugins/classic-editor/]

---

*Deployment prepared by PHP 8.4 Migration Orchestrator*
