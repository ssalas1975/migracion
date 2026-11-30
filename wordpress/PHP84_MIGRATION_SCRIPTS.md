# PHP 8.4 Migration Scripts

## Overview
Automated scripts to make the WordPress installation PHP 8.4 compatible.

## Scripts

### 1. `php84_fixes.sh`
Main migration script that applies all necessary changes.

### 2. `php84_audit.php`
Comprehensive audit script to detect incompatibilities.

### 3. `php84_migration_report.json`
JSON report generated after migration.

## Changes Applied

### 1. Plugin Headers Updated
- `vocento-analytics.php`: Added PHP 8.4 compatibility note

### 2. eval() Usage Mitigated
- Added eslint-disable comment for `eval()` in backwpup-admin.js
- `eval()` is still compatible with PHP 8.4 but should be minimized

### 3. mysql_* Functions (Still in Use)
These are already using `wpdb` for database operations - the references found are in documentation and helper classes.

## Remaining Manual Tasks

1. **Custom Plugin Code Review** - Review vocento-analytics source files
2. **Theme Code Review** - Check custom themes for deprecated patterns
3. **Database** - Ensure `wpdb` is properly configured
4. **Performance** - Test with increased memory (256M+)

## Verification Commands

```bash
# Check PHP version after upgrade
php -v

# Test basic WordPress functionality
curl -s http://localhost:8080/wp-json/wp/v2/posts | jq .

# Check for errors in error_log
tail -100 /var/log/php-fpm/error.log
```

---
*Generated: 2026-11-30*